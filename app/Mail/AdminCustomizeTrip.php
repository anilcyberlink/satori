<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Inquiry\CustomizeModel;

class AdminCustomizeTrip extends Mailable
{
    use Queueable, SerializesModels;

    public $customize;

    public function __construct(CustomizeModel $customize)
    {
        $this->customize = $customize;
    }

    public function build()
    {
        return $this->subject('New Custom Trip Request - ' . ($this->customize->destination ?: 'Website Inquiry'))
            ->view('emails.customize-admin')
            ->with([
                'customize' => $this->customize
            ]);
    }
}
