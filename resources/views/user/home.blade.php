@extends('layouts.user')

@section('title', 'Z_Furnitur — Bespoke Furniture & Architectural Craftsmanship')

@section('content')
<!-- Section 1: Hero -->
    <section class="grid grid-cols-1 lg:grid-cols-12 bg-surface-sage border-b border-border-subtle">
      <div class="lg:col-span-6 p-gutter-lg lg:p-page-margin pt-20 lg:pt-24 flex flex-col justify-between gap-section-md">
        <div class="pt-gutter-sm lg:pt-gutter-md flex flex-col gap-gutter-lg">
          <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">Z_Furnitur — FURNITURE STUDIO</span>
          <h1 data-design-text-token="display-xl" class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">
            Furniture for a Better Tomorrow.
          </h1>
          <p data-design-text-token="body-lg" class="font-body text-body-lg text-on-surface-muted max-w-prose text-pretty">
            We design and craft timeless furniture that blends function, aesthetics, and sustainability—rooted in the timber heritage of Jepara.
          </p>
          <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
            <!-- COMPONENT: button-primary -->
            <a href="{{ route('work') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md rounded-none font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-deep-olive-brown hover:text-on-dark">
              <span data-design-text-token="label-lg">Explore Our Collection</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
            </a>
            <!-- COMPONENT: button-secondary -->
            <a href="{{ route('about') }}" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center gap-gutter-sm border border-deep-olive-brown text-on-surface bg-transparent px-gutter-lg py-gutter-md rounded-none font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-deep-olive-brown hover:text-on-dark">
              <span data-design-text-token="label-lg">Discover Our Story</span>
            </a>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm text-on-surface-muted pt-gutter-lg">
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">south</span>
          <span data-design-text-token="label-mono" class="text-label-mono uppercase">Scroll Down</span>
        </div>
      </div>

      <div class="lg:col-span-6 relative min-h-[420px] lg:min-h-[680px] bg-muted-charcoal overflow-hidden border-t lg:border-t-0 lg:border-l border-border-subtle flex flex-col">
        <img src="/images/asset_01_836cd93178.jpg" alt="Sculptural solid teak lounge chair with olive linen cushions in a sunlit concrete room" class="w-full flex-1 min-h-[360px] object-cover">
      </div>
    </section>

    <!-- Section 2: Brand Introduction -->
    <section class="grid grid-cols-1 lg:grid-cols-12 bg-surface border-b border-border-subtle">
      <div class="lg:col-span-5 bg-surface-warm border-b lg:border-b-0 lg:border-r border-border-subtle overflow-hidden">
        <img src="/images/asset_02_f3ea86830b.jpg" alt="Monumental solid wood dining table in an architectural concrete space" class="w-full h-full min-h-[360px] object-cover">
      </div>
      <div class="lg:col-span-7 p-gutter-lg lg:p-page-margin grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-start">
        <div class="md:col-span-8 flex flex-col gap-gutter-md">
          <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">ABOUT Z_Furnitur</span>
          <h2 data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">
            Crafted with Purpose.
          </h2>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-muted max-w-prose text-pretty">
            Z_Furnitur is a furniture design and manufacturing studio based in Jepara, Indonesia, dedicated to creating meaningful pieces for modern living. We believe furniture is more than an object—it is the quiet architecture of daily life.
          </p>
          <div class="pt-gutter-sm">
            <a href="{{ route('about') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md rounded-none font-label text-label-lg transition-colors duration-state-change hover:bg-deep-olive-brown hover:text-on-dark">
              <span data-design-text-token="label-lg">Our Story</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
            </a>
          </div>
        </div>

        <div class="md:col-span-4 md:border-l border-border-subtle md:pl-gutter-lg flex flex-col gap-gutter-lg">
          <div class="border-b border-border-subtle pb-gutter-md">
            <span class="font-display text-headline-lg text-on-surface tabular-nums block">5+</span>
            <span data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Years of Experience</span>
          </div>
          <div class="border-b border-border-subtle pb-gutter-md">
            <span class="font-display text-headline-lg text-on-surface tabular-nums block">100+</span>
            <span data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Projects Completed</span>
          </div>
          <div>
            <span class="font-display text-headline-sm text-on-surface block">Jepara Studio</span>
            <span data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Illustrative Studio Metrics</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 3: Featured Services -->
    <section class="bg-surface-warm p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl pb-gutter-lg border-b border-border-subtle">
        <div class="flex flex-col gap-gutter-sm">
          <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">WHAT WE DO</span>
          <h2 data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface">
            From Concept to Craft.
          </h2>
        </div>
        <a href="{{ route('services') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface border-b border-on-surface pb-gutter-xs hover:text-on-surface-muted">
          <span>Explore All Services</span>
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-surface border border-border-subtle rounded-none flex flex-col h-full">
          <div class="aspect-[4/3] overflow-hidden bg-muted-charcoal">
            <img src="/images/asset_03_800c9c81f9.jpg" alt="Furniture design studio workbench with teak joinery prototypes" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover hover:scale-[1.03]">
          </div>
          <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">01 — DESIGN</span>
              <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Custom Furniture Design</h3>
              <p data-design-text-token="body-md" class="text-body-md text-on-surface-muted">Bespoke silhouettes engineered around your architectural proportions and tactile brief.</p>
            </div>
            <a href="{{ route('services') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface hover:text-on-surface-muted">
              <span>Learn More</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">east</span>
            </a>
          </div>
        </article>

        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-surface border border-border-subtle rounded-none flex flex-col h-full">
          <div class="aspect-[4/3] overflow-hidden bg-muted-charcoal">
            <img src="/images/asset_04_3500aeab89.jpg" alt="Master artisan hand-planing solid teak chair frame in Jepara" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover hover:scale-[1.03]">
          </div>
          <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">02 — PRODUCTION</span>
              <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Furniture Manufacturing</h3>
              <p data-design-text-token="body-md" class="text-body-md text-on-surface-muted">Kiln-dried timber, precision joinery, and consistent finishing for residential and contract scale.</p>
            </div>
            <a href="{{ route('services') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface hover:text-on-surface-muted">
              <span>Learn More</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">east</span>
            </a>
          </div>
        </article>

        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="bg-surface border border-border-subtle rounded-none flex flex-col h-full">
          <div class="aspect-[4/3] overflow-hidden bg-muted-charcoal">
            <img src="/images/asset_05_f9cee16088.jpg" alt="Boutique hospitality lounge furnished with custom oak and linen pieces" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover hover:scale-[1.03]">
          </div>
          <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">03 — INTERIORS</span>
              <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Interior Furniture Solutions</h3>
              <p data-design-text-token="body-md" class="text-body-md text-on-surface-muted">Turnkey furniture curation and production for hotels, restaurants, and commercial spaces.</p>
            </div>
            <a href="{{ route('services') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface hover:text-on-surface-muted">
              <span>Learn More</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">east</span>
            </a>
          </div>
        </article>
      </div>
    </section>

    <!-- Section 4: Featured Projects (Asymmetric Grid) -->
    <section class="bg-surface p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl pb-gutter-lg border-b border-border-subtle">
        <div class="flex flex-col gap-gutter-sm">
          <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">SELECTED WORKS</span>
          <h2 data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface">
            Made to Shape Spaces.
          </h2>
        </div>
        <a href="{{ route('work') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface border-b border-on-surface pb-gutter-xs hover:text-on-surface-muted">
          <span>View All Projects</span>
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
        </a>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
        <!-- Large wide project -->
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="lg:col-span-7 group block bg-surface-warm border border-border-subtle rounded-none transition-colors duration-state-change hover:border-deep-olive-brown">
          <div class="aspect-[16/10] overflow-hidden bg-muted-charcoal">
            <img src="/images/asset_06_e84a46c811.jpg" alt="The Organic Residence living room with custom teak credenza" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]">
          </div>
          <div class="p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div>
              <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">RESIDENTIAL · 2025 · JAKARTA</span>
              <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-on-surface">The Organic Residence</h3>
            </div>
            <span class="material-symbols-outlined text-on-surface transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_right_alt</span>
          </div>
        </a>

        <!-- Tall portrait project -->
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="lg:col-span-5 group block bg-surface-warm border border-border-subtle rounded-none transition-colors duration-state-change hover:border-deep-olive-brown">
          <div class="aspect-[4/3] lg:aspect-[5/4] overflow-hidden bg-muted-charcoal">
            <img src="/images/asset_07_716f083456.jpg" alt="The Heritage Dining Space with solid teak chairs and plaster walls" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]">
          </div>
          <div class="p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div>
              <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">CUSTOM FURNITURE · 2025 · BALI</span>
              <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-on-surface">The Heritage Dining Space</h3>
            </div>
            <span class="material-symbols-outlined text-on-surface transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_right_alt</span>
          </div>
        </a>

        <!-- Third wide project -->
        <a href="{{ route('work.detail', 'surya-teak-pavilion') }}" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="lg:col-span-12 grid grid-cols-1 lg:grid-cols-12 group bg-surface-warm border border-border-subtle rounded-none transition-colors duration-state-change hover:border-deep-olive-brown">
          <div class="lg:col-span-7 aspect-[16/9] overflow-hidden bg-muted-charcoal">
            <img src="/images/asset_08_e6c92ada49.jpg" alt="Contemporary Hospitality Project resort lounge with teak daybeds" class="w-full h-full object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]">
          </div>
          <div class="lg:col-span-5 p-gutter-xl flex flex-col justify-between gap-gutter-md">
            <div>
              <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted block mb-gutter-sm">HOSPITALITY · 2024 · LOMBOK</span>
              <h3 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface mb-gutter-md">Contemporary Hospitality Project</h3>
              <p data-design-text-token="body-md" class="text-body-md text-on-surface-muted">Forty-two custom teak daybeds, dining sets, and lobby consoles crafted for a coastal architectural retreat.</p>
            </div>
            <span class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-on-surface">
              <span>Inspect Case Study</span>
              <span class="material-symbols-outlined text-body-md transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_right_alt</span>
            </span>
          </div>
        </a>
      </div>
    </section>

    <!-- Section 5: Brand Philosophy (Our Values) -->
    <section class="bg-surface-sage p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-4 flex flex-col gap-gutter-md">
          <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">OUR VALUES</span>
          <h2 data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">
            Design with Integrity.
          </h2>
          <p data-design-text-token="body-md" class="text-body-md text-on-surface-muted">
            We uphold quality, restraint, and responsible forestry in every piece that leaves our Jepara workshop.
          </p>
        </div>

        <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
          <div class="md:border-l border-border-subtle md:pl-gutter-lg flex flex-col gap-gutter-sm">
            <span class="material-symbols-outlined text-headline-lg text-on-surface" aria-hidden="true">deployed_code</span>
            <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Timeless Design</h3>
            <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Honest proportions and architectural forms designed to outlast seasonal trends.</p>
          </div>
          <div class="md:border-l border-border-subtle md:pl-gutter-lg flex flex-col gap-gutter-sm">
            <span class="material-symbols-outlined text-headline-lg text-on-surface" aria-hidden="true">eco</span>
            <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Sustainable Choice</h3>
            <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Traceable plantation teak, low-VOC natural oils, and zero-waste timber offcut milling.</p>
          </div>
          <div class="md:border-l border-border-subtle md:pl-gutter-lg flex flex-col gap-gutter-sm">
            <span class="material-symbols-outlined text-headline-lg text-on-surface" aria-hidden="true">diamond</span>
            <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Premium Quality</h3>
            <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Traditional mortise-and-tenon joinery paired with calibrated kiln-drying standards.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 6: Testimonial (Pale Lime highlight panel) -->
    <section class="bg-surface-lime p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="max-w-4xl flex flex-col gap-gutter-lg">
        <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">CLIENT PERSPECTIVE · SAMPLE ENDORSEMENT</span>
        <blockquote data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">
          “Z_Furnitur translated our architectural drawings into solid teak pieces with remarkable precision. Every joint, linen seam, and finish arrived ready for installation.”
        </blockquote>
        <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm pt-gutter-sm border-t border-border-subtle">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface font-semibold">Raden Pratama</span>
          <span class="hidden sm:inline text-on-surface-muted">—</span>
          <span data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Principal Architect, Studio Tanah (Illustrative Client Data)</span>
        </div>
      </div>
    </section>

    <!-- Section 7: Dramatic Split CTA Banner -->
    <section class="grid grid-cols-1 lg:grid-cols-12 bg-deep-olive-brown text-on-dark">
      <div class="lg:col-span-6 p-gutter-lg lg:p-page-margin flex flex-col justify-center gap-gutter-lg">
        <h2 data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-on-dark text-balance">
          Let’s Create a Better Space.
        </h2>
        <p data-design-text-token="body-md" class="text-body-md text-on-dark-muted max-w-prose">
          Get in touch with our Jepara studio for bespoke commissions, hospitality manufacturing, or trade collaborations.
        </p>
        <div>
          <a href="{{ route('contact') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md rounded-none font-label text-label-lg transition-colors duration-state-change hover:bg-surface hover:text-on-surface">
            <span data-design-text-token="label-lg">Contact Our Team</span>
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
          </a>
        </div>
      </div>
      <div class="lg:col-span-6 min-h-[300px] bg-muted-charcoal overflow-hidden">
        <img src="/images/asset_09_01b7c35e25.jpg" alt="Close-up of solid teak table corner in warm afternoon light" class="w-full h-full object-cover">
      </div>
    </section>
@endsection
