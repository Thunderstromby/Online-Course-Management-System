@props(['role' => 'student', 'active' => ''])
@php
  $links = $role === 'admin'
    ? [
        'overview' => ['label' => __('Overview'), 'route' => 'admin.dashboard', 'icon' => 'layout-dashboard'],
        'courses' => ['label' => __('Courses'), 'route' => 'admin.courses.index', 'icon' => 'book-open'],
        'students' => ['label' => __('Students'), 'route' => 'admin.students.index', 'icon' => 'users'],
        'enrollments' => ['label' => __('Enrollments'), 'route' => 'admin.enrollments.index', 'icon' => 'clipboard-list'],
        'messages' => ['label' => __('Messages'), 'route' => 'admin.messages.index', 'icon' => 'mail'],
      ]
    : [
        'dashboard' => ['label' => __('Dashboard'), 'route' => 'student.dashboard', 'icon' => 'layout-dashboard'],
        'my-courses' => ['label' => __('My Courses'), 'route' => 'student.courses', 'icon' => 'book-open'],
        'profile' => ['label' => __('Profile'), 'route' => 'student.profile', 'icon' => 'user-round'],
      ];
@endphp
<aside class="sidebar" aria-label="{{ $role === 'admin' ? __('Administration navigation') : __('Student Portal Navigation') }}">
  <x-ui.brand-mark :light="true" />
  @if ($role === 'admin')<p class="eyebrow">{{ __('Administration') }}</p>@endif
  <nav class="sidebar__nav" aria-label="{{ __('Portal navigation') }}">
    @foreach ($links as $key => $link)
      <a class="sidebar__link" href="{{ route($link['route']) }}" @if ($active === $key) aria-current="page" @endif>
        <i data-lucide="{{ $link['icon'] }}" width="20" height="20" stroke-width="1.75" aria-hidden="true"></i>
        <span>{{ $link['label'] }}</span>
      </a>
    @endforeach
  </nav>
  <form class="sidebar__logout" method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="sidebar__link" type="submit">
      <i data-lucide="log-out" width="20" height="20" stroke-width="1.75" aria-hidden="true"></i>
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
