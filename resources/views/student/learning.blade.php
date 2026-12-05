@php($title = __('Course Learning'))
@php($courseModel = is_object($course ?? null) ? $course : null)
@php($courseKey = $course ?? null)
@php($learningHref = $courseKey ? route('student.learning', $courseKey) : route('student.courses'))
@php($selectedMaterial = $material ?? null)
<x-layouts.student :title="$title" :identity="auth()->user()->name ?? ''" activePath="my-courses">
  <div class="stack stack--lg">
    <div class="cluster cluster--between">
      <a class="btn btn--tertiary btn--compact" href="{{ route('student.courses') }}">{{ __('Back to My Courses') }}</a>
    </div>

    @if (session('status'))
      <x-ui.feedback kind="success" :title="__('Notice')" :message="session('status')" />
    @endif
    @if (session('error'))
      <x-ui.feedback kind="error" :title="__('Learning information unavailable')" :message="session('error')" />
    @endif

    <section class="card stack" aria-labelledby="course-learning-title">
      <p class="eyebrow">{{ __('Course Learning') }}</p>
      <h2 id="course-learning-title">{{ $courseModel?->title ?? __('Course title unavailable') }}</h2>
      <p class="small">{{ __('Instructor') }}: {{ $courseModel?->instructor ?? __('Not available') }}</p>
      <x-ui.progress :value="$progress ?? null" :label="__('Course progress')" />
    </section>

    <div class="grid">
      <nav class="card col-span-4 stack" aria-labelledby="materials-title">
        <h3 id="materials-title">{{ __('Learning Materials') }}</h3>
        <div class="scroll-region">
          @forelse ($materials ?? [] as $material)
            <x-portal.material-row
              :material="$material"
              :completed="$material->completed ?? null"
              :actionLabel="__('Open Material')"
              :actionHref="$courseKey ? $learningHref . '?material=' . $material->id : $learningHref"
            />
          @empty
            <x-ui.empty-state :title="__('No materials available')" :message="__('Learning materials are not available for this course.')" />
          @endforelse
        </div>
      </nav>

      <section class="card col-span-8 stack" aria-labelledby="reader-title">
        @if ($selectedMaterial)
          <p class="eyebrow">{{ $selectedMaterial->type ?? __('Material') }}</p>
          <h3 id="reader-title">{{ $selectedMaterial->title ?? __('Material title unavailable') }}</h3>
          <div class="reader-prose">
            <p>{{ $selectedMaterial->content ?? __('Material content is not available.') }}</p>
          </div>
          @if (($completed ?? null) === true)
            <x-ui.badge tone="success">{{ __('Completed') }}</x-ui.badge>
          @endif
          <form method="POST" action="{{ route('student.complete', $selectedMaterial->id) }}">
            @csrf
            <button class="btn btn--primary" type="submit" @if (($completed ?? null) === true) disabled @endif>{{ __('Mark as Complete') }}</button>
          </form>
        @else
          <h3 id="reader-title">{{ __('Material unavailable') }}</h3>
          <x-ui.feedback kind="info" :title="__('Material unavailable')" :message="__('Select an available material to read, or return to My Courses.')" />
          <div class="cluster">
            <a class="btn btn--secondary" href="{{ route('student.courses') }}">{{ __('Back to My Courses') }}</a>
          </div>
        @endif
      </section>
    </div>
  </div>
</x-layouts.student>
