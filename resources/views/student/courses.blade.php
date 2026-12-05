@php($title = __('My Courses'))
@php($selectedCourseId = (isset($selectedCourseId) && $selectedCourseId) ? $selectedCourseId : null)
<x-layouts.student :title="$title" :identity="auth()->user()->name ?? ''" activePath="my-courses">
  <div class="stack stack--lg">
    @if (session('status'))
      <x-ui.feedback kind="success" :title="__('Notice')" :message="session('status')" />
    @endif
    @if (session('error'))
      <x-ui.feedback kind="error" :title="__('Course information unavailable')" :message="session('error')" />
    @endif

    <section class="cluster cluster--between" aria-labelledby="my-courses-title">
      <div class="stack">
        <h2 id="my-courses-title">{{ __('My Courses') }}</h2>
        <p class="lead">{{ __('Active enrollments and confirmed study progress for your student account.') }}</p>
      </div>
      <a class="btn btn--secondary" href="{{ route('courses.index') }}">{{ __('Explore Courses') }}</a>
    </section>

    <div class="course-grid">
      @forelse ($enrollments ?? [] as $enrollment)
        <article class="card stack">
          <div class="stack">
            <h3>{{ $enrollment->course?->title ?? __('Course title unavailable') }}</h3>
            <p class="small">{{ $enrollment->course?->category ?? __('Category unavailable') }}</p>
            <p class="small">{{ $enrollment->course?->instructor ?? __('Instructor unavailable') }}</p>
            <p class="small">{{ $enrollment->course?->duration ?? __('Duration unavailable') }}</p>
          </div>
          <x-ui.progress :value="$enrollment->progress ?? null" :label="__('Progress for :course', ['course' => $enrollment->course?->title ?? __('this course')])" />
          <div class="cluster">
            @if ($enrollment->course_id ?? null)
              <a class="btn btn--primary" href="{{ route('student.learning', $enrollment->course_id) }}">{{ __('Continue Learning') }}</a>
              <button class="btn btn--destructive" type="button" data-unenroll-trigger data-course-id="{{ $enrollment->course_id }}">{{ __('Unenroll') }}</button>
            @else
              <button class="btn btn--destructive" type="button" disabled>{{ __('Unenroll') }}</button>
            @endif
          </div>
        </article>
      @empty
        <x-ui.empty-state :title="__('No enrolled courses')" :message="__('You are not enrolled in any courses yet.')">
          <a class="btn btn--secondary" href="{{ route('courses.index') }}">{{ __('Explore Courses') }}</a>
        </x-ui.empty-state>
      @endforelse
    </div>

    <x-ui.modal id="unenroll-dialog" :title="__('Unenroll from this course')">
      <p class="small">{{ __('Unenrolling removes this course from your active enrollments and revokes access to its protected PDF and text materials.') }}</p>
      <div class="modal__actions">
        <form method="dialog">
          <button class="btn btn--secondary" type="submit">{{ __('Cancel') }}</button>
        </form>
        @if ($selectedCourseId)
          <form method="POST" action="{{ route('student.unenroll', $selectedCourseId) }}">
            @csrf
            <button class="btn btn--destructive" type="submit">{{ __('Confirm Unenrollment') }}</button>
          </form>
        @else
          <button class="btn btn--destructive" type="button" disabled>{{ __('Confirm Unenrollment') }}</button>
        @endif
      </div>
    </x-ui.modal>
  </div>
</x-layouts.student>
