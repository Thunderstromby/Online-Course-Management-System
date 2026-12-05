@props(['eyebrow' => '', 'title' => '', 'lead' => '', 'primaryLabel' => '', 'primaryHref' => '#', 'secondaryLabel' => '', 'secondaryHref' => '#', 'sculpture' => false, 'artwork' => false])
<section class="hero {{ $sculpture ? 'hero--home motion-hero' : 'hero--page container' }} {{ $artwork ? 'hero--editorial' : '' }}">
  <div class="hero__copy">
    @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
    <h1 class="{{ $sculpture ? 'display' : '' }} reveal-mask" data-text-reveal><span class="reveal-mask__inner">@if ($sculpture)Knowledge<br>takes<br><em>new form.</em>@else{{ $title }}@endif</span></h1>
    @if ($lead)<p class="lead">{{ $lead }}</p>@endif
    <div class="cluster">
      @if ($primaryLabel)<a class="btn btn--primary btn--large" href="{{ $primaryHref }}" data-magnetic>{{ $primaryLabel }}</a>@endif
      @if ($secondaryLabel)<a class="btn btn--secondary btn--large" href="{{ $secondaryHref }}">{{ $secondaryLabel }}</a>@endif
    </div>
  </div>
  @if ($sculpture)
  <div
    class="hero__art sculpture motion-float"
    data-effects-region
    data-sculpture
    data-model-src="/assets/models/knowledge-sculpture.glb"
    aria-hidden="true"
    data-state="placeholder"
  >
    <div class="sculpture__placeholder"></div>
    <div class="sculpture__loading" role="status" aria-live="polite">
      <span class="btn__spinner" aria-hidden="true"></span>
      <span class="small">{{ __('Loading artwork') }}</span>
    </div>
  </div>
  @elseif ($artwork)
  <div class="editorial-art editorial-art--hero" aria-hidden="true"></div>
  @endif
</section>
