@php($title = __('My Profile'))
@php($userName = auth()->user()->name ?? '')
@php($initials = implode('', array_map(fn ($part) => mb_substr($part, 0, 1), explode(' ', trim($userName)))))
<x-layouts.student :title="$title" :identity="$userName" activePath="profile">
  <div class="stack stack--lg">
    @if (session('status'))
      <x-ui.feedback kind="success" :title="__('Notice')" :message="session('status')" />
    @endif
    @if (session('error'))
      <x-ui.feedback kind="error" :title="__('Update failed')" :message="session('error')" />
    @endif

    <section class="card cluster cluster--between" aria-labelledby="profile-title">
      <div class="stack">
        <h2 id="profile-title">{{ __('My Profile') }}</h2>
        <p class="small">{{ $userName }}</p>
      </div>
      <span class="badge" style="border-radius: 999px; min-width: 48px; min-height: 48px; justify-content: center;" aria-hidden="true">{{ $initials }}</span>
    </section>

    <section class="card stack" aria-labelledby="personal-information-title">
      <h3 id="personal-information-title">{{ __('Personal Information') }}</h3>

      @if ($errors->any())
        <x-ui.feedback kind="error" :title="__('Please review the highlighted fields')">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </x-ui.feedback>
      @endif

      <form class="form" method="POST" action="{{ route('student.profile.update') }}">
        @csrf
        <div class="field">
          <label class="field__label" for="profile-name">{{ __('Full Name') }}</label>
          <input class="field__control" id="profile-name" name="name" type="text" autocomplete="name" required value="{{ old('name', $userName) }}" @if ($errors->has('name')) aria-invalid="true" aria-describedby="profile-name-error" @endif>
          @error('name')
            <p class="field__error" id="profile-name-error">{{ $message }}</p>
          @enderror
        </div>
        <div class="field">
          <label class="field__label" for="profile-email">{{ __('Email Address') }}</label>
          <input class="field__control" id="profile-email" name="email" type="email" autocomplete="email" required value="{{ old('email', auth()->user()->email ?? '') }}" @if ($errors->has('email')) aria-invalid="true" aria-describedby="profile-email-error" @endif>
          @error('email')
            <p class="field__error" id="profile-email-error">{{ $message }}</p>
          @enderror
        </div>
        <div class="cluster">
          <button class="btn btn--primary" type="submit">{{ __('Save Changes') }}</button>
        </div>
      </form>
    </section>
  </div>
</x-layouts.student>
