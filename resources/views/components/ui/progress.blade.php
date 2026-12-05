@props(['value' => null, 'label' => ''])
@if (is_null($value))
  <x-ui.feedback kind="info" :title="__('Progress unavailable')" :message="__('Progress data is not available.')" />
@else
  <div class="progress" role="progressbar" aria-label="{{ $label }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) $value }}">
    <div class="progress__track"><div class="progress__fill" style="width: {{ max(0, min(100, (int) $value)) }}%"></div></div>
    <span class="progress__label">{{ (int) $value }}%</span>
  </div>
@endif
