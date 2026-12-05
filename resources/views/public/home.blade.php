<x-layouts.public :title="'Home'" :description="__('NEXORA — Knowledge takes new form. An institution-focused online course management system.')" activePath="home">
  {{-- 2. Cinematic Hero --}}
  <x-public.hero
    eyebrow="NEXORA — The Art of Learning."
    title="Knowledge takes new form."
    :sculpture="true"
    :lead="__('An institution-focused digital academy built like an architectural library—calm, structured, and devoted to deliberate study.')"
    :primaryLabel="__('Explore Courses')"
    :primaryHref="route('courses.index')"
    :secondaryLabel="__('About NEXORA')"
    :secondaryHref="route('about')"
  />

  {{-- 3. Platform Introduction --}}
  <section class="section container">
    <div class="grid introduction">
      <div class="col-span-5">
        <div class="editorial-art editorial-art--portrait" aria-hidden="true" data-parallax></div>
      </div>
      <div class="col-span-7 stack stack--lg introduction__copy">
        <p class="eyebrow">{{ __('THE ACADEMY') }}</p>
        <h2>{{ __('Learning, refined.') }}</h2>
        <div class="purpose-rule" aria-hidden="true"></div>
        <p>{{ __('NEXORA replaces the noise of commercial course marketplaces with an ordered academic environment. Institutions publish structured courses with curated PDF and written materials, while students enroll directly and progress at a measured, deliberate pace.') }}</p>
        <p>{{ __('Every surface is designed to reduce visual friction—moving naturally from warm editorial discovery into calm, distraction-free study.') }}</p>
      </div>
    </div>
  </section>

  {{-- 4. Course Discovery --}}
  <section class="section container">
    <div class="discovery-heading">
      <x-public.section-heading :eyebrow="__('CURATED EXHIBITION')" title="Discover your next course." />
      <a class="btn btn--tertiary btn--compact" href="{{ route('courses.index') }}">{{ __('Explore All Courses') }} <span aria-hidden="true">→</span></a>
    </div>

    <div class="home-course-grid" aria-live="polite">
      @forelse ($courses ?? [] as $course)
        <x-public.course-card :course="$course" :href="route('courses.show', $course)" />
      @empty
        <x-ui.empty-state
          :title="__('No courses to show yet')"
          :message="__('Course information is not available right now. Please check back later.')"
        />
      @endforelse
    </div>
  </section>

  {{-- 5. Learning Experience --}}
  <section class="section section--alt">
    <div class="container">
      <div class="grid">
        <div class="col-span-5 journey-intro">
          <x-public.section-heading
            :eyebrow="__('THE LEARNING JOURNEY')"
            :title="__('Learning, at your own pace.')"
            :lead="__('A quiet, linear academic structure designed so students move from discovery into sustained reading without friction.')"
          />
          <div class="journey-intro__art" aria-hidden="true"></div>
        </div>
        <div class="col-span-7">
          <ol class="editorial-list">
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">01</span>
              <div class="editorial-list__content">
              <h3>Browse courses</h3>
              <p class="small">{{ __('Explore the catalog and find a subject that fits your goals.') }}</p>
              </div>
            </li>
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">02</span>
              <div class="editorial-list__content">
              <h3>Enroll instantly</h3>
              <p class="small">{{ __('Join a course directly, without a separate payment step.') }}</p>
              </div>
            </li>
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">03</span>
              <div class="editorial-list__content">
              <h3>Access PDF and text materials</h3>
              <p class="small">{{ __('Read PDF and text learning resources from one place.') }}</p>
              </div>
            </li>
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">04</span>
              <div class="editorial-list__content">
              <h3>Track learning progress</h3>
              <p class="small">{{ __('See your progress from the learning you complete.') }}</p>
              </div>
            </li>
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">05</span>
              <div class="editorial-list__content">
              <h3>Continue learning</h3>
              <p class="small">{{ __('Return to your enrolled courses when you are ready to study again.') }}</p>
              </div>
            </li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  {{-- 6. Cinematic Statement --}}
  <section class="section section--dark">
    <div class="container">
      <div class="grid">
        <div class="col-span-6 stack stack--lg">
          <p class="eyebrow">{{ __('THE ART OF LEARNING') }}</p>
          <h2>{{ __('Knowledge opens new perspectives.') }}</h2>
          <hr class="divider" style="border-color: var(--color-gold);">
          <p class="lead">{{ __('Every course is an invitation to look closer, think differently and keep growing.') }}</p>
        </div>
        <div class="col-span-6">
          <div class="sculpture-poster" aria-hidden="true"></div>
        </div>
      </div>
    </div>
  </section>

  {{-- 7. Final CTA --}}
  <section class="section section--alt">
    <div class="container">
      <div class="stack" style="text-align: center; max-width: 680px; margin-inline: auto;">
        <h2>{{ __('Begin your learning journey.') }}</h2>
        <p class="lead">{{ __('Create a student account to enroll in courses and keep track of what you learn.') }}</p>
        <div class="cluster" style="justify-content: center;">
          <a class="btn btn--primary btn--large" href="{{ route('register') }}" data-magnetic>{{ __('Create Student Account') }}</a>
          <a class="btn btn--secondary btn--large" href="{{ route('courses.index') }}">{{ __('Explore Courses') }}</a>
        </div>
      </div>
    </div>
  </section>
</x-layouts.public>
