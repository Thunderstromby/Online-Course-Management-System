@php
  $title = __('Contact Messages');
  $rows = $rows ?? $messages ?? [];
  if (is_array($rows)) {
    $rows = array_map(static fn ($item) => is_array($item) ? (object) $item : $item, $rows);
  }
  $selectedMessage = $selectedMessage ?? null;
@endphp
<x-layouts.admin :title="$title" :identity="$identity ?? ''" activePath="messages">
  <div class="container stack stack--lg">
    <div class="cluster cluster--between">
      <div class="stack">
        <p class="eyebrow">{{ __('Inbox') }}</p>
        <h2>{{ __('Contact Messages') }}</h2>
        <p class="small">{{ __('Review submitted messages and mark them as read.') }}</p>
      </div>
      <x-portal.stat-card :label="__('Unread Messages')" :value="$unread ?? $stats->unread ?? null" />
    </div>

    @if ($messagesError ?? false)
      <x-ui.error-state :title="__('Messages could not be loaded')" :message="__('The message list could not be retrieved.')">
        <a class="btn btn--secondary" href="{{ route('admin.messages.index') }}">{{ __('Retry') }}</a>
      </x-ui.error-state>
    @elseif ($messagesLoading ?? false)
      <x-ui.loading-state :label="__('Loading messages')" />
    @else
      <div class="card stack">
        <div class="scroll-region" role="region" tabindex="0" aria-label="{{ __('Contact messages table') }}">
          <table class="table">
            <caption>{{ __('Contact messages') }}</caption>
            <thead>
              <tr>
                <th scope="col">{{ __('Sender') }}</th>
                <th scope="col">{{ __('Email address') }}</th>
                <th scope="col">{{ __('Subject') }}</th>
                <th scope="col">{{ __('Message preview') }}</th>
                <th scope="col">{{ __('Status') }}</th>
                <th scope="col">{{ __('Actions') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($rows ?? [] as $row)
                <tr>
                  <td>{{ $row->name ?? $row->sender_name ?? __('Unavailable') }}</td>
                  <td>{{ $row->email ?? $row->sender ?? __('Unavailable') }}</td>
                  <td>{{ $row->subject ?? __('Unavailable') }}</td>
                  <td>{{ $row->preview ?? $row->message ?? __('Unavailable') }}</td>
                  <td><x-ui.badge>{{ $row->status ?? __('Unavailable') }}</x-ui.badge></td>
                  <td>
                    <div class="table__actions">
                      <button class="btn btn--secondary" type="button" data-drawer-open aria-controls="message-dialog">{{ __('View Message') }}</button>
                      @if (($row->is_read ?? null) !== true && ($row->status ?? null) !== 'read')
                        <form method="POST" action="{{ route('admin.messages.read', ['message' => $row->id ?? '']) }}">
                          @csrf
                          @method('PATCH')
                          <button class="btn btn--secondary" type="submit">{{ __('Mark as Read') }}</button>
                        </form>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6">
                    <x-ui.empty-state :title="__('No contact messages')" :message="__('Submitted messages appear here once they exist.')" />
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @endif

    <x-ui.modal id="message-dialog" wide :title="__('Message details')">
      <div class="stack">
        <div class="field">
          <span class="field__label">{{ __('Sender') }}</span>
          <span>{{ $selectedMessage->name ?? $selectedMessage->sender_name ?? __('Unavailable') }}</span>
        </div>
        <div class="field">
          <span class="field__label">{{ __('Email address') }}</span>
          <span>{{ $selectedMessage->email ?? $selectedMessage->sender ?? __('Unavailable') }}</span>
        </div>
        <div class="field">
          <span class="field__label">{{ __('Subject') }}</span>
          <span>{{ $selectedMessage->subject ?? __('Unavailable') }}</span>
        </div>
        <div class="field">
          <span class="field__label">{{ __('Message') }}</span>
          <span>{{ $selectedMessage->message ?? $selectedMessage->content ?? __('Unavailable') }}</span>
        </div>
        <div class="field">
          <span class="field__label">{{ __('Status') }}</span>
          <span><x-ui.badge>{{ $selectedMessage->status ?? __('Unavailable') }}</x-ui.badge></span>
        </div>
      </div>
      <div class="modal__actions">
        @if (($canMarkRead ?? false) && ($selectedMessage ?? null))
          <form method="POST" action="{{ route('admin.messages.read', ['message' => $selectedMessage->id ?? '']) }}">
            @csrf
            @method('PATCH')
            <button class="btn btn--primary" type="submit">{{ __('Mark as Read') }}</button>
          </form>
        @endif
        <button class="btn btn--secondary" type="button" data-drawer-close>{{ __('Close') }}</button>
      </div>
      @if ($readError ?? false)
        <x-ui.feedback kind="error" :title="__('Read status could not be updated')" :message="__('The message was not marked as read. Try again.')" />
      @endif
    </x-ui.modal>
  </div>
</x-layouts.admin>
