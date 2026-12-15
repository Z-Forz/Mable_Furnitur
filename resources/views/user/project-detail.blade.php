@extends('layouts.user')

@section('title', 'Project Detail — Z_Furnitur')

@section('content')
<!-- Project Hero -->
    <section class="bg-surface-warm border-b border-border-subtle">
      <div class="p-gutter-lg lg:p-page-margin pt-20 lg:pt-24 flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between flex-wrap gap-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-label-mono uppercase text-on-surface-muted">
            <a href="{{ route('home') }}" class="hover:text-on-surface">Home</a>
            <span>/</span>
            <a href="{{ route('work') }}" class="hover:text-on-surface">Our Work</a>
            <span>/</span>
            <span class="text-on-surface">The Organic Residence</span>
          </nav>
          <a href="{{ route('work') }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-on-surface hover:text-on-surface-muted">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">west</span>
            <span>Back to Portfolio</span>
          </a>
        </div>
        <h1 class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface text-balance pt-gutter-sm">
          The Organic Residence
        </h1>
      </div>
      <div class="aspect-[21/9] w-full bg-muted-charcoal border-t border-border-subtle overflow-hidden">
        <img src="/images/asset_09_01b7c35e25.jpg" alt="The Organic Residence living room with custom teak credenza" class="w-full h-full object-cover">
      </div>
    </section>

    <!-- Project Metadata Bar -->
    <section class="bg-surface-sage border-b border-border-subtle px-gutter-lg lg:px-page-margin py-gutter-lg">
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
        <div>
          <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">CLIENT</span>
          <span class="font-headline text-headline-sm text-on-surface">Studio Tanah / Private</span>
        </div>
        <div>
          <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">CATEGORY</span>
          <span class="font-headline text-headline-sm text-on-surface">Residential</span>
        </div>
        <div>
          <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">YEAR</span>
          <span class="font-headline text-headline-sm text-on-surface tabular-nums">2025</span>
        </div>
        <div>
          <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">LOCATION</span>
          <span class="font-headline text-headline-sm text-on-surface">Jakarta, Indonesia</span>
        </div>
      </div>
    </section>

    <!-- Overview, Challenge & Approach -->
    <section class="bg-surface p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
          <span class="text-label-mono uppercase text-on-surface-muted">01 — OVERVIEW</span>
          <h2 class="font-headline text-headline-lg text-on-surface">Warmth Against Raw Concrete.</h2>
          <p class="text-body-md text-on-surface-muted max-w-prose">
            Commissioned for a two-story concrete home in South Jakarta, Z_Furnitur produced 18 bespoke pieces across the living hall, dining room, and private study—anchored by oversized solid teak joinery and breathable linen upholstery.
          </p>
        </div>

        <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-2 gap-gutter-lg lg:border-l border-border-subtle lg:pl-gutter-xl">
          <div class="flex flex-col gap-gutter-sm">
            <span class="text-label-mono uppercase text-on-surface-muted">02 — DESIGN CHALLENGE</span>
            <p class="text-body-md text-on-surface-muted">
              The residence features expansive board-formed concrete walls and high ceilings that risked feeling acoustically cold. Standard catalog furniture lacked the visual mass needed to anchor the proportions.
            </p>
          </div>
          <div class="flex flex-col gap-gutter-sm">
            <span class="text-label-mono uppercase text-on-surface-muted">03 — DESIGN APPROACH</span>
            <p class="text-body-md text-on-surface-muted">
              We engineered wide-plank teak frames with visible wedged tenons, low-slung seating profiles, and matte natural oil finishes that soften light reflection and age gracefully.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Materials Used -->
    <section class="bg-surface-lime p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-md">04 — MATERIALS USED</span>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
        <div class="border-t border-border-subtle pt-gutter-md">
          <h3 class="font-headline text-headline-sm text-on-surface">Perhutani Grade-A Teak</h3>
          <p class="text-body-sm text-on-surface-muted mt-gutter-xs">Kiln-dried to 11% moisture for structural stability.</p>
        </div>
        <div class="border-t border-border-subtle pt-gutter-md">
          <h3 class="font-headline text-headline-sm text-on-surface">Olive &amp; Oatmeal Linen</h3>
          <p class="text-body-sm text-on-surface-muted mt-gutter-xs">Heavyweight woven natural upholstery with removable covers.</p>
        </div>
        <div class="border-t border-border-subtle pt-gutter-md">
          <h3 class="font-headline text-headline-sm text-on-surface">Honed Travertine</h3>
          <p class="text-body-sm text-on-surface-muted mt-gutter-xs">Unfilled natural stone plinths for side tables.</p>
        </div>
        <div class="border-t border-border-subtle pt-gutter-md">
          <h3 class="font-headline text-headline-sm text-on-surface">Zero-VOC Matte Oil</h3>
          <p class="text-body-sm text-on-surface-muted mt-gutter-xs">Hand-rubbed plant oil preserving tactile timber pores.</p>
        </div>
      </div>
    </section>

    <!-- Additional Project Photography -->
    <section class="bg-surface p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg">
        <div class="md:col-span-7 aspect-[4/3] bg-muted-charcoal overflow-hidden border border-border-subtle">
          <img src="/images/asset_10_9b4d1eee41.jpg" alt="Custom teak lounge chair in living hall" class="w-full h-full object-cover">
        </div>
        <div class="md:col-span-5 aspect-[4/3] md:aspect-auto bg-muted-charcoal overflow-hidden border border-border-subtle">
          <img src="/images/asset_11_5345f7ef68.jpg" alt="Close-up of mortise and tenon teak joinery" class="w-full h-full object-cover">
        </div>
      </div>
    </section>

    <!-- Final Result -->
    <section class="bg-deep-olive-brown text-on-dark p-gutter-lg lg:p-page-margin border-b border-border-dark">
      <div class="max-w-3xl flex flex-col gap-gutter-md">
        <span class="text-label-mono uppercase text-on-dark-muted">05 — FINAL RESULT</span>
        <h2 class="font-headline text-headline-lg text-on-dark">Delivered and Installed in 10 Weeks.</h2>
        <p class="text-body-md text-on-dark-muted">
          All 18 custom pieces were fabricated in our Jepara workshop, pre-assembled for quality inspection, and installed on site in Jakarta—bringing grounded warmth to the raw architectural shell.
        </p>
      </div>
    </section>

    <!-- Related Projects -->
    <section class="bg-surface-warm p-gutter-lg lg:p-page-margin">
      <div class="flex items-center justify-between mb-gutter-lg">
        <span class="text-label-mono uppercase text-on-surface-muted">RELATED PROJECTS</span>
        <a href="{{ route('work') }}" class="text-label-lg text-on-surface hover:text-on-surface-muted">All Works →</a>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" class="group block bg-surface border border-border-subtle hover:border-deep-olive-brown">
          <div class="aspect-[16/10] bg-muted-charcoal overflow-hidden">
            <img src="/images/asset_12_d3b7d423a6.jpg" alt="The Heritage Dining Space" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-image-hover">
          </div>
          <div class="p-gutter-lg flex items-center justify-between">
            <div>
              <span class="text-label-mono uppercase text-on-surface-muted block">CUSTOM FURNITURE · 2025</span>
              <h3 class="font-headline text-headline-sm text-on-surface">The Heritage Dining Space</h3>
            </div>
            <span class="material-symbols-outlined text-on-surface" aria-hidden="true">arrow_right_alt</span>
          </div>
        </a>
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" class="group block bg-surface border border-border-subtle hover:border-deep-olive-brown">
          <div class="aspect-[16/10] bg-muted-charcoal overflow-hidden">
            <img src="/images/asset_01_836cd93178.jpg" alt="Contemporary Hospitality Project" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-image-hover">
          </div>
          <div class="p-gutter-lg flex items-center justify-between">
            <div>
              <span class="text-label-mono uppercase text-on-surface-muted block">HOSPITALITY · 2024</span>
              <h3 class="font-headline text-headline-sm text-on-surface">Contemporary Hospitality Project</h3>
            </div>
            <span class="material-symbols-outlined text-on-surface" aria-hidden="true">arrow_right_alt</span>
          </div>
        </a>
      </div>
    </section>

    <!-- Global Footer -->
@endsection
