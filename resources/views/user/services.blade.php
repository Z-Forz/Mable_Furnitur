@extends('layouts.user')

@section('title', 'Services — Z_Furnitur')

@section('content')
<!-- Section 1: Hero -->
    <section class="bg-surface-warm p-gutter-lg lg:p-page-margin pt-20 lg:pt-24 border-b border-border-subtle">
      <div class="max-w-4xl flex flex-col gap-gutter-md">
        <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-label-mono uppercase text-on-surface-muted">
          <a href="{{ route('home') }}" class="hover:text-on-surface">Home</a>
          <span>/</span>
          <span class="text-on-surface">Services</span>
        </nav>
        <span class="text-label-mono uppercase text-on-surface-muted pt-gutter-sm">CAPABILITIES</span>
        <h1 class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">
          Thoughtful Solutions. Exceptional Craftsmanship.
        </h1>
        <p class="text-body-lg text-on-surface-muted max-w-prose">
          From single bespoke architectural pieces to full-scale hospitality manufacturing, we partner with studios and developers at every stage of production.
        </p>
      </div>
    </section>

    <!-- Section 2: Service Overview (4 Alternating Asymmetric Blocks) -->
    <section class="bg-surface border-b border-border-subtle">
      <!-- 01 -->
      <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-border-subtle">
        <div class="lg:col-span-6 bg-muted-charcoal overflow-hidden">
          <img src="/images/asset_12_d3b7d423a6.jpg" alt="Custom furniture design prototypes and timber samples" class="w-full h-full min-h-[320px] object-cover">
        </div>
        <div class="lg:col-span-6 p-gutter-lg lg:p-page-margin flex flex-col justify-center gap-gutter-md">
          <span class="text-label-mono uppercase text-on-surface-muted">01 — SERVICE</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Custom Furniture Design</h2>
          <p class="text-body-md text-on-surface-muted max-w-prose">
            Create furniture tailored to your spatial requirements, functional needs, and architectural language—supported by 3D modeling, shop drawings, and physical joinery mockups.
          </p>
          <ul class="border-t border-border-subtle pt-gutter-md grid grid-cols-2 gap-gutter-sm text-body-sm text-on-surface">
            <li>· Bespoke CAD &amp; Shop Drawings</li>
            <li>· Timber &amp; Fabric Sampling</li>
            <li>· Ergonomic Prototyping</li>
            <li>· Small-Batch Editions</li>
          </ul>
        </div>
      </div>

      <!-- 02 -->
      <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-border-subtle bg-surface-sage">
        <div class="lg:col-span-6 p-gutter-lg lg:p-page-margin flex flex-col justify-center gap-gutter-md order-2 lg:order-1">
          <span class="text-label-mono uppercase text-on-surface-muted">02 — SERVICE</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Furniture Manufacturing</h2>
          <p class="text-body-md text-on-surface-muted max-w-prose">
            Professional furniture production in Jepara with strict attention to kiln-dried timber stability, mortise-and-tenon construction, and consistent natural finishing.
          </p>
          <ul class="border-t border-border-subtle pt-gutter-md grid grid-cols-2 gap-gutter-sm text-body-sm text-on-surface">
            <li>· Kiln-Dried Teak &amp; Mindi</li>
            <li>· Contract-Grade Joinery</li>
            <li>· Upholstery &amp; Cushioning</li>
            <li>· Export-Ready Crating</li>
          </ul>
        </div>
        <div class="lg:col-span-6 bg-muted-charcoal overflow-hidden order-1 lg:order-2">
          <img src="/images/asset_01_836cd93178.jpg" alt="Master artisan crafting solid wood chair frame" class="w-full h-full min-h-[320px] object-cover">
        </div>
      </div>

      <!-- 03 -->
      <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-border-subtle">
        <div class="lg:col-span-6 bg-muted-charcoal overflow-hidden">
          <img src="/images/asset_02_f3ea86830b.jpg" alt="Hospitality interior furnished with custom benches and armchairs" class="w-full h-full min-h-[320px] object-cover">
        </div>
        <div class="lg:col-span-6 p-gutter-lg lg:p-page-margin flex flex-col justify-center gap-gutter-md">
          <span class="text-label-mono uppercase text-on-surface-muted">03 — SERVICE</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Interior Furniture Solutions</h2>
          <p class="text-body-md text-on-surface-muted max-w-prose">
            Cohesive furniture packages for residential estates, boutique hotels, restaurants, and commercial developments—engineered for daily durability.
          </p>
          <ul class="border-t border-border-subtle pt-gutter-md grid grid-cols-2 gap-gutter-sm text-body-sm text-on-surface">
            <li>· Hotel &amp; Resort Packages</li>
            <li>· Restaurant Seating</li>
            <li>· Residential Turnkey</li>
            <li>· Material Harmonization</li>
          </ul>
        </div>
      </div>

      <!-- 04 -->
      <div class="grid grid-cols-1 lg:grid-cols-12 bg-surface-warm">
        <div class="lg:col-span-6 p-gutter-lg lg:p-page-margin flex flex-col justify-center gap-gutter-md order-2 lg:order-1">
          <span class="text-label-mono uppercase text-on-surface-muted">04 — SERVICE</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Custom Project Collaboration</h2>
          <p class="text-body-md text-on-surface-muted max-w-prose">
            Dedicated manufacturing partnership for architects, interior studios, and international furniture distributors seeking a reliable Jepara production studio.
          </p>
          <ul class="border-t border-border-subtle pt-gutter-md grid grid-cols-2 gap-gutter-sm text-body-sm text-on-surface">
            <li>· White-Label Production</li>
            <li>· Architect Trade Program</li>
            <li>· Transparent Timelines</li>
            <li>· Global Freight Support</li>
          </ul>
        </div>
        <div class="lg:col-span-6 bg-muted-charcoal overflow-hidden order-1 lg:order-2">
          <img src="/images/asset_03_800c9c81f9.jpg" alt="Architectural lounge chair in sunlit studio" class="w-full h-full min-h-[320px] object-cover">
        </div>
      </div>
    </section>

    <!-- Section 3: Working Process (6-Step Dark Architectural Grid) -->
    <section class="bg-deep-olive-brown text-on-dark p-gutter-lg lg:p-page-margin border-b border-border-dark">
      <div class="mb-gutter-xl">
        <span class="text-label-mono uppercase text-on-dark-muted block mb-gutter-xs">WORKFLOW</span>
        <h2 class="font-display text-display-lg-mobile lg:text-display-lg text-on-dark">Working Process.</h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        <div class="border border-border-dark p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="text-label-mono text-accent">01</span>
          <h3 class="font-headline text-headline-sm text-on-dark">Consultation</h3>
          <p class="text-body-sm text-on-dark-muted">Reviewing spatial briefs, quantities, target budgets, and delivery schedules.</p>
        </div>
        <div class="border border-border-dark p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="text-label-mono text-accent">02</span>
          <h3 class="font-headline text-headline-sm text-on-dark">Concept Development</h3>
          <p class="text-body-sm text-on-dark-muted">Translating references into technical shop drawings and material boards.</p>
        </div>
        <div class="border border-border-dark p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="text-label-mono text-accent">03</span>
          <h3 class="font-headline text-headline-sm text-on-dark">Design Approval</h3>
          <p class="text-body-sm text-on-dark-muted">Signing off on finish swatches, upholstery textiles, and prototype samples.</p>
        </div>
        <div class="border border-border-dark p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="text-label-mono text-accent">04</span>
          <h3 class="font-headline text-headline-sm text-on-dark">Production</h3>
          <p class="text-body-sm text-on-dark-muted">Timber milling, joinery assembly, and natural oil or water-based finishing.</p>
        </div>
        <div class="border border-border-dark p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="text-label-mono text-accent">05</span>
          <h3 class="font-headline text-headline-sm text-on-dark">Quality Inspection</h3>
          <p class="text-body-sm text-on-dark-muted">Piece-by-piece dimensional, structural, and surface verification.</p>
        </div>
        <div class="border border-border-dark p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="text-label-mono text-accent">06</span>
          <h3 class="font-headline text-headline-sm text-on-dark">Project Completion</h3>
          <p class="text-body-sm text-on-dark-muted">Protective packaging, container loading, and final site handover.</p>
        </div>
      </div>
    </section>

    <!-- Section 4: Why Choose Z_Furnitur -->
    <section class="bg-surface-lime p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-4">
          <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">THE Z_Furnitur STANDARD</span>
          <h2 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">Why Choose Z_Furnitur.</h2>
        </div>
        <div class="lg:col-span-8 flex flex-col">
          <div class="border-t border-border-subtle py-gutter-md flex items-baseline justify-between gap-gutter-md">
            <h3 class="font-headline text-headline-sm text-on-surface">Jepara Craftsmanship</h3>
            <span class="text-body-sm text-on-surface-muted">Generational woodworking expertise</span>
          </div>
          <div class="border-t border-border-subtle py-gutter-md flex items-baseline justify-between gap-gutter-md">
            <h3 class="font-headline text-headline-sm text-on-surface">Custom Design Capability</h3>
            <span class="text-body-sm text-on-surface-muted">Flexible dimensions &amp; bespoke silhouettes</span>
          </div>
          <div class="border-t border-border-subtle py-gutter-md flex items-baseline justify-between gap-gutter-md">
            <h3 class="font-headline text-headline-sm text-on-surface">Quality Materials</h3>
            <span class="text-body-sm text-on-surface-muted">Kiln-dried Grade-A timber &amp; natural linen</span>
          </div>
          <div class="border-t border-border-subtle py-gutter-md flex items-baseline justify-between gap-gutter-md">
            <h3 class="font-headline text-headline-sm text-on-surface">Attention to Detail</h3>
            <span class="text-body-sm text-on-surface-muted">Hand-sanded edges &amp; concealed hardware</span>
          </div>
          <div class="border-y border-border-subtle py-gutter-md flex items-baseline justify-between gap-gutter-md">
            <h3 class="font-headline text-headline-sm text-on-surface">Professional Collaboration</h3>
            <span class="text-body-sm text-on-surface-muted">Clear reporting for architects &amp; developers</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 5: CTA Banner -->
    <section class="bg-surface-sage p-gutter-lg lg:p-page-margin flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-xl">
      <div class="flex flex-col gap-gutter-sm">
        <span class="text-label-mono uppercase text-on-surface-muted">START A CONVERSATION</span>
        <h2 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface">Have a Project in Mind?</h2>
      </div>
      <a href="{{ route('contact') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md rounded-none font-label text-label-lg hover:bg-deep-olive-brown hover:text-on-dark transition-colors shrink-0">
        <span>Discuss Your Project</span>
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
      </a>
    </section>

    <!-- Global Footer -->
@endsection
