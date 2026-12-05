@props(['active' => ''])
@php
  $links = [
    'home' => ['label' => __('Home'), 'route' => 'home'],
    'about' => ['label' => __('About Us'), 'route' => 'about'],
    'courses' => ['label' => __('Courses'), 'route' => 'courses.index'],
    'contact' => ['label' => __('Contact Us'), 'route' => 'contact'],
  ];
@endphp
<header class="site-header">
  <div class="container navbar__inner">
    <x-ui.brand-mark :light="false" />
    <nav class="navbar__links" aria-label="{{ __('Primary navigation') }}">
      @foreach ($links as $key => $link)
        <a class="navbar__link" href="{{ route($link['route']) }}" @if ($active === $key) aria-current="page" @endif>{{ $link['label'] }}</a>
      @endforeach
    </nav>
    <div class="cluster navbar__actions">
      @if (session('prototype_role') === 'admin')
        <a class="btn btn--secondary btn--compact" href="{{ route('admin.dashboard') }}">{{ __('Administration') }}</a>
      @elseif (session('prototype_role') === 'student')
        <a class="btn btn--secondary btn--compact" href="{{ route('student.dashboard') }}">{{ __('My Portal') }}</a>
      @endif
      @guest
        <a class="btn btn--secondary btn--compact navbar__guest-action" href="{{ route('student.login') }}">{{ __('Login') }}</a>
        <a class="btn btn--primary btn--compact navbar__guest-action" href="{{ route('register') }}">{{ __('Get Started') }}</a>
      @endguest
      <button class="btn btn--tertiary navbar__toggle only-mobile" type="button" aria-expanded="false" aria-controls="public-drawer" data-drawer-open>
        <span class="sr-only">{{ __('Open navigation') }}</span>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
      </button>
    </div>
  </div>
</header>
<dialog class="drawer only-mobile" id="public-drawer" aria-label="{{ __('Mobile navigation') }}">
  <div class="drawer__panel">
    <button class="btn btn--secondary btn--compact" type="button" data-drawer-close>{{ __('Close') }}</button>
    @foreach ($links as $link)
      <a class="navbar__link" href="{{ route($link['route']) }}">{{ $link['label'] }}</a>
    @endforeach
    @guest
      <a class="btn btn--primary" href="{{ route('student.login') }}">{{ __('Login') }}</a>
      <a class="btn btn--secondary" href="{{ route('register') }}">{{ __('Get Started') }}</a>
    @endguest
  </div>
</dialog>
