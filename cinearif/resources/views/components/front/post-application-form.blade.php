@if ($errors->any()) @php $display = null @endphp @else @php $display = "d-none" @endphp @endif
<div id="applicationForm" class="d-flex flex-column p-4 mt-4 {{ $display }}" style="background: {{ $bgColor }};">
    <div class="px-3 pb-1 pt-2 post-container">
        <div class="px-5">
            <h3 class="text-center post-title text-uppercase fw-bold mb-3">Application Form</h3>
            <form method="post" action="{{ $formAction }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <input type="text" class="form-control @error('subject') is-invalid @enderror" aria-label="subject" placeholder="SUBJECT *" name="subject" value="{{ old('subject') }}">
                    <div class="invalid-feedback">@error('subject') {{ $message }} @enderror</div>
                </div>

                <div class="mb-3">
                    <textarea class="form-control @error('message') is-invalid @enderror" aria-label="coveringMessage" cols="60" rows="5" placeholder="COVERING MESSAGE *" name="message">{{ old('message') }}</textarea>
                    <div class="invalid-feedback">@error('message') {{ $message }} @enderror</div>
                </div>

                <div class="mb-3">
                    <label for="resume" class="form-label">Attach Resume(CV)</label>
                    <input class="form-control @error('resume') is-invalid @enderror" type="file" id="resume" accept=".doc, .docx, .pdf" name="resume">
                    <div class="invalid-feedback">@error('resume') {{ $message }} @enderror</div>
                    <div class="form-text help-text">
                        Files must be less than <strong>2 MB</strong>.<br> Allowed file types: <strong>pdf doc docx</strong>.
                    </div>
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label">Attach Photo</label>
                    <input class="form-control @error('photo') is-invalid @enderror" type="file" id="photo" accept=".jpg, .jpeg" name="photo">
                    <div class="invalid-feedback">@error('photo') {{ $message }} @enderror</div>
                    <div class="form-text help-text">
                        Files must be less than <strong>2 MB</strong>.<br> Allowed file types: <strong>jpg jpeg</strong>.
                    </div>
                </div>

                <div class="mb-3">
                    <input type="url" class="form-control @error('videoLink') is-invalid @enderror" aria-label="videoLink" placeholder="VIDEO LINK" name="videoLink" value="{{ old('videoLink') }}">
                    <div class="invalid-feedback">@error('videoLink') {{ $message }} @enderror</div>
                </div>

                <div class="mb-3">
                    <h5 class="text-center post-title text-uppercase fw-bold mb-3">STAY SAFE - READ BEFORE APPLYING</h5>
                    <p class="post-desc">
                        <strong><em>Filmmaking is an exciting and attractive vocation, but it has occasionally been exploited by people, whose intentions are not purely artistic. Below are important tips on how to keep safe—read them before applying for any job or casting call.</em></strong>
                    </p>
                    <p class="post-desc">
                        <strong>Protecting your Personal Info:</strong> Never give anyone you haven’t met with in person your personal information, including your: social security number, credit card details, bank information, or work or home address. If any member advertiser asks you for your financial information on this site, contact us with their personal name, company name, and the title of their ad immediately, stating ‘Security Breach’ in the subject field of the contact form.
                    </p>
                    <p class="post-desc">
                        <strong>Tell a relative or friend where you’re going.</strong> Share with them all communication between you and the advertiser, and add a screenshot of their Cineafri profile. If your meeting must move to another place you hadn’t planned on, text the relative or friend to let them know your new location.
                    </p>
                    <p class="post-desc">
                        <strong>Meet in a public place.</strong> For your first meeting, avoid meeting the advertiser in their or your home, apartment, or workplace. A coffee shop, restaurant, bar, or arts centre with plenty of other people around should do. Avoid meeting in public parks or isolated locations.
                    </p>
                    <p class="post-desc">
                        <strong>Keep the bartender or waiter on your side.</strong> If you feel uncomfortable during your meeting, you can get the waiter or bartender to help you create a distraction, call the police, or get you a safe ride home. You can also call the police yourself from the toilet.
                    </p>
                    <p class="post-desc">
                        <strong>Don’t accept a ride.</strong> It's important that you are in control of your own transportation to and from the date, so that you can leave whenever you want, in case you start feeling uncomfortable.
                    </p>
                    <p class="post-desc">
                        <strong>Keep your phone handy:</strong> Have a few taxi apps downloaded on your phone, so you’ll have a backup in case one doesn’t work. Make sure you have data on your phone and it’s fully charged, or consider bringing your charger or a portable battery with you.
                    </p>
                    <p class="post-desc">
                        <strong>Stay sober.</strong> If you are the only candidate at the interview or audition, try not to have any alcohol or any intoxicant offered. Take a bottle or sachet of your own water with you.
                    </p>
                    <p class="post-desc">
                        <strong>Trust your instincts.</strong> If you feel uncomfortable, trust your instincts and feel free to leave a meeting, or cut off communication with the advertiser. Do not worry about the outcome; your safety is the most important thing. Your talent will open more doors!
                    </p>
                    <h5 class="text-center post-title text-uppercase fw-bold mb-3">Important Notes</h5>
                    <p class="post-desc">
                        By reacting to a notice or applying for a job listed on CINEAFRI you agree to our <a class="unique {{ (!empty($for) && $for === 'notice') ?  'fw-bold' : ''}}" href="{{ route('terms') }}" @if (!empty($for) && $for === 'notice') style="color:#0085B2;" @endif>Terms and Conditions, Privacy and Security Policies</a>.
                    </p>
                </div>

                <div class="mb-3">
                    <input class="btn btn-orange text-white text-uppercase border border-light d-block mx-auto px-4 rounded-3" type="submit" name="submit" value="send">
                </div>
            </form>
        </div>
    </div>
</div>