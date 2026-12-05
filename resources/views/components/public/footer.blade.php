<footer class="site-footer">
  <div class="container cluster cluster--between">
    <div>
      <x-ui.brand-mark :light="false" />
      <p class="small">{{ __('An institution-focused online course management system — the art of learning.') }}</p>
    </div>
    <nav class="cluster" aria-label="{{ __('Footer navigation') }}">
      <a href="{{ route('home') }}">{{ __('Home') }}</a>
      <a href="{{ route('about') }}">{{ __('About Us') }}</a>
      <a href="{{ route('courses.index') }}">{{ __('Courses') }}</a>
      <a href="{{ route('contact') }}">{{ __('Contact Us') }}</a>
      <a href="{{ route('student.login') }}">{{ __('Student Login') }}</a>
    </nav>
  </div>
</footer>
