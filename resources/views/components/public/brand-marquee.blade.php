{{-- Shared decorative signature below the footer on public pages (architecture §5.4). --}}
<section class="brand-marquee" aria-label="{{ __('NEXORA brand signature') }}" data-effects-region>
  <div class="brand-marquee__track" aria-hidden="true">
    @for ($i = 0; $i < 8; $i++)
      <span class="brand-marquee__word {{ $i % 2 === 1 ? 'brand-marquee__word--outline' : '' }}">NEXORA</span>
    @endfor
  </div>
  <button class="btn btn--secondary btn--compact brand-marquee__toggle" type="button" data-effects-toggle aria-pressed="false">
    {{ __('Pause Effects') }}
  </button>
</section>
