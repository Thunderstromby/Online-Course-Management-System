@php($title = __('Student Login'))
<x-layouts.auth :title="$title">
  <section class="card stack" aria-labelledby="student-artwork-title">
    <div class="card__media" style="background: var(--color-charcoal);" aria-hidden="true"></div>
    <div class="stack">
      <p class="eyebrow">{{ __('Student Portal') }}</p>
      <p class="lead" id="student-artwork-title">{{ __('The Art of Learning.') }}</p>
      <p class="small">{{ __('An organized institutional space to discover, enroll, and study without distraction.') }}</p>
    </div>
  </section>

  <section class="auth-panel stack" aria-labelledby="student-login-title">
    <div class="stack">
      <h1 id="student-login-title">{{ __('Welcome Back') }}</h1>
      <p class="lead">{{ __('Sign in with your student credentials to access your enrolled courses and study materials.') }}</p>
    </div>

    @if (session('status'))
      <x-ui.feedback kind="info" :title="__('Notice')" :message="session('status')" />
    @endif
    @if (session('error'))
      <x-ui.feedback kind="error" :title="__('Sign-in failed')" :message="session('error')" />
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

    <form class="form form--auth" method="POST" action="{{ route('student.login.store') }}">
      @csrf
      <div class="field">
        <label class="field__label" for="student-email">{{ __('Email Address') }}</label>
        <input class="field__control" id="student-email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" @if ($errors->has('email')) aria-invalid="true" aria-describedby="student-email-error" @endif>
        @error('email')
          <p class="field__error" id="student-email-error">{{ $message }}</p>
        @enderror
      </div>
      <div class="field">
        <label class="field__label" for="student-password">{{ __('Password') }}</label>
        <input class="field__control" id="student-password" name="password" type="password" autocomplete="current-password" required @if ($errors->has('password')) aria-invalid="true" aria-describedby="student-password-error" @endif>
        @error('password')
          <p class="field__error" id="student-password-error">{{ $message }}</p>
        @enderror
      </div>
      <button class="btn btn--primary" type="submit">{{ __('Log In') }}</button>
    </form>

    <p class="small">{{ __("Don't have an account?") }} <a href="{{ route('register') }}">{{ __('Create an Account') }}</a></p>
  </section>
</x-layouts.auth>
