<?php

namespace App\Livewire;

use App\Jobs\GenerateTicketPdf;
use App\Models\Event;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\Seat;
use App\Models\Ticket;
use App\Services\SeatReservationService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use RuntimeException;

class Checkout extends Component
{
    public Event $event;
    public $reservedSeats = [];
    public $total = 0;
    public $subtotal = 0;
    public $discount = 0;
    public $tax = 0;
    public string $promo_code = '';
    public ?string $appliedPromoCode = null;
    public ?string $promoError = null;
    public ?string $promoSuccess = null;

    public const TAX_RATE = 0.05; // 5% tax

    public function mount()
    {
        $this->reservedSeats = session('reserved_seats', []);
        if (empty($this->reservedSeats)) {
            return redirect()->route('events.show', $this->event);
        }
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->subtotal = 0;
        $seats = Seat::whereIn('id', $this->reservedSeats)->get()->keyBy('id');

        foreach ($this->reservedSeats as $seatId) {
            $seat = $seats->get($seatId);
            if (!$seat) continue;
            $price = $this->event->pricingTiers->where('zone_id', $seat->zone_id)->first()?->price ?? 0;
            $this->subtotal += $price;
        }

        $afterDiscount = max(0, $this->subtotal - $this->discount);
        $this->tax = round($afterDiscount * self::TAX_RATE, 2);
        $this->total = round($afterDiscount + $this->tax, 2);
    }

    public function applyPromoCode()
    {
        $this->promoError = null;
        $this->promoSuccess = null;

        if (empty($this->promo_code)) {
            $this->promoError = 'Please enter a promo code.';
            return;
        }

        $promo = PromoCode::where('code', PromoCode::normalizeCode($this->promo_code))->first();

        if (!$promo) { $this->promoError = 'Invalid promo code.'; return; }
        if ($promo->isExpired()) { $this->promoError = 'This promo code has expired.'; return; }
        if (!$promo->hasUsesRemaining()) { $this->promoError = 'This promo code has reached its usage limit.'; return; }

        $this->discount = $promo->discountFor((float) $this->subtotal);
        $this->appliedPromoCode = $promo->code;
        $this->promoSuccess = "Promo code applied! You save \${$this->discount}";
        $this->calculateTotal();
    }

    public function removePromoCode()
    {
        $this->appliedPromoCode = null;
        $this->discount = 0;
        $this->promo_code = '';
        $this->promoError = null;
        $this->promoSuccess = null;
        $this->calculateTotal();
    }

    public function processPayment()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please log in to complete your purchase.');
            return redirect()->route('login');
        }

        $reservationService = app(SeatReservationService::class);
        $sessionId = session()->getId();

        try {
            $result = DB::transaction(function () use ($reservationService, $sessionId) {
                $seatIds = collect($this->reservedSeats)->map(fn($s) => (int) $s)->unique()->values();

                if ($seatIds->isEmpty()) {
                    throw new RuntimeException('Your seat selection has expired.');
                }

                foreach ($seatIds as $seatId) {
                    if (!$reservationService->isSeatHeldBy($seatId, $sessionId, $this->event->id)) {
                        throw new RuntimeException('Your seat hold has expired. Please select your seats again.');
                    }
                }

                $alreadySold = Ticket::where('event_id', $this->event->id)
                    ->whereIn('seat_id', $seatIds)
                    ->whereIn('status', ['paid', 'reserved'])
                    ->lockForUpdate()
                    ->pluck('seat_id');

                if ($alreadySold->isNotEmpty()) {
                    throw new RuntimeException('Some selected seats are no longer available.');
                }

                $seats = Seat::whereIn('id', $seatIds)->get()->keyBy('id');

                $subtotal = 0.0;
                foreach ($seatIds as $seatId) {
                    $seat = $seats->get($seatId);
                    $subtotal += (float) ($this->event->pricingTiers->where('zone_id', $seat->zone_id)->first()?->price ?? 0);
                }

                $promo = null;
                $discount = 0.0;
                if ($this->appliedPromoCode) {
                    $promo = PromoCode::where('code', $this->appliedPromoCode)->lockForUpdate()->first();
                    if (!$promo || !$promo->isRedeemable()) {
                        throw new RuntimeException('The applied promo code is no longer available.');
                    }
                    $discount = $promo->discountFor($subtotal);
                }

                $afterDiscount = max(0, $subtotal - $discount);
                $tax = round($afterDiscount * self::TAX_RATE, 2);
                $total = round($afterDiscount + $tax, 2);
                $paymentId = 'tok_simulated_' . uniqid();

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'event_id' => $this->event->id,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total' => $total,
                    'promo_code_id' => $promo?->id,
                    'status' => 'completed',
                    'payment_id' => $paymentId,
                ]);

                $tickets = [];
                foreach ($seatIds as $seatId) {
                    $seat = $seats->get($seatId);
                    $price = (float) ($this->event->pricingTiers->where('zone_id', $seat->zone_id)->first()?->price ?? 0);

                    if ($subtotal > 0 && $discount > 0) {
                        $ticketDiscount = round($discount * ($price / $subtotal), 2);
                        $price = max(0, $price - $ticketDiscount);
                    }

                    $tickets[] = Ticket::create([
                        'event_id' => $this->event->id,
                        'seat_id' => $seatId,
                        'user_id' => Auth::id(),
                        'order_id' => $order->id,
                        'status' => 'paid',
                        'price' => $price,
                        'stripe_payment_id' => $paymentId,
                        'verification_token' => bin2hex(random_bytes(32)),
                    ]);
                }

                if ($promo) $promo->increment('times_used');

                return $tickets;
            });
        } catch (RuntimeException $e) {
            session()->flash('error', $e->getMessage());
            return redirect()->route('events.show', $this->event);
        } catch (QueryException $e) {
            report($e);
            session()->flash('error', 'Those seats could not be confirmed. Please try again.');
            return redirect()->route('events.show', $this->event);
        }

        foreach ($this->reservedSeats as $seatId) {
            $reservationService->releaseSeat((int) $seatId, $this->event->id);
        }

        foreach ($result as $ticket) {
            GenerateTicketPdf::dispatchSync($ticket);
        }

        session()->forget('reserved_seats');
        session()->flash('success', 'Payment successful! Your tickets are confirmed. Open My Tickets to view QR codes and download PDFs.');

        return redirect()->route('my-tickets');
    }

    public function render()
    {
        $seats = Seat::with('zone')->whereIn('id', $this->reservedSeats)->get();
        return view('livewire.checkout', ['seats' => $seats])
            ->layout('layouts.app', ['title' => 'Checkout - VenueTickets']);
    }
}
