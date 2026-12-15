@extends('layouts.user')

@section('title', 'About Us — Z_Furnitur')

@section('content')
<!-- Section 1: Page Hero -->
    <section class="bg-surface-sage border-b border-border-subtle">
      <div class="p-gutter-lg lg:p-page-margin pt-20 lg:pt-24 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-label-mono uppercase text-on-surface-muted">
            <a href="{{ route('home') }}" class="hover:text-on-surface">Home</a>
            <span>/</span>
            <span class="text-on-surface">About Us</span>
          </nav>
          <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted pt-gutter-sm">OUR STORY</span>
          <h1 data-design-text-token="display-xl" class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">
            Rooted in Craftsmanship. Designed for Living.
          </h1>
        </div>
        <div class="lg:col-span-4 lg:border-l border-border-subtle lg:pl-gutter-lg">
          <p data-design-text-token="body-md" class="text-body-md text-on-surface-muted">
            Founded in Jepara, Central Java, Z_Furnitur bridges generational woodworking mastery with contemporary architectural restraint.
          </p>
        </div>
      </div>
      <div class="aspect-[21/9] w-full bg-muted-charcoal border-t border-border-subtle overflow-hidden">
        <img src="/images/asset_10_9b4d1eee41.jpg" alt="Architectural dining room with handcrafted solid teak furniture" class="w-full h-full object-cover">
      </div>
    </section>

    <!-- Section 2: Company Story -->
    <section class="bg-surface p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
          <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">ORIGIN · JEPARA, INDONESIA</span>
          <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">
            Where Timber Heritage Meets Modern Architecture.
          </h2>
          <p data-design-text-token="body-md" class="text-body-md text-on-surface-muted text-pretty">
            Jepara has been Indonesia&#39;s center of fine woodworking for centuries. Z_Furnitur was established to carry that lineage forward—stripping away ornament in favor of honest joinery, sculptural weight, and natural oil finishes.
          </p>
          <p data-design-text-token="body-md" class="text-body-md text-on-surface-muted text-pretty">
            Every chair, dining table, and credenza begins with kiln-dried Indonesian teak and mindi wood, shaped by master cabinetmakers working alongside industrial designers and architects.
          </p>
        </div>
        <div class="lg:col-span-7 bg-surface-warm border border-border-subtle overflow-hidden">
          <img src="/images/asset_11_5345f7ef68.jpg" alt="Z_Furnitur sunlit woodworking workshop in Jepara with seasoned teak timber" class="w-full aspect-[16/10] object-cover">
        </div>
      </div>
    </section>

    <!-- Section 3: Vision & Mission -->
    <section class="grid grid-cols-1 lg:grid-cols-12 border-b border-border-subtle">
      <div class="lg:col-span-5 bg-deep-olive-brown text-on-dark p-gutter-lg lg:p-page-margin flex flex-col justify-between gap-gutter-lg">
        <div class="flex flex-col gap-gutter-md">
          <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-dark-muted">OUR VISION</span>
          <blockquote data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-dark text-balance">
            “To create meaningful furniture that brings timeless design and lasting value to everyday spaces.”
          </blockquote>
        </div>
        <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-dark-muted">JEPARA STUDIO · EST. 2021</span>
      </div>

      <div class="lg:col-span-7 bg-surface-lime p-gutter-lg lg:p-page-margin flex flex-col gap-gutter-lg">
        <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">OUR MISSION</span>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg">
          <div class="border-t border-border-subtle pt-gutter-md flex flex-col gap-gutter-xs">
            <span class="text-label-mono text-on-surface-muted">01</span>
            <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Preserve Craftsmanship</h3>
            <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Honor traditional Jepara joinery techniques within contemporary production standards.</p>
          </div>
          <div class="border-t border-border-subtle pt-gutter-md flex flex-col gap-gutter-xs">
            <span class="text-label-mono text-on-surface-muted">02</span>
            <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Thoughtful Design</h3>
            <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Balance ergonomic comfort with architectural clarity in every proportion.</p>
          </div>
          <div class="border-t border-border-subtle pt-gutter-md flex flex-col gap-gutter-xs">
            <span class="text-label-mono text-on-surface-muted">03</span>
            <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Responsible Materials</h3>
            <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Source SVLK-verified plantation timber, natural linens, and low-impact finishes.</p>
          </div>
          <div class="border-t border-border-subtle pt-gutter-md flex flex-col gap-gutter-xs">
            <span class="text-label-mono text-on-surface-muted">04</span>
            <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Lasting Partnerships</h3>
            <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Collaborate transparently with architects, interior designers, and hospitality leaders.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 4: Craftsmanship Process (Horizontal Timeline on Desktop) -->
    <section class="bg-surface-warm p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="mb-gutter-xl">
        <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">MANUFACTURING JOURNEY</span>
        <h2 data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface">Craftsmanship Process.</h2>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-5 gap-gutter-lg border-t border-border-subtle pt-gutter-lg">
        <div class="flex flex-col gap-gutter-xs lg:pr-gutter-md lg:border-r border-border-subtle">
          <span class="text-label-mono text-on-surface-muted">01</span>
          <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Concept &amp; Design</h3>
          <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Technical CAD drawings, ergonomic study, and scale prototyping.</p>
        </div>
        <div class="flex flex-col gap-gutter-xs lg:pr-gutter-md lg:border-r border-border-subtle">
          <span class="text-label-mono text-on-surface-muted">02</span>
          <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Material Selection</h3>
          <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Kiln-dried timber grading at 10–12% moisture and grain matching.</p>
        </div>
        <div class="flex flex-col gap-gutter-xs lg:pr-gutter-md lg:border-r border-border-subtle">
          <span class="text-label-mono text-on-surface-muted">03</span>
          <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Craftsmanship</h3>
          <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Precision milling, hand-fitted joinery, and multi-stage sanding.</p>
        </div>
        <div class="flex flex-col gap-gutter-xs lg:pr-gutter-md lg:border-r border-border-subtle">
          <span class="text-label-mono text-on-surface-muted">04</span>
          <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Quality Control</h3>
          <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Structural load testing, upholstery tension check, and finish audit.</p>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <span class="text-label-mono text-on-surface-muted">05</span>
          <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-on-surface">Final Delivery</h3>
          <p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">Custom crating and white-glove logistics worldwide.</p>
        </div>
      </div>
    </section>

    <!-- Section 5: Company Statistics (Oversized Numerical Typography) -->
    <section class="bg-surface p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="flex items-center justify-between mb-gutter-lg">
        <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-surface-muted">STUDIO IN NUMBERS · ILLUSTRATIVE DATA</span>
      </div>
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
        <div class="border-t border-deep-olive-brown pt-gutter-md">
          <span class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface tabular-nums block">5+</span>
          <span data-design-text-token="body-md" class="text-body-md text-on-surface-muted">Years of Experience</span>
        </div>
        <div class="border-t border-deep-olive-brown pt-gutter-md">
          <span class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface tabular-nums block">100+</span>
          <span data-design-text-token="body-md" class="text-body-md text-on-surface-muted">Projects Completed</span>
        </div>
        <div class="border-t border-deep-olive-brown pt-gutter-md">
          <span class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface tabular-nums block">24</span>
          <span data-design-text-token="body-md" class="text-body-md text-on-surface-muted">Product Collections</span>
        </div>
        <div class="border-t border-deep-olive-brown pt-gutter-md">
          <span class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface tabular-nums block">40+</span>
          <span data-design-text-token="body-md" class="text-body-md text-on-surface-muted">Business Partners</span>
        </div>
      </div>
    </section>

    <!-- Section 6: CTA Banner -->
    <section class="bg-muted-charcoal text-on-dark p-gutter-lg lg:p-page-margin flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-xl">
      <div class="max-w-2xl flex flex-col gap-gutter-sm">
        <span data-design-text-token="label-mono" class="text-label-mono uppercase text-on-dark-muted">COLLABORATION</span>
        <h2 data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-on-dark text-balance">
          Every Great Space Starts with a Thoughtful Design.
        </h2>
      </div>
      <a href="{{ route('contact') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md rounded-none font-label text-label-lg hover:bg-surface hover:text-on-surface transition-colors shrink-0">
        <span data-design-text-token="label-lg">Work With Us</span>
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
      </a>
    </section>

    <!-- Global Footer -->
@endsection
