@props(['kind' => 'info', 'title' => '', 'message' => ''])
@php $role = $kind === 'error' ? 'alert' : 'status'; @endphp
<div class="feedback feedback--{{ $kind }}" role="{{ $role }}" aria-live="{{ $kind === 'error' ? 'assertive' : 'polite' }}" {{ $attributes }}>
  @if ($title)<p class="feedback__title">{{ $title }}</p>@endif
  @if ($message)<p>{{ $message }}</p>@endif
  {{ $slot }}
</div>
