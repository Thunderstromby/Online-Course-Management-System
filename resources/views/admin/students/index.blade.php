@php
  $title = __('Manage Students');
  $rows = $rows ?? $students ?? [];
  if (is_array($rows)) {
    $rows = array_map(static fn ($item) => is_array($item) ? (object) $item : $item, $rows);
  }
  $search = $search ?? request('search', '');
@endphp
<x-layouts.admin :title="$title" :identity="$identity ?? ''" activePath="students">
  <div class="container stack stack--lg">
    <div class="stack">
      <p class="eyebrow">{{ __('Accounts') }}</p>
      <h2>{{ __('Manage Students') }}</h2>
      <p class="small">{{ __('Find student accounts and open their editable records.') }}</p>
    </div>

    <section class="card" aria-labelledby="student-search-heading">
      <h3 id="student-search-heading">{{ __('Student search') }}</h3>
      <form class="form" method="GET" action="{{ route('admin.students.index') }}">
        <div class="field">
          <label class="field__label" for="student-search">{{ __('Search students') }}</label>
          <input class="field__control" id="student-search" name="search" type="search" value="{{ $search }}">
        </div>
        <div class="cluster">
          <button class="btn btn--primary" type="submit">{{ __('Search') }}</button>
          <a class="btn btn--secondary" href="{{ route('admin.students.index') }}">{{ __('Clear Search') }}</a>
        </div>
      </form>
    </section>

    @if ($studentsError ?? false)
      <x-ui.error-state :title="__('Students could not be loaded')" :message="__('The student list could not be retrieved.')">
        <a class="btn btn--secondary" href="{{ route('admin.students.index') }}">{{ __('Retry') }}</a>
      </x-ui.error-state>
    @elseif ($studentsLoading ?? false)
      <x-ui.loading-state :label="__('Loading student records')" />
    @else
      <div class="card stack">
        <div class="scroll-region" role="region" tabindex="0" aria-label="{{ __('Student records table') }}">
          <table class="table">
            <caption>{{ __('Students') }}</caption>
            <thead>
              <tr>
                <th scope="col">{{ __('Full name') }}</th>
                <th scope="col">{{ __('Email address') }}</th>
                <th scope="col">{{ __('Account status') }}</th>
                <th scope="col">{{ __('Actions') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($rows ?? [] as $row)
                <tr>
                  <td>{{ $row->name ?? __('Unavailable') }}</td>
                  <td>{{ $row->email ?? __('Unavailable') }}</td>
                  <td><x-ui.badge>{{ $row->status ?? __('Unavailable') }}</x-ui.badge></td>
                  <td>
                    <div class="table__actions">
                      <a class="btn btn--secondary" href="{{ route('admin.students.edit', ['student' => $row->id ?? '']) }}">{{ __('Edit Student') }}</a>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4">
                    <x-ui.empty-state :title="$search !== '' ? __('No matching students') : __('No students available')" :message="__('Adjust the search or return later.')">
                      <a class="btn btn--secondary" href="{{ route('admin.students.index') }}">{{ __('Clear Search') }}</a>
                    </x-ui.empty-state>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @endif
  </div>
</x-layouts.admin>
