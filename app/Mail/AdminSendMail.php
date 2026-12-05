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

    public function __construct($subjectLine, $bodyMessage, ?UploadedFile $attachment = null)
    {
        $this->subjectLine = $subjectLine;
        $this->bodyMessage = $bodyMessage;
        $this->attachment = $attachment;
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

        if ($this->attachment !== null) {
            $mail->attach($this->attachment->getPathname(), [
                'as' => $this->attachment->getClientOriginalName(),
            ]);
        }

        return $mail;
    }
}
