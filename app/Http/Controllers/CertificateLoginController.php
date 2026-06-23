<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CertificateLoginController extends Controller
{
    public function __invoke()
    {
        $email = $this->emailFromClientCertificate();

        if (!$email) {
            return redirect()->route('login')->with('error', 'No valid client certificate email was found.');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'No local account matches the certificate email.');
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->intended($user->is_admin ? route('admin.dashboard') : route('home'));
    }

    private function emailFromClientCertificate(): ?string
    {
        $certificate = $_SERVER['SSL_CLIENT_CERT'] ?? null;
        if (!$certificate) {
            return null;
        }

        $parsed = openssl_x509_parse($certificate);
        if (!is_array($parsed)) {
            return null;
        }

        $subject = $parsed['subject'] ?? [];
        $email = $subject['emailAddress'] ?? null;

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
    }
}
