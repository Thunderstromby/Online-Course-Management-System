<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ $title }} — {{ config('app.name') }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portal-shell">
  <a class="skip-link" href="#main">{{ __('Skip to content') }}</a>
  <x-portal.sidebar role="student" :active="$activePath ?? ''" />
  <div class="portal-content">
    <x-portal.topbar :title="$title" :identity="$identity ?? ''" />
    <main id="main" class="portal-main">
      {{ $slot }}
    </main>
  </div>
</body>
</html>
