@php
  $title = __('Edit Student');
  $studentId = $student->id ?? '';
  $studentName = $student->name ?? __('Unavailable');
@endphp
<x-layouts.admin :title="$title" :identity="$identity ?? ''" activePath="students">
  <div class="container stack stack--lg">
    <div class="cluster cluster--between">
      <div class="stack">
        <p class="eyebrow">{{ __('Accounts') }}</p>
        <h2>{{ __('Edit Student') }}</h2>
        <p class="small">{{ __('Student') }}: {{ $studentName }}</p>
      </div>
      <a class="btn btn--secondary" href="{{ route('admin.students.index') }}">{{ __('Back to Student Management') }}</a>
    </div>

    @if ($saved ?? false)
      <x-ui.feedback kind="success" :title="__('Changes saved')" :message="__('The student profile has been updated.')" />
    @endif

    @if ($notFound ?? false)
      <x-ui.error-state :title="__('Student not found')" :message="__('The requested student could not be retrieved.')">
        <a class="btn btn--secondary" href="{{ route('admin.students.index') }}">{{ __('Back to Student Management') }}</a>
      </x-ui.error-state>
    @else
      <section class="card stack" aria-labelledby="student-account-heading">
        <h3 id="student-account-heading">{{ __('Student account information') }}</h3>
        <p class="small">{{ __('Account status') }}: <x-ui.badge>{{ $student->status ?? __('Unavailable') }}</x-ui.badge></p>

        <form class="form" method="POST" action="{{ route('admin.students.update', ['student' => $studentId]) }}">
          @csrf

          @if ($errors->any())
            <div class="form__summary" role="alert" tabindex="-1">
              <p>{{ __('Please correct the following issues:') }}</p>
              <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <div class="field">
            <label class="field__label" for="name">{{ __('Full name') }}</label>
            <input class="field__control" id="name" name="name" type="text" value="{{ old('name', $student->name ?? '') }}" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')<p class="field__error" id="name-error">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label class="field__label" for="email">{{ __('Email address') }}</label>
            <input class="field__control" id="email" name="email" type="email" value="{{ old('email', $student->email ?? '') }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')<p class="field__error" id="email-error">{{ $message }}</p>@enderror
          </div>

          <div class="cluster">
            <button class="btn btn--primary" type="submit">{{ __('Save Changes') }}</button>
            <a class="btn btn--secondary" href="{{ route('admin.students.index') }}">{{ __('Cancel') }}</a>
          </div>
        </form>

        @if ($saveError ?? false)
          <x-ui.feedback kind="error" :title="__('Changes could not be saved')" :message="__('Review the highlighted fields and try again.')" />
        @endif
      </section>

      <section class="card stack" aria-labelledby="account-management-heading">
        <h3 id="account-management-heading">{{ __('Account management') }}</h3>
        <p class="small">{{ __('Current account status') }}: <x-ui.badge>{{ $student->status ?? __('Unavailable') }}</x-ui.badge></p>
        <p class="small">{{ __('Deactivating an account ends the student’s access. This cannot be undone here.') }}</p>
        <button class="btn btn--destructive" type="button" data-drawer-open aria-controls="deactivate-student-dialog">{{ __('Deactivate Account') }}</button>
      </section>

      <x-ui.modal id="deactivate-student-dialog" :title="__('Deactivate account')">
        <p>{{ __('Deactivation ends this student’s account access.') }}</p>
        <p class="small">{{ __('Student') }}: {{ $studentName }}</p>
        @if (($canDeactivate ?? false) && $studentId)
          <form method="POST" action="{{ route('admin.students.deactivate', ['student' => $studentId]) }}">
            @csrf
            @method('PATCH')
            <div class="modal__actions">
              <button class="btn btn--secondary" type="button" data-drawer-close>{{ __('Cancel') }}</button>
              <button class="btn btn--destructive" type="submit">{{ __('Confirm Deactivation') }}</button>
            </div>
          </form>
        @else
          <div class="modal__actions">
            <button class="btn btn--secondary" type="button" data-drawer-close>{{ __('Close') }}</button>
          </div>
        @endif
      </x-ui.modal>
    @endif
  </div>
</x-layouts.admin>
