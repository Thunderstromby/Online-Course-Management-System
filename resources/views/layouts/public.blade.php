<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ isset($title) ? $title . ' — ' . config('app.name') : config('app.name') }}</title>
  <meta name="description" content="{{ $description ?? 'NEXORA — The Art of Learning. An institution-focused online course management system.' }}">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-shell">
  <a class="skip-link" href="#main">{{ __('Skip to content') }}</a>
  <x-public.navbar :active="$activePath ?? ''" />
  <main id="main">
    {{ $slot }}
  </main>
  <x-public.footer />
  <x-public.brand-marquee />
</body>
</html>
