@props(['id', 'title' => '', 'wide' => false])
<dialog id="{{ $id }}" class="modal {{ $wide ? 'modal--wide' : '' }}" aria-labelledby="{{ $id }}-title">
  @if ($title)<h2 id="{{ $id }}-title">{{ $title }}</h2>@endif
  {{ $slot }}
</dialog>
