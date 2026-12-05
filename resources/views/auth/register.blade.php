@php($title = __('Student Registration'))
<x-layouts.auth :title="$title">
  <section class="card stack" aria-labelledby="registration-artwork-title">
    <div class="card__media" style="background: var(--color-charcoal);" aria-hidden="true"></div>
    <div class="stack">
      <p class="eyebrow">{{ __('Student Registration') }}</p>
      <p class="lead" id="registration-artwork-title">{{ __('Begin your learning journey.') }}</p>
      <p class="small">{{ __('Create a student account to enroll in institutional courses and study primary materials at your own pace.') }}</p>
    </div>
  </section>

  <section class="auth-panel stack" aria-labelledby="register-title">
    <div class="stack">
      <h1 id="register-title">{{ __('Create Your Account') }}</h1>
      <p class="lead">{{ __('Enter your details below to register for a student account.') }}</p>
    </div>

    @if (session('status'))
      <x-ui.feedback kind="info" :title="__('Notice')" :message="session('status')" />
    @endif
    @if (session('error'))
      <x-ui.feedback kind="error" :title="__('Registration failed')" :message="session('error')" />
    @endif

    @if ($errors->any())
      <x-ui.feedback kind="error" :title="__('Please review the highlighted fields')">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </x-ui.feedback>
    @endif

    <form class="form form--auth" method="POST" action="{{ route('register.store') }}">
      @csrf
      <div class="field">
        <label class="field__label" for="register-name">{{ __('Full Name') }}</label>
        <input class="field__control" id="register-name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}" @if ($errors->has('name')) aria-invalid="true" aria-describedby="register-name-error" @endif>
        @error('name')
          <p class="field__error" id="register-name-error">{{ $message }}</p>
        @enderror
      </div>
      <div class="field">
        <label class="field__label" for="register-email">{{ __('Email Address') }}</label>
        <input class="field__control" id="register-email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" @if ($errors->has('email')) aria-invalid="true" aria-describedby="register-email-error" @endif>
        @error('email')
          <p class="field__error" id="register-email-error">{{ $message }}</p>
        @enderror
      </div>
      <div class="field">
        <label class="field__label" for="register-password">{{ __('Password') }}</label>
        <input class="field__control" id="register-password" name="password" type="password" autocomplete="new-password" required @if ($errors->has('password')) aria-invalid="true" aria-describedby="register-password-error" @endif>
        @error('password')
          <p class="field__error" id="register-password-error">{{ $message }}</p>
        @enderror
      </div>
      <button class="btn btn--primary" type="submit">{{ __('Create Account') }}</button>
    </form>

    <p class="small">{{ __('Already have an account?') }} <a href="{{ route('student.login') }}">{{ __('Log In') }}</a></p>
  </section>
</x-layouts.auth>
