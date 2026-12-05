@props(['material' => null, 'completed' => null, 'actionLabel' => null, 'actionHref' => '#'])
<div class="material-row">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M6 3h9l4 4v14H6z" /></svg>
  <div class="stack" style="flex:1">
    <span>{{ $material?->title ?? __('Material unavailable') }}</span>
    <span class="card__meta">{{ $material?->type ?? __('Type unavailable') }}</span>
  </div>
  @if (! is_null($completed))<x-ui.badge :tone="$completed ? 'success' : 'neutral'">{{ $completed ? __('Completed') : __('Not complete') }}</x-ui.badge>@endif
  @if ($actionLabel)<a class="btn btn--secondary btn--compact" href="{{ $actionHref }}">{{ $actionLabel }}</a>@endif
</div>
