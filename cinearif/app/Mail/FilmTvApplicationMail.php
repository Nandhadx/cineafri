<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FilmTvApplicationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $user;

    public $applicant;

    public $mailInfo;

    public function __construct(User $user, User $applicant, $mailInfo)
    {
        $this->user = $user;
        $this->applicant = $applicant;
        $this->mailInfo = $mailInfo;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this->from('admin@cineafri.com', 'CINEAFRI')
        ->subject('[CINEAFRI] '.$this->mailInfo->subject)
        ->view('emails.membership.filmTvApplication');

        if (isset($this->mailInfo->resume) && ! is_null($this->mailInfo->resume)) {
            $mail->attach($this->mailInfo->resume->getRealPath(), [
                'as' => $this->mailInfo->resume->getClientOriginalName(),
            ]);
        }

        if (isset($this->mailInfo->photo) && ! is_null($this->mailInfo->photo)) {
            $mail->attach($this->mailInfo->photo->getRealPath(), [
                'as' => $this->mailInfo->photo->getClientOriginalName(),
            ]);
        }

        return $mail;
    }
}
