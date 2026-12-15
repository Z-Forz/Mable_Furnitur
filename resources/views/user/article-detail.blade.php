@extends('layouts.user')

@section('title', 'Article Detail — Z_Furnitur')

@section('content')
<!-- Article Header -->
    <article>
      <header class="bg-surface-warm p-gutter-lg lg:p-page-margin pt-20 lg:pt-24 border-b border-border-subtle">
        <div class="max-w-4xl flex flex-col gap-gutter-md">
          <div class="flex items-center justify-between flex-wrap gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-label-mono uppercase text-on-surface-muted">
              <a href="{{ route('home') }}" class="hover:text-on-surface">Home</a>
              <span>/</span>
              <a href="{{ route('journal') }}" class="hover:text-on-surface">Journal</a>
              <span>/</span>
              <span class="text-on-surface">Materials</span>
            </nav>
            <a href="{{ route('journal') }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-on-surface hover:text-on-surface-muted">
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">west</span>
              <span>Back to Journal</span>
            </a>
          </div>
          <div class="flex items-center gap-gutter-md text-label-mono uppercase text-on-surface-muted pt-gutter-sm">
            <span>MATERIALS</span>
            <span>·</span>
            <span>NOV 18, 2026</span>
            <span>·</span>
            <span>6 MIN READ</span>
          </div>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">
            Selecting Kiln-Dried Teak for Tropical Architecture
          </h1>
          <div class="pt-gutter-sm border-t border-border-subtle flex items-center gap-gutter-md">
            <span class="font-label text-label-lg text-on-surface">By Bima Santoso</span>
            <span class="text-body-sm text-on-surface-muted">Head of Wood Engineering, Jepara Studio</span>
          </div>
        </div>
      </header>

      <!-- Featured Image -->
      <div class="aspect-[21/9] w-full bg-muted-charcoal border-b border-border-subtle overflow-hidden">
        <img src="/images/asset_04_3500aeab89.jpg" alt="Close-up of kiln-dried teak joinery" class="w-full h-full object-cover">
      </div>

      <!-- Article Body -->
      <div class="bg-surface p-gutter-lg lg:p-page-margin border-b border-border-subtle">
        <div class="max-w-prose mx-auto flex flex-col gap-gutter-lg">
          <p class="text-body-lg text-on-surface text-pretty">
            Timber is a hygroscopic material—it breathes with its environment. In coastal resorts and air-conditioned urban residences alike, the difference between furniture that stays dead-flat for decades and a tabletop that warps within a year is decided long before the first chisel touches the wood.
          </p>

          <h2 class="font-headline text-headline-md text-on-surface pt-gutter-sm">1. Moisture Calibration at 10–12%</h2>
          <p class="text-body-md text-on-surface-muted text-pretty">
            In our Jepara kiln chambers, freshly milled Perhutani plantation teak undergoes controlled steam and heat cycles until internal moisture reaches 10–12%. Rushing this stage traps residual tension inside thick dining table slabs.
          </p>

          <figure class="border border-border-subtle bg-surface-warm">
            <img src="/images/asset_05_f9cee16088.jpg" alt="Material study with oiled teak, travertine, and linen" class="w-full aspect-[16/10] object-cover">
            <figcaption class="px-gutter-md py-gutter-sm text-body-sm text-on-surface-muted border-t border-border-subtle">
              Material study pairing oiled teak blocks with natural travertine and Belgian linen.
            </figcaption>
          </figure>

          <h2 class="font-headline text-headline-md text-on-surface pt-gutter-sm">2. Heartwood Density &amp; Grain Matching</h2>
          <p class="text-body-md text-on-surface-muted text-pretty">
            We select dense heartwood rich in natural silica and tectoquinone oils, alternating growth-ring orientations across laminated panels so seasonal expansion cancels itself out cleanly.
          </p>

          <!-- Social Sharing -->
          <div class="mt-gutter-lg pt-gutter-lg border-t border-border-subtle flex items-center justify-between flex-wrap gap-gutter-md">
            <span class="text-label-mono uppercase text-on-surface-muted">SHARE ARTICLE</span>
            <div class="flex items-center gap-gutter-md">
              <a href="#share-in" class="border border-border-subtle px-gutter-md py-gutter-xs text-label-mono uppercase text-on-surface hover:border-deep-olive-brown">LinkedIn</a>
              <a href="#share-x" class="border border-border-subtle px-gutter-md py-gutter-xs text-label-mono uppercase text-on-surface hover:border-deep-olive-brown">X / Twitter</a>
              <a href="#share-copy" class="border border-border-subtle px-gutter-md py-gutter-xs text-label-mono uppercase text-on-surface hover:border-deep-olive-brown">Copy Link</a>
            </div>
          </div>
        </div>
      </div>
    </article>

    <!-- Related Articles -->
    <section class="bg-surface-warm p-gutter-lg lg:p-page-margin">
      <div class="flex items-center justify-between mb-gutter-lg">
        <span class="text-label-mono uppercase text-on-surface-muted">RELATED ARTICLES</span>
        <a href="{{ route('journal') }}" class="text-label-lg text-on-surface hover:text-on-surface-muted">All Journal →</a>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
        <a href="{{ route('journal.detail', 'inside-jeparas-mortise-and-tenon-tradition') }}" class="bg-surface border border-border-subtle p-gutter-lg flex flex-col gap-gutter-xs hover:border-deep-olive-brown">
          <span class="text-label-mono uppercase text-on-surface-muted">CRAFTSMANSHIP · OCT 12, 2026</span>
          <h3 class="font-headline text-headline-sm text-on-surface">Inside Jepara&#39;s Mortise-and-Tenon Tradition</h3>
        </a>
        <a href="{{ route('journal.detail', 'balancing-raw-concrete-with-natural-linen') }}" class="bg-surface border border-border-subtle p-gutter-lg flex flex-col gap-gutter-xs hover:border-deep-olive-brown">
          <span class="text-label-mono uppercase text-on-surface-muted">INTERIOR INSPIRATION · OCT 29, 2026</span>
          <h3 class="font-headline text-headline-sm text-on-surface">Balancing Raw Concrete with Natural Linen</h3>
        </a>
      </div>
    </section>

    <!-- Global Footer -->
@endsection
