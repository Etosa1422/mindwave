<?php

namespace Tests\Feature;

use App\Mail\AdminSendMail;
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
}
