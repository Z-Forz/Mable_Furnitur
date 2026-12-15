@extends('layouts.user')

@section('title', 'Our Work — Z_Furnitur')

@section('content')
<!-- Section 1: Hero -->
    <section class="bg-surface-sage p-gutter-lg lg:p-page-margin pt-20 lg:pt-24 border-b border-border-subtle">
      <div class="max-w-4xl flex flex-col gap-gutter-md">
        <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-label-mono uppercase text-on-surface-muted">
          <a href="{{ route('home') }}" class="hover:text-on-surface">Home</a>
          <span>/</span>
          <span class="text-on-surface">Our Work</span>
        </nav>
        <span class="text-label-mono uppercase text-on-surface-muted pt-gutter-sm">PORTFOLIO</span>
        <h1 class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">
          Objects Made to Belong.
        </h1>
        <p class="text-body-lg text-on-surface-muted max-w-prose">
          Explore our selected furniture commissions, architectural interiors, and custom hospitality collaborations.
        </p>
      </div>
    </section>

    <!-- Section 2: Interactive Category Filter -->
    <section class="bg-surface px-gutter-lg lg:px-page-margin py-gutter-lg border-b border-border-subtle">
      <div class="flex flex-wrap items-center gap-gutter-sm" role="tablist" aria-label="Project categories">
        <button type="button" data-filter="all" class="filter-btn bg-deep-olive-brown text-on-dark px-gutter-md py-gutter-sm font-label text-label-lg rounded-none border border-deep-olive-brown">All Projects</button>
        <button type="button" data-filter="residential" class="filter-btn bg-transparent text-on-surface px-gutter-md py-gutter-sm font-label text-label-lg rounded-none border border-border-subtle hover:border-deep-olive-brown">Residential</button>
        <button type="button" data-filter="hospitality" class="filter-btn bg-transparent text-on-surface px-gutter-md py-gutter-sm font-label text-label-lg rounded-none border border-border-subtle hover:border-deep-olive-brown">Hospitality</button>
        <button type="button" data-filter="commercial" class="filter-btn bg-transparent text-on-surface px-gutter-md py-gutter-sm font-label text-label-lg rounded-none border border-border-subtle hover:border-deep-olive-brown">Commercial</button>
        <button type="button" data-filter="custom" class="filter-btn bg-transparent text-on-surface px-gutter-md py-gutter-sm font-label text-label-lg rounded-none border border-border-subtle hover:border-deep-olive-brown">Custom Furniture</button>
      </div>
    </section>

    <!-- Section 3: Asymmetric Editorial Gallery -->
    <section class="bg-surface p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div id="project-grid" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">

        <!-- Featured Project (12 cols) -->
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" data-category="residential" class="project-item lg:col-span-12 grid grid-cols-1 lg:grid-cols-12 group bg-surface-warm border border-border-subtle hover:border-deep-olive-brown transition-colors">
          <div class="lg:col-span-8 aspect-[16/9] bg-muted-charcoal overflow-hidden">
            <img src="/images/asset_04_3500aeab89.jpg" alt="The Organic Residence living space" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]">
          </div>
          <div class="lg:col-span-4 p-gutter-xl flex flex-col justify-between gap-gutter-md">
            <div>
              <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-sm">FEATURED · RESIDENTIAL · 2025</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface mb-gutter-md">The Organic Residence</h2>
              <p class="text-body-md text-on-surface-muted">A complete teak and natural linen furniture suite for a minimalist concrete residence in South Jakarta.</p>
            </div>
            <div class="border-t border-border-subtle pt-gutter-md flex items-center justify-between">
              <span class="text-label-mono uppercase text-on-surface-muted">Jakarta, Indonesia</span>
              <span class="material-symbols-outlined text-on-surface group-hover:translate-x-1 transition-transform" aria-hidden="true">arrow_right_alt</span>
            </div>
          </div>
        </a>

        <!-- Project 2 (5 cols portrait) -->
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" data-category="custom" class="project-item lg:col-span-5 group block bg-surface-warm border border-border-subtle hover:border-deep-olive-brown transition-colors">
          <div class="aspect-[4/5] bg-muted-charcoal overflow-hidden">
            <img src="/images/asset_05_f9cee16088.jpg" alt="The Heritage Dining Space" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]">
          </div>
          <div class="p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div>
              <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">CUSTOM FURNITURE · 2025 · UBUD, BALI</span>
              <h3 class="font-headline text-headline-md text-on-surface">The Heritage Dining Space</h3>
            </div>
            <span class="material-symbols-outlined text-on-surface group-hover:translate-x-1 transition-transform" aria-hidden="true">arrow_right_alt</span>
          </div>
        </a>

        <!-- Project 3 (7 cols landscape) -->
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" data-category="hospitality" class="project-item lg:col-span-7 group block bg-surface-warm border border-border-subtle hover:border-deep-olive-brown transition-colors">
          <div class="aspect-[16/10] bg-muted-charcoal overflow-hidden">
            <img src="/images/asset_06_e84a46c811.jpg" alt="Contemporary Hospitality Project" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]">
          </div>
          <div class="p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div>
              <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">HOSPITALITY · 2024 · LOMBOK</span>
              <h3 class="font-headline text-headline-md text-on-surface">Contemporary Hospitality Project</h3>
            </div>
            <span class="material-symbols-outlined text-on-surface group-hover:translate-x-1 transition-transform" aria-hidden="true">arrow_right_alt</span>
          </div>
        </a>

        <!-- Project 4 (6 cols) -->
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" data-category="commercial" class="project-item lg:col-span-6 group block bg-surface-warm border border-border-subtle hover:border-deep-olive-brown transition-colors">
          <div class="aspect-[4/3] bg-muted-charcoal overflow-hidden">
            <img src="/images/asset_07_716f083456.jpg" alt="Kopi Tanah Flagship Lounge" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]">
          </div>
          <div class="p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div>
              <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">COMMERCIAL · 2024 · BANDUNG</span>
              <h3 class="font-headline text-headline-md text-on-surface">Kopi Tanah Flagship Lounge</h3>
            </div>
            <span class="material-symbols-outlined text-on-surface group-hover:translate-x-1 transition-transform" aria-hidden="true">arrow_right_alt</span>
          </div>
        </a>

        <!-- Project 5 (6 cols) -->
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" data-category="custom" class="project-item lg:col-span-6 group block bg-surface-warm border border-border-subtle hover:border-deep-olive-brown transition-colors">
          <div class="aspect-[4/3] bg-muted-charcoal overflow-hidden">
            <img src="/images/asset_08_e6c92ada49.jpg" alt="Sava Lounge Edition" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]">
          </div>
          <div class="p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div>
              <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">CUSTOM FURNITURE · 2025 · JEPARA</span>
              <h3 class="font-headline text-headline-md text-on-surface">Sava Lounge Edition</h3>
            </div>
            <span class="material-symbols-outlined text-on-surface group-hover:translate-x-1 transition-transform" aria-hidden="true">arrow_right_alt</span>
          </div>
        </a>

      </div>
    </section>

    <!-- CTA Banner -->
    <section class="bg-deep-olive-brown text-on-dark p-gutter-lg lg:p-page-margin flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-xl">
      <div>
        <span class="text-label-mono uppercase text-on-dark-muted block mb-gutter-xs">COMMISSION</span>
        <h2 class="font-display text-display-lg-mobile lg:text-display-lg text-on-dark">Let’s Build Your Next Project.</h2>
      </div>
      <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md rounded-none font-label text-label-lg hover:bg-surface hover:text-on-surface transition-colors shrink-0">
        <span>Request Consultation</span>
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
      </a>
    </section>

    <!-- Global Footer -->
@endsection
