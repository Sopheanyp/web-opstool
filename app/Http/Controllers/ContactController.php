<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Handles Contact Us form submissions with validation and graceful mail fallback.
 */
class ContactController extends Controller
{
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $recipient = config('services.contact.email', 'admin@opstools.site');

        $body = implode("\n", [
            "New contact message from OpsTools (opstools.site)",
            "",
            "Name: {$validated['name']}",
            "Email: {$validated['email']}",
            "Subject: {$validated['subject']}",
            "",
            "Message:",
            $validated['message'],
        ]);

        try {
            Mail::raw($body, function ($mail) use ($recipient, $validated): void {
                $mail->to($recipient)
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject('[OpsTools Contact] ' . $validated['subject']);
            });
        } catch (\Throwable $e) {
            // Log gracefully so visitors still get confirmation if SMTP is not yet configured
            Log::warning('Contact form mail delivery skipped or failed: ' . $e->getMessage(), [
                'from_email' => $validated['email'],
                'subject' => $validated['subject'],
            ]);
        }

        return back()->with(
            'contact_success',
            "Thank you for reaching out, {$validated['name']}. Your message has been received and we will respond to {$validated['email']} shortly."
        );
    }
}
