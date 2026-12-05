<x-layouts.public :title="'Course Details'" :description="__('Course details and enrollment information.')" activePath="courses">
  {{-- 2. Back Navigation --}}
  <div class="container" style="padding-top: var(--space-6);">
    <a class="btn btn--tertiary btn--compact" href="{{ route('courses.index') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7" /></svg>
      {{ __('Back to Courses') }}
    </a>
  </div>

  @if (empty($course) || ! is_object($course))
    {{-- Unavailable course --}}
    <section class="section container">
      <x-ui.error-state
        :title="__('Course unavailable')"
        :message="__('This course could not be found or is not available.')"
      >
        <a class="btn btn--secondary btn--compact" href="{{ route('courses.index') }}">{{ __('Back to Courses') }}</a>
      </x-ui.error-state>
    </section>
  @else
    {{-- 3. Course Hero --}}
    <section class="container">
      <div class="grid">
        <div class="col-span-8 stack">
          @if ($course->category)<p class="eyebrow">{{ $course->category }}</p>@endif
          <h1>{{ $course->title ?? __('Course title unavailable') }}</h1>
          @if ($course->description)<p class="lead">{{ $course->description }}</p>@endif
          <div class="cluster card__meta">
            @if ($course->instructor)<span>{{ $course->instructor }}</span>@endif
            @if ($course->duration)<span>{{ $course->duration }}</span>@endif
          </div>
        </div>
        <div class="col-span-4">
          <div class="card__media" role="img" aria-label="{{ __('Course artwork') }}"></div>
        </div>
      </div>
    </section>

    {{-- 4. Course Information and Enrollment Panel --}}
    <section class="container">
      <div class="card" style="background: var(--color-surface-alt);">
        <div class="grid">
          <div class="col-span-8 stack">
            <h2>{{ __('Course information') }}</h2>
            <div class="stack">
              @if ($course->category)
                <div><p class="eyebrow">{{ __('Category') }}</p><p>{{ $course->category }}</p></div>
              @endif
              @if ($course->instructor)
                <div><p class="eyebrow">{{ __('Instructor') }}</p><p>{{ $course->instructor }}</p></div>
              @endif
              @if ($course->duration)
                <div><p class="eyebrow">{{ __('Duration') }}</p><p>{{ $course->duration }}</p></div>
              @endif
            </div>
            <p class="small">{{ __('Enrollment is instant and does not require payment.') }}</p>
          </div>

          <div class="col-span-4 stack" aria-live="polite">
            <h3>{{ __('Enrollment') }}</h3>
            @guest
              <a class="btn btn--primary" href="{{ route('student.login') }}">{{ __('Login to Enroll') }}</a>
            @else
              @if (auth()->user()->isAdmin())
                <p class="small">{{ __('Student enrollment controls are not available to administrators.') }}</p>
              @elseif ($enrolled ?? false)
                <a class="btn btn--primary" href="{{ route('student.learning', $course) }}">{{ __('Continue Learning') }}</a>
              @else
                <form method="POST" action="{{ route('student.enroll', $course) }}">
                  @csrf
                  <button class="btn btn--primary" type="submit">{{ __('Enroll Now') }}</button>
                </form>
              @endif
            @endguest

            {{-- 7. Enrollment Feedback Area --}}
            @if ($errors->any())
              <x-ui.feedback
                kind="error"
                :title="__('Enrollment could not be completed')"
                :message="__('Please review the feedback below and try again.')"
              />
            @endif
          </div>
        </div>
      </div>
    </section>

    {{-- 5. Course Overview --}}
    <section class="section container">
      <div class="stack reader-prose">
        <x-public.section-heading :title="__('Course Overview')" />
        @if ($course->description)
          <p>{{ $course->description }}</p>
          <p class="small">{{ __('Available educational information is presented in the learning materials.') }}</p>
        @else
          <x-ui.feedback
            kind="info"
            :title="__('Overview unavailable')"
            :message="__('A description is not available for this course.')"
          />
        @endif
      </div>
    </section>

    {{-- 6. Learning Materials Overview --}}
    <section class="section section--alt">
      <div class="container">
        <x-public.section-heading
          :title="__('Learning Materials')"
          :lead="__('Materials are available according to the approved access rules.')"
        />
        <div class="grid">
          <article class="card col-span-6">
            <div class="material-row">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M8 13h8M8 17h8" /></svg>
              <div class="stack">
                <h3>{{ __('PDF materials') }}</h3>
                <p class="small">{{ __('PDF resources are provided for enrolled students, subject to authorization.') }}</p>
              </div>
            </div>
          </article>
          <article class="card col-span-6">
            <div class="material-row">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h5" /></svg>
              <div class="stack">
                <h3>{{ __('Text materials') }}</h3>
                <p class="small">{{ __('Text resources are provided for enrolled students, subject to authorization.') }}</p>
              </div>
            </div>
          </article>
        </div>
        <x-ui.feedback
          kind="info"
          :title="__('Protected content')"
          :message="__('Learning material content is not shown publicly.')"
        />
      </div>
    </section>
  @endif
</x-layouts.public>
