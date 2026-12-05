@props(['role' => 'student', 'active' => ''])
@php
  $links = $role === 'admin'
    ? [
        'overview' => ['label' => __('Overview'), 'route' => 'admin.dashboard'],
        'courses' => ['label' => __('Courses'), 'route' => 'admin.courses.index'],
        'students' => ['label' => __('Students'), 'route' => 'admin.students.index'],
        'enrollments' => ['label' => __('Enrollments'), 'route' => 'admin.enrollments.index'],
        'messages' => ['label' => __('Messages'), 'route' => 'admin.messages.index'],
      ]
    : [
        'dashboard' => ['label' => __('Dashboard'), 'route' => 'student.dashboard'],
        'my-courses' => ['label' => __('My Courses'), 'route' => 'student.courses'],
        'profile' => ['label' => __('Profile'), 'route' => 'student.profile'],
      ];
@endphp
<aside class="sidebar" aria-label="{{ $role === 'admin' ? __('Administration navigation') : __('Student Portal Navigation') }}">
  <x-ui.brand-mark :light="true" />
  @if ($role === 'admin')<p class="eyebrow">{{ __('Administration') }}</p>@endif
  <nav class="sidebar__nav" aria-label="{{ __('Portal navigation') }}">
    @foreach ($links as $key => $link)
      <a class="sidebar__link" href="{{ route($link['route']) }}" @if ($active === $key) aria-current="page" @endif>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="8" /></svg>
        <span>{{ $link['label'] }}</span>
      </a>
    @endforeach
  </nav>
  <form class="sidebar__logout" method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="sidebar__link" type="submit">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M15 4h5v16h-5M3 12h12m-4-4 4 4-4 4" /></svg>
      <span>{{ __('Log Out') }}</span>
    </button>
  </form>
</aside>

<dialog class="drawer only-mobile" id="portal-drawer" aria-label="{{ __('Portal navigation') }}">
  <div class="drawer__panel">
    <button class="btn btn--secondary btn--compact" type="button" data-drawer-close>{{ __('Close') }}</button>
    <nav class="sidebar__nav" aria-label="{{ __('Mobile portal navigation') }}">
      @foreach ($links as $link)
        <a class="btn btn--tertiary" href="{{ route($link['route']) }}">{{ $link['label'] }}</a>
      @endforeach
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn--secondary" type="submit">{{ __('Log Out') }}</button></form>
    </nav>
  </div>
</dialog>
