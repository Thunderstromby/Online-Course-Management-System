@php
  $title = __('Enrollment Monitoring');
  $rows = $rows ?? $enrollments ?? [];
  if (is_array($rows)) {
    $rows = array_map(static fn ($item) => is_array($item) ? (object) $item : $item, $rows);
  }
@endphp
<x-layouts.admin :title="$title" :identity="$identity ?? ''" activePath="enrollments">
  <div class="container stack stack--lg">
    <div class="stack">
      <p class="eyebrow">{{ __('Monitoring') }}</p>
      <h2>{{ __('Enrollment Monitoring') }}</h2>
      <p class="small">{{ __('Enrollment records are presented read-only.') }}</p>
    </div>

    <section aria-labelledby="enrollment-total-heading">
      <h3 id="enrollment-total-heading">{{ __('Enrollment overview') }}</h3>
      <x-portal.stat-card :label="__('Total Enrollments')" :value="$stats->enrollments ?? null" />
    </section>

    @if ($enrollmentsError ?? false)
      <x-ui.error-state :title="__('Enrollments could not be loaded')" :message="__('The enrollment list could not be retrieved.')">
        <a class="btn btn--secondary" href="{{ route('admin.enrollments.index') }}">{{ __('Retry') }}</a>
      </x-ui.error-state>
    @elseif ($enrollmentsLoading ?? false)
      <x-ui.loading-state :label="__('Loading enrollment records')" />
    @else
      <div class="card stack">
        <div class="scroll-region" role="region" tabindex="0" aria-label="{{ __('Enrollment records table') }}">
          <table class="table">
            <caption>{{ __('Enrollment records') }}</caption>
            <thead>
              <tr>
                <th scope="col">{{ __('Student') }}</th>
                <th scope="col">{{ __('Course') }}</th>
                <th scope="col">{{ __('Enrollment date') }}</th>
                <th scope="col">{{ __('Status') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($rows ?? [] as $row)
                <tr>
                  <td>{{ $row->student ?? $row->student_name ?? __('Unavailable') }}</td>
                  <td>{{ $row->course ?? $row->course_title ?? __('Unavailable') }}</td>
                  <td>{{ $row->enrolled_at ?? $row->enrollment_date ?? __('Unavailable') }}</td>
                  <td><x-ui.badge>{{ $row->status ?? __('Unavailable') }}</x-ui.badge></td>
                </tr>
              @empty
                <tr>
                  <td colspan="4">
                    <x-ui.empty-state :title="__('No enrollment records')" :message="__('Enrollment records appear here once they exist.')" />
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @endif
  </div>
</x-layouts.admin>
