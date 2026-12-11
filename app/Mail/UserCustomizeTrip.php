<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Inquiry\CustomizeModel;

class UserCustomizeTrip extends Mailable
{
    use Queueable, SerializesModels;

    public $customize;

    public function __construct(CustomizeModel $customize)
    {
        $this->customize = $customize;
    }

    public function build()
    {
        return $this->subject('We Received Your Custom Trip Request - ' . ($this->customize->destination ?: 'Nepal'))
            ->view('emails.customize-user')
            ->with([
                'customize' => $this->customize
            ]);
    }
}
