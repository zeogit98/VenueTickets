<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\TicketQrCodeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketQrCodeController extends Controller
{
    public function show(Request $request, Ticket $ticket, TicketQrCodeService $qrCodeService): View
    {
        $user = $request->user();

        abort_unless($user && ((int) $ticket->user_id === (int) $user->id || $user->is_admin), 403);

        $qrCode = $qrCodeService->generate($ticket);
        $ticket->refresh()->load(['event.venue', 'seat.zone', 'user']);

        return view('tickets.qr', [
            'ticket' => $ticket,
            'qrCodePath' => $qrCode['path'],
            'qrDataUri' => $qrCode['data_uri'],
            'verificationUrl' => $qrCode['url'],
        ]);
    }
}
