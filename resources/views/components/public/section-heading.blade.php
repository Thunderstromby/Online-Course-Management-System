@props(['eyebrow' => '', 'title' => '', 'lead' => ''])
<header class="section-heading motion-reveal">
  @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
  @if ($title)<h2 data-text-reveal>{{ $title }}</h2>@endif
  @if ($lead)<p class="lead">{{ $lead }}</p>@endif
  {{ $slot }}
</header>
