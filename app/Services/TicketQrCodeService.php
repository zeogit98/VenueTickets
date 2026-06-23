<?php

namespace App\Services;

use App\Models\Ticket;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class TicketQrCodeService
{
    public function generate(Ticket $ticket): array
    {
        $ticket = $this->ensureVerificationToken($ticket);
        $verificationUrl = $this->verificationUrl($ticket);

        $result = (new SvgWriter)->write(new QrCode($verificationUrl));
        $qrPath = 'qrcodes/ticket-' . $ticket->id . '.svg';

        Storage::disk('public')->put($qrPath, $result->getString());

        $ticket->forceFill([
            'qr_code_path' => $qrPath,
        ])->save();

        return [
            'url' => $verificationUrl,
            'path' => $qrPath,
            'data_uri' => $result->getDataUri(),
        ];
    }

    public function verificationUrl(Ticket $ticket): string
    {
        $ticket = $this->ensureVerificationToken($ticket);

        return URL::signedRoute('ticket.verify', [
            'ticket' => $ticket->id,
            'token' => $ticket->verification_token,
        ]);
    }

    private function ensureVerificationToken(Ticket $ticket): Ticket
    {
        if (!$ticket->verification_token) {
            $ticket->generateVerificationToken();

            return $ticket->fresh();
        }

        return $ticket;
    }
}
