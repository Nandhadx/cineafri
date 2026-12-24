<p>{{ $user->username }},</p>
<p>A request to reset the password for your account has been made at CINEAFRI</p>
<p>You may now log in by clicking this link or copying and pasting it to your browser.</p>
<p><a href="{{ route('reset.password', ['token' => $token]) }}">{{ route('reset.password', ['token' => $token]) }}</a></p>
<p>This link can only be used once to log in and will lead you to a page where you can set your password. It expires after one day and nothing will happen if it's not used.</p>
<p>--  CINEAFRI team</p>