<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserContact extends Mailable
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
        return $this->from('admin@cineafri.com', 'CINEAFRI')
        ->subject('[CINEAFRI] '.$this->mailInfo->subject)
        ->view('emails.membership.contact');
    }
}
