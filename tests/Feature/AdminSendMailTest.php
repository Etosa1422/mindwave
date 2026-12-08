<?php

namespace Tests\Feature;

use App\Mail\AdminSendMail;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminSendMailTest extends TestCase
{
    public function test_admin_email_renders_branded_html_and_plain_text(): void
    {
        $subject = 'Study update';
        $body = "Line one\n<script>alert('test')</script>";

        $mail = new AdminSendMail($subject, $body);
        $html = $mail->render();
        $text = view('emails.admin-send-text', [
            'subjectLine' => $subject,
            'bodyMessage' => $body,
        ])->render();

        $this->assertStringContainsString('Mindwave', $html);
        $this->assertStringContainsString('Line one<br', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString("Line one\n<script>alert('test')</script>", $text);
    }

    public function test_admin_email_can_include_an_attachment(): void
    {
        $attachment = UploadedFile::fake()->create('study-guide.pdf', 20);
        $mail = new AdminSendMail('Study guide', 'See the attached guide.', $attachment);

        $mail->assertHasAttachment($attachment->getPathname(), [
            'as' => 'study-guide.pdf',
        ]);
    }

    public function test_admin_email_can_set_a_reply_to_address_and_cc_recipients(): void
    {
        $mail = new AdminSendMail(
            'Hiring update',
            'Hello there',
            null,
            'hiring@example.com',
            ['copy@example.com']
        );
        $mail->build();

        $this->assertFalse($mail->hasFrom('hiring@example.com'));
        $this->assertTrue($mail->hasReplyTo('hiring@example.com'));
        $mail->assertHasCc('copy@example.com');
    }
}
