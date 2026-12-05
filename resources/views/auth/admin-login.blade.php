@php($title = __('Administrator Access'))
<x-layouts.auth :title="$title" :centered="true">
  <section class="auth-panel card stack" style="grid-column: 1 / -1; justify-self: center;" aria-labelledby="admin-login-title">
    <div class="stack" style="text-align: center;">
      <svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" style="margin-inline: auto;">
        <path d="M4 23V5L13.5 19.5V5M14.5 23V8.5L24 23V5" />
      </svg>
      <p class="eyebrow">{{ __('Administrator Portal') }}</p>
      <h1 id="admin-login-title">{{ __('Administrator Access') }}</h1>
      <p class="small">{{ __('Authorized institutional personnel only. Administrative accounts are predefined; public registration is not available.') }}</p>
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

    <form class="form form--auth" method="POST" action="{{ route('admin.login.store') }}">
      @csrf
      <div class="field">
        <label class="field__label" for="admin-identifier">{{ __('Account Identifier') }}</label>
        <input class="field__control" id="admin-identifier" name="identifier" type="text" autocomplete="username" required value="{{ old('identifier') }}" @if ($errors->has('identifier')) aria-invalid="true" aria-describedby="admin-identifier-error" @endif>
        @error('identifier')
          <p class="field__error" id="admin-identifier-error">{{ $message }}</p>
        @enderror
      </div>
      <div class="field">
        <label class="field__label" for="admin-password">{{ __('Password') }}</label>
        <input class="field__control" id="admin-password" name="password" type="password" autocomplete="current-password" required @if ($errors->has('password')) aria-invalid="true" aria-describedby="admin-password-error" @endif>
        @error('password')
          <p class="field__error" id="admin-password-error">{{ $message }}</p>
        @enderror
      </div>
      <button class="btn btn--primary" type="submit">{{ __('Access Dashboard') }}</button>
    </form>
  </section>
</x-layouts.auth>
