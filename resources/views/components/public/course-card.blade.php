@props(['course' => null, 'href' => '#', 'progress' => null])
<article class="card" data-tilt>
  <div class="card__media" role="img" data-image-move aria-label="{{ __('Course artwork placeholder') }}"></div>
  <div class="card__body">
    @if ($course?->category)<span class="card__meta">{{ $course->category }}</span>@endif
    <h3 class="card__title">
      <a href="{{ $href }}">{{ $course?->title ?? __('Course title unavailable') }}</a>
    </h3>
    @if ($course?->description)<p class="small">{{ $course->description }}</p>@endif
    <div class="cluster card__meta">
      @if ($course?->instructor)<span>{{ $course->instructor }}</span>@endif
      @if ($course?->duration)<span>{{ $course->duration }}</span>@endif
    </div>
    @if (! is_null($progress))
      <x-ui.progress :value="$progress" :label="__('Course progress')" />
    @endif
    <a class="btn btn--tertiary btn--compact" href="{{ $href }}">{{ __('View Course') }}</a>
  </div>
</article>
