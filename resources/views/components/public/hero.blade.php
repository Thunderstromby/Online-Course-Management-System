@props(['eyebrow' => '', 'title' => '', 'lead' => '', 'primaryLabel' => '', 'primaryHref' => '#', 'secondaryLabel' => '', 'secondaryHref' => '#'])
<section class="hero container motion-hero">
  <div>
    @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
    <h1 class="display reveal-mask" data-text-reveal><span class="reveal-mask__inner">{{ $title }}</span></h1>
    @if ($lead)<p class="lead">{{ $lead }}</p>@endif
    <div class="cluster">
      @if ($primaryLabel)<a class="btn btn--primary btn--large" href="{{ $primaryHref }}" data-magnetic>{{ $primaryLabel }}</a>@endif
      @if ($secondaryLabel)<a class="btn btn--secondary btn--large" href="{{ $secondaryHref }}">{{ $secondaryLabel }}</a>@endif
    </div>
  </div>
  <div class="hero__art motion-float" data-effects-region data-mouse-follow aria-hidden="true"></div>
</section>
