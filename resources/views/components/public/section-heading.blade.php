@props(['eyebrow' => '', 'title' => '', 'lead' => ''])
<header class="section-heading motion-reveal">
  @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
  @if ($title)<h2 class="reveal-mask" data-text-reveal><span class="reveal-mask__inner">{{ $title }}</span></h2>@endif
  @if ($lead)<p class="lead">{{ $lead }}</p>@endif
  {{ $slot }}
</header>
