@props(['light' => false])
<a class="brand-mark {{ $light ? 'brand-mark--light' : 'brand-mark--dark' }}" href="{{ route('home') }}" aria-label="{{ config('app.name') }} — {{ __('Home') }}">
  <svg class="brand-mark__glyph" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
    <path d="M4 20V4l16 16V4" />
  </svg>
  <span>{{ config('app.name') }}</span>
</a>
