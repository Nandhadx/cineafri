<div style="padding-left: 2%; padding-right: 2%;">
    <link href="https://fonts.cdnfonts.com/css/georgia" rel="stylesheet">            
    <div style="display: flex;">
        <img src="{{ asset('front_assets/images/CINEAFRI_WELCOME_MAILER.png') }}" style="height: auto; width: 50%; padding-top: 2%; padding-bottom: 2%; max-width: 100%;margin-left: auto; margin-right: auto;">
    </div>
    <div style="background-color: #cccccc; text-align: center; padding-top: 2%; padding-bottom: 2%; font-family: Georgia, 'Times New Roman', Times, serif; font-size: 15px; padding-left: 6%; padding-right: 6%;">
        <p style="color: #4d4d4d !important;">Hi {{ $user->username }},</p>
        <p style="color: #4d4d4d !important;">Thank you for joining Africa's most vibrant filmmaking community. You are just one step away from all your privileges:</p>
        <p style="color: #4d4d4d !important;">Activate your membership by clicking on this link or pasting it in your browser:</p>
        <p style="color: #4d4d4d !important;">
            <a href="{{ route('reset.password', ['token' => $token, 'id' => $hashids->encode($user->id)])}}" style="background-color: #ea7146; border: none; color: white; padding: 0.5% 3%; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; width: fit-content; width: -moz-fit-content; width: intrinsic;  border: 1px solid #ffffff; border-radius: 15px 15px 15px 15px;">{{ route('reset.password', ['token' => $token, 'id' => $hashids->encode($user->id)]) }}</a>
        </p>
        <p style="color: #4d4d4d !important;"><strong> Remember to complete your Profile in order to appear on the Members or Sevices list.</strong></p>
        <p style="color: #4d4d4d !important;">We look forward to your valued contribution.</p>
        <p style="color: #4d4d4d !important;">Best Regards,</p>
        <p style="color: #4d4d4d !important;">TEAM CINEAFRI</p>
    </div>
</div>
