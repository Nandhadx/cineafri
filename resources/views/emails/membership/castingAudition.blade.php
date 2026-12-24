<div>
    <p>Hello {{ (!empty($user->name)) ? $user->name : $user->username }},</p>

    <p>{{ (!empty($applicant->name)) ? $applicant->name : $applicant->username }} (<a href="{{ route('login', ['id' => urlencode(base64_encode($applicant->id))]) }}">{{ route('login', ['id' => urlencode(base64_encode($applicant->id))]) }}</a>) has sent you a message via your <mark>Casting Calls & Audition Application form</mark> ({{ route('jobs.job', ['slug' => $mailInfo->slug]) }}) at CINEAFRI.</p>

    <p>You can reply {{ (!empty($applicant->name)) ? $applicant->name : $applicant->username }} at {{ $applicant->email }}.</p>

    <p><strong>Message:</strong></p>
    <p>{{ $mailInfo->message }}</p>

    @if (!empty($mailInfo->videoLink))
        <p><strong>Video Link:</strong> {{ $mailInfo->videoLink }}</p>
    @endif
</div>