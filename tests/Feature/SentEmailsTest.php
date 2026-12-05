<?php

namespace Tests\Feature;

use App\Models\SentEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SentEmailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_sent_email_can_be_deleted(): void
    {
        $email = SentEmail::create([
            'to' => 'recipient@example.com',
            'subject' => 'Keep one',
            'message' => 'Message body',
        ]);
        $otherEmail = SentEmail::create([
            'to' => 'other@example.com',
            'subject' => 'Keep this one',
            'message' => 'Another message',
        ]);

        $response = $this->delete(route('sent-emails.destroy', $email));

        $response->assertRedirect(route('sent-emails'));
        $this->assertDatabaseMissing('sent_emails', ['id' => $email->id]);
        $this->assertDatabaseHas('sent_emails', ['id' => $otherEmail->id]);
    }

    public function test_all_sent_emails_can_be_cleared(): void
    {
        SentEmail::create([
            'to' => 'recipient@example.com',
            'subject' => 'First',
            'message' => 'First message',
        ]);
        SentEmail::create([
            'to' => 'other@example.com',
            'subject' => 'Second',
            'message' => 'Second message',
        ]);

        $response = $this->delete(route('sent-emails.clear'));

        $response->assertRedirect(route('sent-emails'));
        $this->assertDatabaseCount('sent_emails', 0);
    }
}
