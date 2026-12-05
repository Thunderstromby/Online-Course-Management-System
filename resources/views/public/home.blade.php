<x-layouts.public :title="'Home'" :description="__('NEXORA — Knowledge takes new form. An institution-focused online course management system.')" activePath="home">
  {{-- 2. Cinematic Hero --}}
  <x-public.hero
    eyebrow="NEXORA — The Art of Learning."
    title="Knowledge takes new form."
    :sculpture="true"
    :lead="__('NEXORA is an organized space to discover knowledge, follow a clear learning path and track your own progress.')"
    :primaryLabel="__('Explore Courses')"
    :primaryHref="route('courses.index')"
    :secondaryLabel="__('About NEXORA')"
    :secondaryHref="route('about')"
  />

  {{-- 3. Platform Introduction --}}
  <section class="section container">
    <div class="grid">
      <div class="col-span-6">
        <div class="card__media" role="img" data-parallax aria-label="{{ __('Architectural educational artwork') }}"></div>
      </div>
      <div class="col-span-6 stack stack--lg">
        <p class="eyebrow">{{ __('THE ACADEMY') }}</p>
        <h2>{{ __('Learning, refined.') }}</h2>
        <p class="lead">{{ __('NEXORA brings course discovery, learning materials and personal progress together in one calm, focused place.') }}</p>
        <p>{{ __('The platform is designed for independent learning: find a course, study its materials and follow your progress without distraction.') }}</p>
      </div>
    </div>
  </section>

  {{-- 4. Course Discovery --}}
  <section class="section container">
    <x-public.section-heading
      title="Discover your next course."
      :lead="__('A selection of courses available to explore.')"
    >
      <a class="btn btn--tertiary btn--compact" href="{{ route('courses.index') }}">{{ __('Explore All Courses') }}</a>
    </x-public.section-heading>

    <div class="course-grid" aria-live="polite">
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
        <div class="col-span-4">
          <x-public.section-heading
            :eyebrow="__('THE LEARNING JOURNEY')"
            :title="__('Learning, at your own pace.')"
            :lead="__('A clear path from discovery to continued study.')"
          />
        </div>
        <div class="col-span-8">
          <ol class="editorial-list">
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">01</span>
              <h3>Browse courses</h3>
              <p class="small">{{ __('Explore the catalog and find a subject that fits your goals.') }}</p>
            </li>
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">02</span>
              <h3>Enroll instantly</h3>
              <p class="small">{{ __('Join a course directly, without a separate payment step.') }}</p>
            </li>
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">03</span>
              <h3>Access PDF and text materials</h3>
              <p class="small">{{ __('Read PDF and text learning resources from one place.') }}</p>
            </li>
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">04</span>
              <h3>Track learning progress</h3>
              <p class="small">{{ __('See your progress from the learning you complete.') }}</p>
            </li>
            <li class="editorial-list__item" data-reveal-item>
              <span class="editorial-list__number" aria-hidden="true">05</span>
              <h3>Continue learning</h3>
              <p class="small">{{ __('Return to your enrolled courses when you are ready to study again.') }}</p>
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
          <div class="card__media" role="img" data-parallax aria-label="{{ __('Knowledge sculpture artwork') }}"></div>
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
