<x-layouts.public :title="'Contact Us'" :description="__('Contact NEXORA.')" activePath="contact">
  {{-- 2. Contact Hero --}}
  <x-public.hero
    title="Contact NEXORA"
    :lead="__('Use the form below to send a message to NEXORA.')"
  />

  {{-- 3. Contact Information / 4. Contact Form --}}
  <section class="section container">
    <div class="grid">
      {{-- Contact Information --}}
      <div class="col-span-5 stack">
        <x-public.section-heading :title="__('Academic inquiries')" />
        <x-ui.empty-state
          :title="__('Contact details pending')"
          :message="__('Approved institution name and contact details have not been supplied yet.')"
        />
      </div>

      {{-- Contact Form --}}
      <div class="col-span-7">
        <div class="card">
          <x-public.section-heading
            :title="__('Send a message')"
            :lead="__('Send NEXORA a message using the form below.')"
          />
          <form method="POST" action="{{ route('contact.store') }}" class="form">
            @csrf

            <div class="grid">
              <div class="field col-span-6">
                <label class="field__label" for="contact-name">{{ __('Full name') }}</label>
                <input class="field__control" type="text" id="contact-name" name="name" autocomplete="name" required value="{{ old('name') }}" @if ($errors->has('name')) aria-invalid="true" aria-describedby="contact-name-error" @endif>
                @error('name')<p class="field__error" id="contact-name-error">{{ $message }}</p>@enderror
              </div>

              <div class="field col-span-6">
                <label class="field__label" for="contact-email">{{ __('Email address') }}</label>
                <input class="field__control" type="email" id="contact-email" name="email" autocomplete="email" required value="{{ old('email') }}" @if ($errors->has('email')) aria-invalid="true" aria-describedby="contact-email-error" @endif>
                @error('email')<p class="field__error" id="contact-email-error">{{ $message }}</p>@enderror
              </div>

              <div class="field col-span-12">
                <label class="field__label" for="contact-subject">{{ __('Subject') }}</label>
                <input class="field__control" type="text" id="contact-subject" name="subject" required value="{{ old('subject') }}" @if ($errors->has('subject')) aria-invalid="true" aria-describedby="contact-subject-error" @endif>
                @error('subject')<p class="field__error" id="contact-subject-error">{{ $message }}</p>@enderror
              </div>

              <div class="field col-span-12">
                <label class="field__label" for="contact-message">{{ __('Message') }}</label>
                <textarea class="field__control" id="contact-message" name="message" rows="6" required style="min-height: 160px;" @if ($errors->has('message')) aria-invalid="true" aria-describedby="contact-message-error" @endif>{{ old('message') }}</textarea>
                @error('message')<p class="field__error" id="contact-message-error">{{ $message }}</p>@enderror
              </div>
            </div>

            {{-- 5. Submission Feedback Area --}}
            <div class="stack" aria-live="polite">
              @if ($sending ?? false)
                <x-ui.loading-state :label="__('Sending message')" />
              @endif
              @if ($errors->any())
                <x-ui.feedback
                  kind="error"
                  :title="__('Message could not be sent')"
                  :message="__('Please review the highlighted fields and try again.')"
                />
              @endif
              @if (session('status'))
                <x-ui.feedback
                  kind="success"
                  :title="__('Message submitted')"
                  :message="session('status')"
                />
              @endif
            </div>

            <button class="btn btn--primary" type="submit" style="width: 100%;">{{ __('Send Message') }}</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</x-layouts.public>
