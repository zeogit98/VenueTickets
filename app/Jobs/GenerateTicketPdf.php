<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Services\TicketQrCodeService;
use Dompdf\Dompdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class GenerateTicketPdf implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function handle(): void
    {
        try {
            $this->generateTicket();
        } catch (Throwable $e) {
            Log::error('Ticket generation failed for ticket #' . $this->ticket->id . ': ' . $e->getMessage());
        }
    }

    private function generateTicket(): void
    {
        $qrCode = app(TicketQrCodeService::class)->generate($this->ticket);

        $this->ticket->refresh()->load(['event.venue', 'seat.zone', 'user']);

        $dompdf = new Dompdf;
        $html = view('pdf.ticket', [
            'ticket' => $this->ticket,
            'qrDataUri' => $qrCode['data_uri'],
        ])->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pdfPath = 'tickets/ticket-' . $this->ticket->id . '.pdf';
        Storage::disk('public')->put($pdfPath, $dompdf->output());

        $this->ticket->forceFill([
            'pdf_ticket_path' => $pdfPath,
        ])->save();

        if ($this->ticket->user && $this->ticket->user->email) {
            try {
                Mail::raw(
                    "Your ticket for {$this->ticket->event->name} has been confirmed!\n\n" .
                    "Event: {$this->ticket->event->name}\n" .
                    "Venue: {$this->ticket->event->venue->name}\n" .
                    "Seat: Row {$this->ticket->seat->row}, Seat {$this->ticket->seat->number}\n" .
                    "Zone: {$this->ticket->seat->zone->name}\n\n" .
                    "Open My Tickets to view your QR code and download the PDF.\n\n" .
                    "Thank you for choosing VenueTickets!",
                    function ($message) use ($pdfPath) {
                        $message->to($this->ticket->user->email, $this->ticket->user->name)
                            ->subject('Your VenueTickets Ticket - ' . $this->ticket->event->name)
                            ->attach(Storage::disk('public')->path($pdfPath));
                    }
                );
            } catch (Throwable $e) {
                Log::warning('Failed to send ticket email: ' . $e->getMessage());
            }
        }
    }
}
