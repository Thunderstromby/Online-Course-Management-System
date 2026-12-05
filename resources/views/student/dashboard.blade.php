@php($title = __('Dashboard'))
@php($enrollmentCount = (isset($enrollments) && is_iterable($enrollments)) ? count($enrollments) : null)
<x-layouts.student :title="$title" :identity="auth()->user()->name ?? ''" activePath="dashboard">
  <div class="stack stack--lg">
    @if (session('status'))
      <x-ui.feedback kind="success" :title="__('Notice')" :message="session('status')" />
    @endif
    @if (session('error'))
      <x-ui.feedback kind="error" :title="__('Information unavailable')" :message="session('error')" />
    @endif

    <section class="card stack" aria-labelledby="dashboard-welcome-title">
      <p class="eyebrow">{{ __('Student Portal') }}</p>
      @auth
        <h2 id="dashboard-welcome-title">{{ __('Welcome back, :name', ['name' => auth()->user()->name]) }}</h2>
      @else
        <h2 id="dashboard-welcome-title">{{ __('Welcome') }}</h2>
      @endauth
      <p class="lead">{{ __('Pick up where you left off or explore courses available to you.') }}</p>
      <div class="cluster">
        <a class="btn btn--primary" href="{{ route('courses.index') }}">{{ __('Explore Courses') }}</a>
      </div>
    </section>

    <section aria-labelledby="learning-overview-title" class="stack">
      <h2 id="learning-overview-title">{{ __('Learning Overview') }}</h2>
      <div class="grid">
        <div class="col-span-4">
          <x-portal.stat-card :label="__('Enrolled Courses')" :value="$enrollmentCount" />
        </div>
        <div class="col-span-4">
          <x-portal.stat-card :label="__('Overall Progress')" :value="$progress ?? null" />
        </div>
      </div>
    </section>

    <section aria-labelledby="continue-learning-title" class="stack">
      <h2 id="continue-learning-title">{{ __('Continue Learning') }}</h2>
      @forelse ($enrollments ?? [] as $enrollment)
        <article class="card stack">
          <div class="cluster cluster--between">
            <div class="stack">
              <h3>{{ $enrollment->course?->title ?? __('Course title unavailable') }}</h3>
              <p class="small">{{ $enrollment->course?->category ?? __('Category unavailable') }}</p>
            </div>
          </div>
          <x-ui.progress :value="$enrollment->progress ?? null" :label="__('Progress for :course', ['course' => $enrollment->course?->title ?? __('this course')])" />
          @if ($enrollment->course_id ?? null)
            <div class="cluster">
              <a class="btn btn--primary" href="{{ route('student.learning', $enrollment->course_id) }}">{{ __('Continue Learning') }}</a>
            </div>
          @endif
        </article>
      @empty
        <x-ui.empty-state :title="__('No courses in progress')" :message="__('Enroll in a course to start learning.')">
          <a class="btn btn--secondary" href="{{ route('courses.index') }}">{{ __('Explore Courses') }}</a>
        </x-ui.empty-state>
      @endforelse
    </section>

    <section aria-labelledby="enrolled-courses-title" class="stack">
      <div class="cluster cluster--between">
        <h2 id="enrolled-courses-title">{{ __('My Enrolled Courses') }}</h2>
        <a class="btn btn--tertiary" href="{{ route('student.courses') }}">{{ __('View My Courses') }}</a>
      </div>
      <div class="course-grid">
        @forelse ($courses ?? [] as $course)
          <article class="card stack">
            <h3>{{ $course->title ?? __('Course title unavailable') }}</h3>
            <p class="small">{{ $course->category ?? __('Category unavailable') }}</p>
            <p class="small">{{ $course->instructor ?? __('Instructor unavailable') }}</p>
            <x-ui.progress :value="$course->progress ?? null" :label="__('Progress for :course', ['course' => $course->title ?? __('this course')])" />
          </article>
        @empty
          <x-ui.empty-state :title="__('No enrolled courses')" :message="__('You are not enrolled in any courses yet.')">
            <a class="btn btn--secondary" href="{{ route('courses.index') }}">{{ __('Explore Courses') }}</a>
          </x-ui.empty-state>
        @endforelse
      </div>
    </section>
  </div>
</x-layouts.student>
