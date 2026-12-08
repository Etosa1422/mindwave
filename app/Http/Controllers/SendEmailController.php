<?php

namespace App\Http\Controllers;

use App\Mail\AdminSendMail;
use App\Models\SentEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class SendEmailController extends Controller
{
    public function index()
    {
        return view('home.send_mail'); // Blade file: resources/views/admin/send_email.blade.php
    }

    // public function send(Request $request)
    // {
    //     $request->validate([
    //         'to'      => 'required|email',
    //         'subject' => 'required|string|max:255',
    //         'message' => 'required|string',
    //     ]);

    //     try {
    //         Mail::to($request->to)->send(new AdminSendMail(
    //             $request->subject,
    //             $request->message
    //         ));

    //         return back()->with('success', 'Email sent successfully!');
    //     } catch (\Exception $e) {
    //         return back()->with('error', 'Failed to send email: ' . $e->getMessage());
    //     }
    // }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'to' => 'required|string|max:10000',
            'cc' => 'nullable|string|max:10000',
            'from_email' => 'nullable|email|max:254',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $recipients = preg_split('/[\s,;]+/', $validated['to'], -1, PREG_SPLIT_NO_EMPTY);
        $ccRecipients = preg_split('/[\s,;]+/', $validated['cc'] ?? '', -1, PREG_SPLIT_NO_EMPTY);

        if ($recipients === []) {
            return back()
                ->withErrors(['to' => 'Enter at least one recipient email address.'])
                ->withInput();
        }

        foreach ($recipients as $recipient) {
            if (Validator::make(['recipient' => $recipient], ['recipient' => 'required|email'])->fails()) {
                return back()
                    ->withErrors(['to' => 'Enter valid email addresses, separated by commas or new lines.'])
                    ->withInput();
            }
        }

        foreach ($ccRecipients as $ccRecipient) {
            if (Validator::make(['recipient' => $ccRecipient], ['recipient' => 'required|email'])->fails()) {
                return back()
                    ->withErrors(['cc' => 'Enter valid CC email addresses, separated by commas or new lines.'])
                    ->withInput();
            }
        }

        $fromEmail = $validated['from_email'] ?? config('mail.from.address');
        $sentCount = 0;

        try {
            foreach ($recipients as $recipient) {
                Mail::to($recipient)->send(new AdminSendMail(
                    $validated['subject'],
                    $validated['message'],
                    $request->file('attachment'),
                    $fromEmail,
                    $ccRecipients
                ));

                SentEmail::create([
                    'to' => $recipient,
                    'subject' => $validated['subject'],
                    'message' => $validated['message'],
                ]);

                $sentCount++;
            }

            return back()->with('success', 'Email sent successfully to '.$sentCount.' recipient(s)!');
        } catch (\Exception $e) {
            $failureMessage = $sentCount > 0
                ? "Email sent to {$sentCount} of ".count($recipients).' recipients before an error: '
                : 'Failed to send email: ';

            return back()->with('error', $failureMessage.$e->getMessage());
        }
    }

    public function sentEmails()
    {
        $emails = SentEmail::latest()->paginate(20);

        return view('home.sent_emails', compact('emails'));
    }

    public function deleteSentEmail(SentEmail $sentEmail)
    {
        $sentEmail->delete();

        return redirect()->route('sent-emails')->with('success', 'Sent email deleted.');
    }

    public function clearSentEmails()
    {
        SentEmail::query()->delete();

        return redirect()->route('sent-emails')->with('success', 'All sent emails cleared.');
    }
}
