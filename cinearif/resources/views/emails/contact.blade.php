<p><strong>From:</strong> {{ $mailInfo->name }} <{{ $mailInfo->email }}></p>
<p><strong>Subject:</strong> {{ $mailInfo->subject }}</p>
<p><strong>Department:</strong> {{ $mailInfo->department }}</p>

<p><strong>Message Body:</strong></p>
<p>{{ $mailInfo->message }}</p>

<p>--</p> 
<p>This e-mail was sent from a contact form on CINEAFRI ({{ route('intro') }})</p>