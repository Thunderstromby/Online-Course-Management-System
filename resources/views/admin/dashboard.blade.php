@php($title = __('Platform Overview'))
<x-layouts.admin :title="$title" :identity="$identity ?? ''" activePath="overview">
  <div class="container stack stack--lg">
    <div class="cluster cluster--between">
      <div class="stack">
        <p class="eyebrow">{{ __('Administration') }}</p>
        <h2>{{ __('Platform overview') }}</h2>
        <p class="small">{{ __('Manage courses, students, enrollments and messages from one place.') }}</p>
      </div>
    </div>

    @if ($statsError ?? false)
      <x-ui.feedback kind="error" :title="__('Statistics unavailable')" :message="__('Statistics could not be loaded.')">
        <a class="btn btn--secondary" href="{{ route('admin.dashboard') }}">{{ __('Retry') }}</a>
      </x-ui.feedback>
    @elseif ($statsLoading ?? false)
      <x-ui.loading-state :label="__('Loading statistics')" />
    @else
      <section class="stack" aria-labelledby="overview-stats-heading">
        <h3 id="overview-stats-heading">{{ __('Overview statistics') }}</h3>
        <div class="grid">
          <div class="col-span-4">
            <x-portal.stat-card :label="__('Total Courses')" :value="$stats->courses ?? null" />
          </div>
          <div class="col-span-4">
            <x-portal.stat-card :label="__('Total Students')" :value="$stats->students ?? null" />
          </div>
          <div class="col-span-4">
            <x-portal.stat-card :label="__('Total Enrollments')" :value="$stats->enrollments ?? null" />
          </div>
          <div class="col-span-4">
            <x-portal.stat-card :label="__('Active Students')" :value="$stats->active_students ?? $stats->activeStudents ?? null" />
          </div>
          <div class="col-span-4">
            <x-portal.stat-card :label="__('Unread Messages')" :value="$stats->unread ?? $stats->unreadMessages ?? null" />
          </div>
        </div>
        <p class="small">{{ __('Metrics without an approved calculation are shown as unavailable.') }}</p>
      </section>
    @endif

    <section class="card stack" aria-labelledby="quick-actions-heading">
      <h3 id="quick-actions-heading">{{ __('Quick management actions') }}</h3>
      <div class="cluster">
        <a class="btn btn--primary" href="{{ route('admin.courses.create') }}">{{ __('Add Course') }}</a>
        <a class="btn btn--secondary" href="{{ route('admin.courses.index') }}">{{ __('Manage Courses') }}</a>
        <a class="btn btn--secondary" href="{{ route('admin.students.index') }}">{{ __('Manage Students') }}</a>
        <a class="btn btn--secondary" href="{{ route('admin.enrollments.index') }}">{{ __('View Enrollments') }}</a>
        <a class="btn btn--secondary" href="{{ route('admin.messages.index') }}">{{ __('View Messages') }}</a>
      </div>
    </section>
  </div>
</x-layouts.admin>
