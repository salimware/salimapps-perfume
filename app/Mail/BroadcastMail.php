<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BroadcastMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectText;
    public $content;

    public function __construct($subjectText, $content)
    {
        $this->subjectText = $subjectText;
        $this->content = $content;
    }

    public function build()
    {
        $fromAddress = config('mail.from.address') ?: env('MAIL_FROM_ADDRESS') ?: 'noreply@salimapps-perfume.com';
        $fromName    = config('mail.from.name') ?: env('MAIL_FROM_NAME') ?: config('app.name', 'SalimApps Perfume');

        return $this->from($fromAddress, $fromName)
                    ->subject($this->subjectText)
                    ->html($this->content);
    }
}
