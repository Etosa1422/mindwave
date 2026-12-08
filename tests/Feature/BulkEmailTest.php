<?php

namespace Tests\Feature;

use App\Mail\AdminSendMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BulkEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_can_be_sent_to_multiple_comma_and_line_separated_recipients(): void
    {
        Mail::fake();

        $response = $this->post(route('send.email.post'), [
            'to' => "first@example.com, second@example.com\nthird@example.com",
            'cc' => "copy@example.com\nanother-copy@example.com",
            'reply_to_email' => 'hiring@example.com',
            'subject' => 'Community update',
            'message' => 'Hello everyone',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Email sent successfully to 3 recipient(s)!');
        Mail::assertSent(AdminSendMail::class, 3);
        Mail::assertSent(AdminSendMail::class, fn (AdminSendMail $mail) => $mail->hasTo('first@example.com'));
        Mail::assertSent(AdminSendMail::class, fn (AdminSendMail $mail) => $mail->hasTo('second@example.com'));
        Mail::assertSent(AdminSendMail::class, fn (AdminSendMail $mail) => $mail->hasTo('third@example.com'));
        Mail::assertSent(AdminSendMail::class, fn (AdminSendMail $mail) => $mail->hasCc('copy@example.com'));
        Mail::assertSent(AdminSendMail::class, fn (AdminSendMail $mail) => $mail->hasCc('another-copy@example.com'));
        Mail::assertSent(AdminSendMail::class, fn (AdminSendMail $mail) => $mail->hasReplyTo('hiring@example.com'));
        Mail::assertSent(AdminSendMail::class, fn (AdminSendMail $mail) => ! $mail->hasFrom('hiring@example.com'));
        $this->assertDatabaseCount('sent_emails', 3);
    }

    public function test_all_cc_recipients_must_be_valid_email_addresses(): void
    {
        Mail::fake();

        $response = $this->from(route('send.email'))->post(route('send.email.post'), [
            'to' => 'valid@example.com',
            'cc' => "copy@example.com\nnot-an-email",
            'subject' => 'Community update',
            'message' => 'Hello everyone',
        ]);

        $response->assertRedirect(route('send.email'));
        $response->assertSessionHasErrors('cc');
        Mail::assertNothingSent();
        $this->assertDatabaseCount('sent_emails', 0);
    }

    public function test_all_recipients_must_be_valid_email_addresses(): void
    {
        Mail::fake();

        $response = $this->from(route('send.email'))->post(route('send.email.post'), [
            'to' => "valid@example.com\nnot-an-email",
            'subject' => 'Community update',
            'message' => 'Hello everyone',
        ]);

        $response->assertRedirect(route('send.email'));
        $response->assertSessionHasErrors('to');
        Mail::assertNothingSent();
        $this->assertDatabaseCount('sent_emails', 0);
    }
}
