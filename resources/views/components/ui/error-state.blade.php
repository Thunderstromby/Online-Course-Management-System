@props(['title' => '', 'message' => ''])
<div class="error-state" role="alert" {{ $attributes }}>
  @if ($title)<h3>{{ $title }}</h3>@endif
  @if ($message)<p>{{ $message }}</p>@endif
  {{ $slot }}
</div>
