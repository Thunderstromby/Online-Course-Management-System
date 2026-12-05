@props(['title' => '', 'message' => ''])
<div class="empty-state" {{ $attributes }}>
  @if ($title)<h3>{{ $title }}</h3>@endif
  @if ($message)<p>{{ $message }}</p>@endif
  {{ $slot }}
</div>
