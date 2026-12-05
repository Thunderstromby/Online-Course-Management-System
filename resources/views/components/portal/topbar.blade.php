@props(['title' => '', 'identity' => ''])
<header class="topbar">
  <div class="cluster">
    <button class="btn btn--tertiary btn--compact only-mobile" type="button" aria-expanded="false" aria-controls="portal-drawer" data-drawer-open>
      <span class="sr-only">{{ __('Open navigation') }}</span>
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
    </button>
    <h1 class="h4" style="margin:0">{{ $title }}</h1>
  </div>
  @if ($identity)<span class="small">{{ $identity }}</span>@endif
</header>
