<x-layouts.public :title="'Course Catalog'" :description="__('Explore the NEXORA course catalog.')" activePath="courses">
  {{-- 2. Catalog Header --}}
  <x-public.hero
    title="Explore Courses"
    :lead="__('Discover your next learning opportunity.')"
  />

  {{-- 3. Search and Filter Controls --}}
  <section class="container">
    <form method="GET" action="{{ route('courses.index') }}" class="form" role="search">
      <div class="grid">
        <div class="field col-span-8">
          <label class="field__label" for="course-search">{{ __('Search courses') }}</label>
          <input class="field__control" type="search" id="course-search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search courses') }}">
        </div>
        <div class="field col-span-4">
          <label class="field__label" for="course-category">{{ __('Category') }}</label>
          <select class="field__control" id="course-category" name="category">
            <option value="">{{ __('All categories') }}</option>
          </select>
        </div>
        <div class="col-span-12 cluster">
          <button class="btn btn--secondary btn--compact" type="reset">{{ __('Clear Filters') }}</button>
        </div>
      </div>
    </form>
  </section>

  {{-- 4. Course Grid / 5. Catalog Feedback Area --}}
  <section class="section container" aria-live="polite">
    @if (isset($courses))
      <p class="small" style="margin-bottom: var(--space-6);">{{ __('Matching courses') }}: {{ count($courses) }}</p>
    @endif

    @if ($errors->any())
      <x-ui.error-state
        :title="__('Courses could not be loaded')"
        :message="__('Please review your filters and try again.')"
      >
        <a class="btn btn--secondary btn--compact" href="{{ route('courses.index') }}">{{ __('Clear Filters') }}</a>
      </x-ui.error-state>
    @elseif (! isset($courses))
      <x-ui.loading-state :label="__('Loading courses')" />
    @else
      <div class="course-grid">
        @forelse ($courses ?? [] as $course)
          <x-public.course-card :course="$course" :href="route('courses.show', $course)" />
        @empty
          <x-ui.empty-state
            :title="__('No courses available')"
            :message="__('There are no courses to display right now.')"
          >
            @if (request()->filled('q') || request()->filled('category'))
              <x-ui.feedback
                kind="info"
                :title="__('No matching results')"
                :message="__('Try different search terms or clear the filters.')"
              >
                <a class="btn btn--secondary btn--compact" href="{{ route('courses.index') }}">{{ __('Clear Filters') }}</a>
              </x-ui.feedback>
            @endif
          </x-ui.empty-state>
        @endforelse
      </div>
    @endif
  </section>
</x-layouts.public>
