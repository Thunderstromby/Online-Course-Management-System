@props(['label' => 'Loading'])
<div class="loading-state" role="status" aria-live="polite" aria-busy="true" {{ $attributes }}>
  <span class="btn__spinner" aria-hidden="true"></span>
  <span>{{ $label }}</span>
  <div class="skeleton skeleton--text" aria-hidden="true"></div>
  <div class="skeleton skeleton--media" aria-hidden="true"></div>
</div>
