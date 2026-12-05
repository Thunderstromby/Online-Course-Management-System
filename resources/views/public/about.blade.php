<x-layouts.public :title="'About Us'" :description="__('About NEXORA — an institution-focused online course management system.')" activePath="about">
  {{-- 2. About Hero --}}
  <x-public.hero
    :eyebrow="__('OUR IDENTITY')"
    title="About NEXORA"
    :artwork="true"
    :lead="__('NEXORA is an institution-focused Online Course Management System built to restore architectural calm, intellectual rigor, and clarity to digital education.')"
  />

  {{-- 3. Our Purpose --}}
  <section class="section container">
    <div class="grid introduction">
      <div class="col-span-5">
        <div class="editorial-art editorial-art--portrait" aria-hidden="true" data-parallax></div>
      </div>
      <div class="col-span-7 introduction__copy">
        <x-public.section-heading :eyebrow="__('PURPOSE & OBJECTIVES')" :title="__('Our purpose')">
          <div class="purpose-rule" aria-hidden="true"></div>
          <p>{{ __('Most online learning platforms treat education as a crowded marketplace. NEXORA is designed around a different premise: an institutional academy should feel as composed and enduring as a physical library.') }}</p>
          <p>{{ __('Our objective is to give institutions a structured system to organize courses and primary reading materials, while giving students a focused space to enroll directly, study without distraction, and track their confirmed progress.') }}</p>
        </x-public.section-heading>
      </div>
    </div>
  </section>

  {{-- 4. Our Learning Philosophy --}}
  <section class="section section--alt">
    <div class="container">
      <div class="philosophy-layout">
      <x-public.section-heading :eyebrow="__('PRINCIPLES')" :title="__('Our learning philosophy')" :lead="__('Four foundational commitments shape how knowledge is structured and studied across the platform.')" />
      <div class="philosophy-cards">
        <article class="card col-span-6">
          <h3><i data-lucide="book-open" width="20" height="20" stroke-width="1.75" aria-hidden="true"></i>{{ __('Accessible Learning') }}</h3>
          <p class="small">{{ __('Learning resources are presented clearly so they are easy to find and follow.') }}</p>
        </article>
        <article class="card col-span-6">
          <h3><i data-lucide="layers" width="20" height="20" stroke-width="1.75" aria-hidden="true"></i>{{ __('Organized Content') }}</h3>
          <p class="small">{{ __('Courses and materials are arranged in a consistent, predictable structure.') }}</p>
        </article>
        <article class="card col-span-6">
          <h3><i data-lucide="compass" width="20" height="20" stroke-width="1.75" aria-hidden="true"></i>{{ __('Independent Progress') }}</h3>
          <p class="small">{{ __('Learners can follow their own path and see progress from completed work.') }}</p>
        </article>
        <article class="card col-span-6">
          <h3><i data-lucide="search" width="20" height="20" stroke-width="1.75" aria-hidden="true"></i>{{ __('Course Discovery') }}</h3>
          <p class="small">{{ __('A simple catalog makes it straightforward to explore available courses.') }}</p>
        </article>
      </div>
      </div>
    </div>
  </section>

  {{-- 5. The NEXORA Experience --}}
  <section class="section section--dark">
    <div class="container">
      <div class="grid">
        <div class="col-span-6 stack">
          <x-public.section-heading :title="__('The NEXORA Experience')" />
          <article class="card">
            <h3>{{ __('Enrollment') }}</h3>
            <p class="small">{{ __('Enroll in a course directly, without a separate payment step.') }}</p>
          </article>
          <article class="card">
            <h3>{{ __('PDF and Text Resources') }}</h3>
            <p class="small">{{ __('Study from PDF and text learning materials.') }}</p>
          </article>
          <article class="card">
            <h3>{{ __('Personal Dashboard') }}</h3>
            <p class="small">{{ __('Keep your courses and learning in one personal workspace.') }}</p>
          </article>
          <article class="card">
            <h3>{{ __('Progress Tracking') }}</h3>
            <p class="small">{{ __('Follow your progress as you complete learning units.') }}</p>
          </article>
        </div>
        <div class="col-span-6">
          <div class="sculpture-poster" aria-hidden="true"></div>
        </div>
      </div>
    </div>
  </section>

  {{-- 6. Institutional Context --}}
  <section class="section container">
    <div class="stack" style="max-width: 760px;">
      <x-public.section-heading :title="__('Institutional Context')" />
      <x-ui.empty-state
        :title="__('Institution information pending')"
        :message="__('Approved institutional details have not been supplied yet.')"
      />
    </div>
  </section>

  {{-- 7. Final CTA --}}
  <section class="section section--alt">
    <div class="container">
      <div class="stack" style="text-align: center; max-width: 680px; margin-inline: auto;">
        <h2>{{ __('Discover what you can learn.') }}</h2>
        <p class="lead">{{ __('Explore the course catalog and choose where to begin.') }}</p>
        <div class="cluster" style="justify-content: center;">
          <a class="btn btn--primary btn--large" href="{{ route('courses.index') }}">{{ __('Explore Courses') }}</a>
          <a class="btn btn--secondary btn--large" href="{{ route('register') }}">{{ __('Get Started') }}</a>
        </div>
      </div>
    </div>
  </section>
</x-layouts.public>
