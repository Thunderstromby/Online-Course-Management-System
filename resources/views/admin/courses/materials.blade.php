@php
  $title = __('Learning Materials');
  $courseId = $course->id ?? '';
  $courseTitle = $course->title ?? __('Unavailable');
  $rows = $rows ?? $materials ?? [];
  if (is_array($rows)) {
    $rows = array_map(static fn ($item) => is_array($item) ? (object) $item : $item, $rows);
  }
@endphp
<x-layouts.admin :title="$title" :identity="$identity ?? ''" activePath="courses">
  <div class="container stack stack--lg">
    <div class="cluster cluster--between">
      <div class="stack">
        <p class="eyebrow">{{ __('Course management') }}</p>
        <h2>{{ __('Manage Learning Materials') }}</h2>
        <p class="small">{{ __('Course') }}: {{ $courseTitle }}</p>
      </div>
      <a class="btn btn--secondary" href="{{ route('admin.courses.index') }}">{{ __('Back to Course Management') }}</a>
    </div>

    <section class="card stack" aria-labelledby="existing-materials-heading">
      <h3 id="existing-materials-heading">{{ __('Existing learning materials') }}</h3>
      @if ($materialsError ?? false)
        <x-ui.error-state :title="__('Materials could not be loaded')" :message="__('The material list could not be retrieved.')">
          <a class="btn btn--secondary" href="{{ route('admin.courses.materials', ['course' => $courseId]) }}">{{ __('Retry') }}</a>
        </x-ui.error-state>
      @elseif ($materialsLoading ?? false)
        <x-ui.loading-state :label="__('Loading learning materials')" />
      @else
        @forelse ($rows ?? [] as $material)
          <x-portal.material-row :material="$material" />
        @empty
          <x-ui.empty-state :title="__('No learning materials')" :message="__('Upload a PDF or save a text material to begin.')" />
        @endforelse
      @endif
    </section>

    <section class="card stack" aria-labelledby="pdf-upload-heading">
      <h3 id="pdf-upload-heading">{{ __('Upload PDF') }}</h3>
      <form class="form" method="POST" action="{{ route('admin.materials.store', ['course' => $courseId]) }}" enctype="multipart/form-data">
        @csrf
        <div class="field file-input">
          <label class="field__label" for="pdf">{{ __('PDF file') }}</label>
          <input class="field__control" id="pdf" name="pdf" type="file" accept=".pdf,application/pdf" @error('pdf') aria-invalid="true" aria-describedby="pdf-error" @enderror>
          <p class="field__hint">{{ __('PDF files only.') }}</p>
          @error('pdf')<p class="field__error" id="pdf-error">{{ $message }}</p>@enderror
        </div>
        @if (! is_null($uploadProgress ?? null))
          <x-ui.progress :value="$uploadProgress" :label="__('Upload progress')" />
        @endif
        <div class="cluster">
          <button class="btn btn--primary" type="submit">{{ __('Upload PDF') }}</button>
        </div>
      </form>
      @if ($uploadError ?? false)
        <x-ui.feedback kind="error" :title="__('Upload interrupted')" :message="__('The file was not uploaded. Check the file and try again.')">
          <a class="btn btn--secondary" href="{{ route('admin.courses.materials', ['course' => $courseId]) }}">{{ __('Retry') }}</a>
        </x-ui.feedback>
      @endif
    </section>

    <section class="card stack" aria-labelledby="text-material-heading">
      <h3 id="text-material-heading">{{ __('Text material') }}</h3>
      <form class="form" method="POST" action="{{ route('admin.materials.store', ['course' => $courseId]) }}">
        @csrf
        <div class="field">
          <label class="field__label" for="material-title">{{ __('Material title') }}</label>
          <input class="field__control" id="material-title" name="title" type="text" value="{{ old('title') }}" @error('title') aria-invalid="true" aria-describedby="material-title-error" @enderror>
          @error('title')<p class="field__error" id="material-title-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
          <label class="field__label" for="content">{{ __('Text content') }}</label>
          <textarea class="field__control" id="content" name="content" @error('content') aria-invalid="true" aria-describedby="content-error" @enderror>{{ old('content') }}</textarea>
          @error('content')<p class="field__error" id="content-error">{{ $message }}</p>@enderror
        </div>
        <div class="cluster">
          <button class="btn btn--primary" type="submit">{{ __('Save Text Material') }}</button>
        </div>
      </form>
      @if ($textError ?? false)
        <x-ui.feedback kind="error" :title="__('Text material could not be saved')" :message="__('The content was not saved. Try again.')" />
      @endif
    </section>
  </div>
</x-layouts.admin>
