@php
  $title = __('Manage Courses');
  $rows = $rows ?? $courses ?? [];
  if (is_array($rows)) {
    $rows = array_map(static fn ($item) => is_array($item) ? (object) $item : $item, $rows);
  }
@endphp
<x-layouts.admin :title="$title" :identity="$identity ?? ''" activePath="courses">
  <div class="container stack stack--lg">
    <div class="cluster cluster--between">
      <div class="stack">
        <p class="eyebrow">{{ __('Catalog') }}</p>
        <h2>{{ __('Manage Courses') }}</h2>
        <p class="small">{{ __('Review, edit and organize the course catalog.') }}</p>
      </div>
      <a class="btn btn--primary" href="{{ route('admin.courses.create') }}">{{ __('Add Course') }}</a>
    </div>

    @if ($coursesError ?? false)
      <x-ui.error-state :title="__('Courses could not be loaded')" :message="__('The course list could not be retrieved.')">
        <a class="btn btn--secondary" href="{{ route('admin.courses.index') }}">{{ __('Retry') }}</a>
      </x-ui.error-state>
    @elseif ($coursesLoading ?? false)
      <x-ui.loading-state :label="__('Loading courses')" />
    @else
      <div class="card stack">
        <div class="scroll-region" role="region" tabindex="0" aria-label="{{ __('Course records table') }}">
          <table class="table">
            <caption>{{ __('Courses') }}</caption>
            <thead>
              <tr>
                <th scope="col">{{ __('Title') }}</th>
                <th scope="col">{{ __('Category') }}</th>
                <th scope="col">{{ __('Instructor') }}</th>
                <th scope="col">{{ __('Duration') }}</th>
                <th scope="col">{{ __('Status') }}</th>
                <th scope="col">{{ __('Actions') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($rows ?? [] as $row)
                <tr>
                  <td>{{ $row->title ?? __('Unavailable') }}</td>
                  <td>{{ $row->category ?? __('Unavailable') }}</td>
                  <td>{{ $row->instructor ?? __('Unavailable') }}</td>
                  <td>{{ $row->duration ?? __('Unavailable') }}</td>
                  <td><x-ui.badge>{{ $row->status ?? __('Unavailable') }}</x-ui.badge></td>
                  <td>
                    <div class="table__actions">
                      <a class="btn btn--secondary" href="{{ route('admin.courses.edit', ['course' => $row->id ?? '']) }}">{{ __('Edit') }}</a>
                      <a class="btn btn--secondary" href="{{ route('admin.courses.materials', ['course' => $row->id ?? '']) }}">{{ __('Manage Materials') }}</a>
                      @if ($row->has_enrollments ?? false)
                        <button class="btn btn--secondary" type="button" disabled aria-describedby="delete-blocked-{{ $loop->iteration }}">{{ __('Delete') }}</button>
                        <span class="small" id="delete-blocked-{{ $loop->iteration }}">{{ __('Deletion is blocked while enrollment records exist.') }}</span>
                      @else
                        <button class="btn btn--secondary" type="button" data-drawer-open aria-controls="delete-course-dialog">{{ __('Delete') }}</button>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6">
                    <x-ui.empty-state :title="__('No courses available')" :message="__('Add a course to begin building the catalog.')">
                      <a class="btn btn--secondary" href="{{ route('admin.courses.create') }}">{{ __('Add Course') }}</a>
                    </x-ui.empty-state>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @endif

    <x-ui.modal id="delete-course-dialog" :title="__('Delete course')">
      <p>{{ __('Deleting a course is permanent and cannot be undone.') }}</p>
      <p class="small">{{ __('Courses with enrollment records cannot be deleted.') }}</p>
      @if (($selectedCourse ?? null) && ($canDeleteCourse ?? false))
        <p class="small">{{ __('Selected course') }}: {{ $selectedCourse->title ?? __('Unavailable') }}</p>
        <form method="POST" action="{{ route('admin.courses.destroy', ['course' => $selectedCourse->id ?? '']) }}">
          @csrf
          @method('DELETE')
          <div class="modal__actions">
            <button class="btn btn--secondary" type="button" data-drawer-close>{{ __('Cancel') }}</button>
            <button class="btn btn--destructive" type="submit">{{ __('Confirm Delete') }}</button>
          </div>
        </form>
      @else
        <div class="modal__actions">
          <button class="btn btn--secondary" type="button" data-drawer-close>{{ __('Close') }}</button>
        </div>
      @endif
    </x-ui.modal>
  </div>
</x-layouts.admin>
