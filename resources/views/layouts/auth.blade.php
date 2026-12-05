<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ $title }} — {{ config('app.name') }}</title>
  <meta name="description" content="{{ $description ?? 'Secure portal access for NEXORA students and administrators.' }}">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-shell">
  <a class="skip-link" href="#main">{{ __('Skip to content') }}</a>
  <header class="site-header">
    <div class="container navbar__inner">
      <x-ui.brand-mark :light="false" />
      <a class="btn btn--tertiary btn--compact" href="{{ route('home') }}">{{ __('Back to Home') }}</a>
    </div>
  </header>
  <main id="main" class="auth-main {{ !empty($centered) ? 'auth-main--centered' : 'auth-main--split' }}">
    {{ $slot }}
  </main>
  <footer class="site-footer container small">
    <p>&copy; NEXORA</p>
  </footer>
</body>
</html>
