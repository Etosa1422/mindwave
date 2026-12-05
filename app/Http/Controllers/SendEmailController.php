<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // ✅ Import base Controller
use App\Mail\AdminSendMail;
use App\Models\SentEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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
            'to' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        try {
            Mail::to($validated['to'])->send(new AdminSendMail(
                $validated['subject'],
                $validated['message'],
                $request->file('attachment')
            ));

            SentEmail::create([
                'to' => $validated['to'],
                'subject' => $validated['subject'],
                'message' => $validated['message'],
            ]);

            return back()->with('success', 'Email sent successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send email: ' . $e->getMessage());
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