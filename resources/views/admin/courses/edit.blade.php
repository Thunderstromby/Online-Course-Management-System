@php
  $title = __('Edit Course');
  $courseId = $course->id ?? '';
  $courseTitle = $course->title ?? __('Unavailable');
  $thumbnailUrl = $course->thumbnail_url ?? null;
@endphp
<x-layouts.admin :title="$title" :identity="$identity ?? ''" activePath="courses">
  <div class="container stack stack--lg">
    <div class="cluster cluster--between">
      <div class="stack">
        <p class="eyebrow">{{ __('Course management') }}</p>
        <h2>{{ __('Edit Course') }}</h2>
        <p class="small">{{ __('Course') }}: {{ $courseTitle }}</p>
      </div>
      <a class="btn btn--secondary" href="{{ route('admin.courses.index') }}">{{ __('Back to Course Management') }}</a>
    </div>

    @if ($saved ?? false)
      <x-ui.feedback kind="success" :title="__('Changes saved')" :message="__('The course has been updated.')" />
    @endif

    @if ($notFound ?? false)
      <x-ui.error-state :title="__('Course not found')" :message="__('The requested course could not be retrieved.')">
        <a class="btn btn--secondary" href="{{ route('admin.courses.index') }}">{{ __('Back to Course Management') }}</a>
      </x-ui.error-state>
    @else
      <form class="form card" method="POST" action="{{ route('admin.courses.update', ['course' => $courseId]) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        @if ($errors->any())
          <div class="form__summary" role="alert" tabindex="-1">
            <p>{{ __('Please correct the following issues:') }}</p>
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="field">
          <label class="field__label" for="title">{{ __('Course title') }}</label>
          <input class="field__control" id="title" name="title" type="text" value="{{ old('title', $course->title ?? '') }}" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
          @error('title')<p class="field__error" id="title-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label class="field__label" for="description">{{ __('Course description') }}</label>
          <textarea class="field__control" id="description" name="description" @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $course->description ?? '') }}</textarea>
          @error('description')<p class="field__error" id="description-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label class="field__label" for="category">{{ __('Category') }}</label>
          <select class="field__control" id="category" name="category" @error('category') aria-invalid="true" aria-describedby="category-error" @enderror>
            <option value="">{{ __('Select a category') }}</option>
            @foreach ($categories ?? [] as $value => $optionLabel)
              <option value="{{ $value }}" @selected(old('category', (string) ($course->category ?? '')) === (string) $value)>{{ $optionLabel }}</option>
            @endforeach
          </select>
          @error('category')<p class="field__error" id="category-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label class="field__label" for="instructor">{{ __('Instructor') }}</label>
          <input class="field__control" id="instructor" name="instructor" type="text" value="{{ old('instructor', $course->instructor ?? '') }}" @error('instructor') aria-invalid="true" aria-describedby="instructor-error" @enderror>
          @error('instructor')<p class="field__error" id="instructor-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label class="field__label" for="duration">{{ __('Duration') }}</label>
          <input class="field__control" id="duration" name="duration" type="text" value="{{ old('duration', $course->duration ?? '') }}" @error('duration') aria-invalid="true" aria-describedby="duration-error" @enderror>
          @error('duration')<p class="field__error" id="duration-error">{{ $message }}</p>@enderror
        </div>

        <div class="field file-input">
          <label class="field__label" for="thumbnail">{{ __('Course thumbnail') }}</label>
          @if ($thumbnailUrl)
            <img class="card__media" src="{{ $thumbnailUrl }}" alt="{{ __('Course thumbnail') }}">
          @else
            <div class="card__media" role="img" aria-label="{{ __('Thumbnail preview unavailable') }}"></div>
          @endif
          <input class="field__control" id="thumbnail" name="thumbnail" type="file" accept="image/*" @error('thumbnail') aria-invalid="true" aria-describedby="thumbnail-error" @enderror>
          @error('thumbnail')<p class="field__error" id="thumbnail-error">{{ $message }}</p>@enderror
        </div>

        <div class="cluster">
          <button class="btn btn--primary" type="submit">{{ __('Save Changes') }}</button>
          <a class="btn btn--secondary" href="{{ route('admin.courses.index') }}">{{ __('Cancel') }}</a>
        </div>
      </form>

      <section class="card stack" aria-labelledby="materials-access-heading">
        <h3 id="materials-access-heading">{{ __('Learning materials') }}</h3>
        <p class="small">{{ __('Associated learning resources are managed on a separate screen.') }}</p>
        <a class="btn btn--secondary" href="{{ route('admin.courses.materials', ['course' => $courseId]) }}">{{ __('Manage Learning Materials') }}</a>
      </section>

      @if ($saveError ?? false)
        <x-ui.feedback kind="error" :title="__('Changes could not be saved')" :message="__('Review the highlighted fields and try again.')" />
      @endif
    @endif
  </div>
</x-layouts.admin>
