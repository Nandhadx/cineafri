<?php

namespace App\Mail;

use App\Models\User;
use Hashids\Hashids;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $user;

    public $token;

    public function __construct(User $user, $token)
    {
        $this->user = $user;
        $this->token = $token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('admin@cineafri.com', 'CINEAFRI')
            ->subject('Account details for '.$this->user->username.' at CINEAFRI')
            ->view('emails.membership.welcome-mail')->with([
                'hashids' => new Hashids(),
            ]);
    }
}
