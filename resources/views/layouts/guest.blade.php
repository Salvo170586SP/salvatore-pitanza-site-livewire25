<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth scheme-light dark:scheme-dark" x-data>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Salvatore Pitanza' }}</title>

  <link rel="icon" type="image/png" href="{{ asset('assets/icon/code.png') }}">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
</head>

<body class="guest-site w-full h-full bg-light font-display text-black dark:bg-black/95 dark:text-zinc-100">
  <livewire:guest.components.header-nav />
  {{ $slot }}
  <livewire:guest.components.footer />
  @livewireScripts
  @fluxScripts
</body>

</html>