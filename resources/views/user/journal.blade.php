@extends('layouts.user')

@section('title', 'Journal — Z_Furnitur')

@section('content')
<!-- Editorial Hero -->
    <section class="bg-surface-warm p-gutter-lg lg:p-page-margin pt-20 lg:pt-24 border-b border-border-subtle">
      <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-label-mono uppercase text-on-surface-muted mb-gutter-md">
        <a href="{{ route('home') }}" class="hover:text-on-surface">Home</a>
        <span>/</span>
        <span class="text-on-surface">Journal</span>
      </nav>
      <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">EDITORIAL</span>
      <h1 class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">
        Thoughts on Design &amp; Living.
      </h1>
    </section>

    <!-- Featured Article -->
    <section class="bg-surface border-b border-border-subtle">
      <a href="{{ route('journal.detail', 'craftsmanship-of-teak') }}" class="grid grid-cols-1 lg:grid-cols-12 group">
        <div class="lg:col-span-7 aspect-[16/10] bg-muted-charcoal overflow-hidden border-b lg:border-b-0 lg:border-r border-border-subtle">
          <img src="/images/asset_02_f3ea86830b.jpg" alt="Precision mortise and tenon teak joinery" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-image-hover">
        </div>
        <div class="lg:col-span-5 p-gutter-lg lg:p-page-margin flex flex-col justify-between gap-gutter-lg bg-surface-sage">
          <div class="flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between text-label-mono uppercase text-on-surface-muted">
              <span>FEATURED · MATERIALS</span>
              <span>6 MIN READ</span>
            </div>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">
              Selecting Kiln-Dried Teak for Tropical Architecture
            </h2>
            <p class="text-body-md text-on-surface-muted text-pretty">
              Why moisture calibration, heartwood density, and grain orientation determine whether solid timber endures decades of humidity shifts.
            </p>
          </div>
          <div class="border-t border-border-subtle pt-gutter-md flex items-center justify-between">
            <span class="text-label-mono uppercase text-on-surface-muted">NOV 18, 2026</span>
            <span class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface">
              <span>Read Article</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
            </span>
          </div>
        </div>
      </a>
    </section>

    <!-- Category Bar -->
    <section class="bg-surface px-gutter-lg lg:px-page-margin py-gutter-md border-b border-border-subtle flex flex-wrap gap-gutter-sm" role="tablist" aria-label="Journal categories">
      <button type="button" data-jfilter="all" class="jfilter-btn bg-deep-olive-brown text-on-dark px-gutter-md py-gutter-xs text-label-mono uppercase border border-deep-olive-brown">All</button>
      <button type="button" data-jfilter="design" class="jfilter-btn border border-border-subtle px-gutter-md py-gutter-xs text-label-mono uppercase text-on-surface hover:border-deep-olive-brown">Furniture Design</button>
      <button type="button" data-jfilter="craftsmanship" class="jfilter-btn border border-border-subtle px-gutter-md py-gutter-xs text-label-mono uppercase text-on-surface hover:border-deep-olive-brown">Craftsmanship</button>
      <button type="button" data-jfilter="materials" class="jfilter-btn border border-border-subtle px-gutter-md py-gutter-xs text-label-mono uppercase text-on-surface hover:border-deep-olive-brown">Materials</button>
      <button type="button" data-jfilter="interior" class="jfilter-btn border border-border-subtle px-gutter-md py-gutter-xs text-label-mono uppercase text-on-surface hover:border-deep-olive-brown">Interior Inspiration</button>
      <button type="button" data-jfilter="sustainability" class="jfilter-btn border border-border-subtle px-gutter-md py-gutter-xs text-label-mono uppercase text-on-surface hover:border-deep-olive-brown">Sustainability</button>
    </section>

    <!-- Article Grid -->
    <section class="bg-surface p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl">
        <article data-jcat="interior" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="j-card bg-surface-warm border border-border-subtle flex flex-col justify-between">
          <div>
            <div class="aspect-[16/10] bg-muted-charcoal overflow-hidden">
              <img src="/images/asset_03_800c9c81f9.jpg" alt="Natural linen, travertine, and oiled teak samples" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between text-label-mono uppercase text-on-surface-muted">
                <span>INTERIOR INSPIRATION</span>
                <span>OCT 29, 2026</span>
              </div>
              <h3 class="font-headline text-headline-md text-on-surface">Balancing Raw Concrete with Natural Linen</h3>
              <p class="text-body-md text-on-surface-muted">How tactile textiles and warm timber soften brutalist residential interiors without losing architectural clarity.</p>
            </div>
          </div>
          <footer class="px-gutter-lg py-gutter-md border-t border-border-subtle">
            <a href="{{ route('journal.detail', 'balancing-raw-concrete-with-natural-linen') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface hover:text-on-surface-muted">
              <span>Read Article</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
            </a>
          </footer>
        </article>

        <article data-jcat="craftsmanship" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="j-card bg-surface-warm border border-border-subtle flex flex-col justify-between">
          <div>
            <div class="aspect-[16/10] bg-muted-charcoal overflow-hidden">
              <img src="/images/asset_04_3500aeab89.jpg" alt="Artisan hand-planing teak chair frame" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between text-label-mono uppercase text-on-surface-muted">
                <span>CRAFTSMANSHIP</span>
                <span>OCT 12, 2026</span>
              </div>
              <h3 class="font-headline text-headline-md text-on-surface">Inside Jepara's Mortise-and-Tenon Tradition</h3>
              <p class="text-body-md text-on-surface-muted">A closer look at why mechanical wood joinery outperforms metal fasteners in heirloom dining tables.</p>
            </div>
          </div>
          <footer class="px-gutter-lg py-gutter-md border-t border-border-subtle">
            <a href="{{ route('journal.detail', 'inside-jeparas-mortise-and-tenon-tradition') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface hover:text-on-surface-muted">
              <span>Read Article</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
            </a>
          </footer>
        </article>

        <article data-jcat="design" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="j-card bg-surface-warm border border-border-subtle flex flex-col justify-between">
          <div>
            <div class="aspect-[16/10] bg-muted-charcoal overflow-hidden">
              <img src="/images/asset_05_f9cee16088.jpg" alt="Studio prototypes and architectural sketches" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between text-label-mono uppercase text-on-surface-muted">
                <span>FURNITURE DESIGN</span>
                <span>SEP 24, 2026</span>
              </div>
              <h3 class="font-headline text-headline-md text-on-surface">Proportioning Lounge Seating for Calm Spaces</h3>
              <p class="text-body-md text-on-surface-muted">Seat depth, backrest rake, and armrest thickness: the quiet geometry behind effortless posture.</p>
            </div>
          </div>
          <footer class="px-gutter-lg py-gutter-md border-t border-border-subtle">
            <a href="{{ route('journal.detail', 'proportioning-lounge-seating-for-calm-spaces') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface hover:text-on-surface-muted">
              <span>Read Article</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
            </a>
          </footer>
        </article>

        <article data-jcat="sustainability" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="j-card bg-surface-warm border border-border-subtle flex flex-col justify-between">
          <div>
            <div class="aspect-[16/10] bg-muted-charcoal overflow-hidden">
              <img src="/images/asset_06_e84a46c811.jpg" alt="Seasoned timber stacks in Jepara workshop" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between text-label-mono uppercase text-on-surface-muted">
                <span>SUSTAINABILITY</span>
                <span>SEP 05, 2026</span>
              </div>
              <h3 class="font-headline text-headline-md text-on-surface">Zero-Offcut Milling in Our Jepara Workshop</h3>
              <p class="text-body-md text-on-surface-muted">How small timber remnants become architectural drawer pulls, joinery wedges, and sample blocks.</p>
            </div>
          </div>
          <footer class="px-gutter-lg py-gutter-md border-t border-border-subtle">
            <a href="{{ route('journal.detail', 'zero-offcut-milling-in-our-jepara-workshop') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface hover:text-on-surface-muted">
              <span>Read Article</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
            </a>
          </footer>
        </article>
      </div>

      <!-- Pagination -->
      <div class="mt-gutter-xl pt-gutter-lg border-t border-border-subtle flex items-center justify-between">
        <span class="text-label-mono uppercase text-on-surface-muted">PAGE 01 OF 03</span>
        <div class="flex items-center gap-gutter-xs">
          <span class="w-9 h-9 bg-deep-olive-brown text-on-dark flex items-center justify-center text-label-mono">01</span>
          <a href="#p2" class="w-9 h-9 border border-border-subtle flex items-center justify-center text-label-mono text-on-surface hover:border-deep-olive-brown">02</a>
          <a href="#p3" class="w-9 h-9 border border-border-subtle flex items-center justify-center text-label-mono text-on-surface hover:border-deep-olive-brown">03</a>
        </div>
      </div>
    </section>
@endsection
