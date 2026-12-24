<div>
    <p>Hello {{ (!empty($user->name)) ? $user->name : $user->username }},</p>

    <p>{{ (!empty($applicant->name)) ? $applicant->name : $applicant->username }} (<a href="{{ route('login', ['id' => urlencode(base64_encode($applicant->id))]) }}">{{ route('login', ['id' => urlencode(base64_encode($applicant->id))]) }}</a>) has sent you a message via your contact form at CINEAFRI.</p>

    <p>You can reply {{ (!empty($applicant->name)) ? $applicant->name : $applicant->username }} at {{ $mailInfo->email }}.</p>

    <p>If you don't want to receive such e-mails, you can change your settings at <a href="{{ route('user.edit') }}">{{ route('user.edit') }}</a>.</p>

    <p><strong>Message:</strong></p>
    <p>{{ $mailInfo->message }}</p>
</div>