<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminSendMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectLine;
    public $bodyMessage;
    protected ?UploadedFile $attachment;
    protected ?string $fromEmail;
    protected array $ccRecipients;

    public function __construct(
        $subjectLine,
        $bodyMessage,
        ?UploadedFile $attachment = null,
        ?string $fromEmail = null,
        array $ccRecipients = []
    ) {
        $this->subjectLine = $subjectLine;
        $this->bodyMessage = $bodyMessage;
        $this->attachment = $attachment;
        $this->fromEmail = $fromEmail;
        $this->ccRecipients = $ccRecipients;
    }

    public function build()
    {
        $mail = $this->subject($this->subjectLine)
            ->view('emails.admin-send')
            ->text('emails.admin-send-text')
            ->with([
                'subjectLine' => $this->subjectLine,
                'bodyMessage' => $this->bodyMessage,
            ]);

        if ($this->fromEmail !== null) {
            $mail->from($this->fromEmail, config('mail.from.name'));
        }

        if ($this->ccRecipients !== []) {
            $mail->cc($this->ccRecipients);
        }

        if ($this->attachment !== null) {
            $mail->attach($this->attachment->getPathname(), [
                'as' => $this->attachment->getClientOriginalName(),
            ]);
        }

        return $mail;
    }
}
