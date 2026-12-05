@props(['label' => '', 'value' => null])
<div class="stat-card">
  <span class="stat-card__label">{{ $label }}</span>
  @if (is_null($value))
    <span class="stat-card__value" aria-label="{{ __('Unavailable') }}">—</span>
  @else
    <span class="stat-card__value tabular">{{ $value }}</span>
  @endif
  {{ $slot }}
</div>
