@extends('layouts.user')

@section('title', 'Contact — Z_Furnitur')

@section('content')
<!-- Section 1: Hero -->
    <section class="bg-surface-sage p-gutter-lg lg:p-page-margin pt-20 lg:pt-24 border-b border-border-subtle">
      <div class="max-w-4xl flex flex-col gap-gutter-md">
        <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-label-mono uppercase text-on-surface-muted">
          <a href="{{ route('home') }}" class="hover:text-on-surface">Home</a>
          <span>/</span>
          <span class="text-on-surface">Contact</span>
        </nav>
        <span class="text-label-mono uppercase text-on-surface-muted pt-gutter-sm">GET IN TOUCH</span>
        <h1 class="font-display text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">
          Let’s Make Something Meaningful.
        </h1>
        <p class="text-body-lg text-on-surface-muted max-w-prose">
          Have a furniture project, hospitality commission, or trade inquiry in mind? Reach our Jepara studio directly.
        </p>
      </div>
    </section>

    <!-- Section 2 & 3: Contact Info + Form -->
    <section class="grid grid-cols-1 lg:grid-cols-12 bg-surface border-b border-border-subtle">
      <!-- Contact Details -->
      <div class="lg:col-span-5 bg-surface-warm p-gutter-lg lg:p-page-margin border-b lg:border-b-0 lg:border-r border-border-subtle flex flex-col justify-between gap-gutter-xl">
        <div class="flex flex-col gap-gutter-lg">
          <span class="text-label-mono uppercase text-on-surface-muted">STUDIO INFORMATION · SAMPLE DETAILS</span>

          <div class="border-t border-border-subtle pt-gutter-md">
            <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">Office &amp; Workshop</span>
            <p class="font-headline text-headline-sm text-on-surface">Jl. Raya Tahunan No. 48, Jepara, Central Java 59427, Indonesia</p>
          </div>

          <div class="border-t border-border-subtle pt-gutter-md">
            <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">WhatsApp</span>
            <p class="font-headline text-headline-sm text-on-surface tabular-nums">+62 812 3456 7890</p>
          </div>

          <div class="border-t border-border-subtle pt-gutter-md">
            <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">Email</span>
            <a href="mailto:studio@zfurnitur.id" class="font-headline text-headline-sm text-on-surface hover:text-on-surface-muted">studio@zfurnitur.id</a>
          </div>

          <div class="border-t border-border-subtle pt-gutter-md">
            <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">Business Hours</span>
            <p class="text-body-md text-on-surface">Monday – Saturday, 08:30 – 17:00 WIB</p>
          </div>
        </div>

        <div class="border-t border-border-subtle pt-gutter-md flex items-center gap-gutter-md">
          <span class="text-label-mono uppercase text-on-surface-muted">Follow:</span>
          <a href="#instagram" class="text-label-lg text-on-surface hover:text-on-surface-muted">Instagram</a>
          <a href="#youtube" class="text-label-lg text-on-surface hover:text-on-surface-muted">YouTube</a>
          <a href="#linkedin" class="text-label-lg text-on-surface hover:text-on-surface-muted">LinkedIn</a>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="lg:col-span-7 p-gutter-lg lg:p-page-margin">
        <form id="contact-form" class="flex flex-col gap-gutter-lg" novalidate>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Full Name *</span>
              <input type="text" name="name" required placeholder="e.g. Nadia Kusuma" class="w-full bg-surface-warm border border-border-subtle rounded-none px-gutter-md py-gutter-md text-body-md text-on-surface placeholder:text-on-surface-muted focus:outline-none focus:border-deep-olive-brown focus:ring-0">
            </label>

            <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Email Address *</span>
              <input type="email" name="email" required placeholder="nadia@studio.id" class="w-full bg-surface-warm border border-border-subtle rounded-none px-gutter-md py-gutter-md text-body-md text-on-surface placeholder:text-on-surface-muted focus:outline-none focus:border-deep-olive-brown focus:ring-0">
            </label>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Phone Number</span>
              <input type="tel" name="phone" placeholder="+62 812 0000 0000" class="w-full bg-surface-warm border border-border-subtle rounded-none px-gutter-md py-gutter-md text-body-md text-on-surface placeholder:text-on-surface-muted focus:outline-none focus:border-deep-olive-brown focus:ring-0">
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Company / Organization</span>
              <input type="text" name="company" placeholder="Architecture or Hospitality Group" class="w-full bg-surface-warm border border-border-subtle rounded-none px-gutter-md py-gutter-md text-body-md text-on-surface placeholder:text-on-surface-muted focus:outline-none focus:border-deep-olive-brown focus:ring-0">
            </label>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Inquiry Type *</span>
              <select name="inquiry" required class="w-full bg-surface-warm border border-border-subtle rounded-none px-gutter-md py-gutter-md text-body-md text-on-surface focus:outline-none focus:border-deep-olive-brown focus:ring-0">
                <option value="custom">Custom Furniture Design</option>
                <option value="manufacturing">Furniture Manufacturing</option>
                <option value="hospitality">Hospitality &amp; Commercial</option>
                <option value="collaboration">Architect / Trade Collaboration</option>
              </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Project Budget (Optional)</span>
              <select name="budget" class="w-full bg-surface-warm border border-border-subtle rounded-none px-gutter-md py-gutter-md text-body-md text-on-surface focus:outline-none focus:border-deep-olive-brown focus:ring-0">
                <option value>Select estimated range</option>
                <option value="under-10k">Under USD 10,000</option>
                <option value="10k-50k">USD 10,000 – 50,000</option>
                <option value="50k-plus">USD 50,000+</option>
              </select>
            </label>
          </div>

          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-surface">Message *</span>
            <textarea name="message" rows="4" required placeholder="Share your project timeline, furniture list, or spatial brief..." class="w-full bg-surface-warm border border-border-subtle rounded-none px-gutter-md py-gutter-md text-body-md text-on-surface placeholder:text-on-surface-muted focus:outline-none focus:border-deep-olive-brown focus:ring-0"></textarea>
          </label>

          <div id="form-feedback" class="hidden bg-surface-lime border border-border-subtle p-gutter-md text-body-sm text-on-surface">
            Thank you. Your inquiry has been recorded for our Jepara studio team.
          </div>

          <div>
            <button type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md rounded-none font-label text-label-lg hover:bg-deep-olive-brown hover:text-on-dark transition-colors">
              <span>Send Inquiry</span>
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
            </button>
          </div>
        </form>
      </div>
    </section>

    <!-- Section 4: Location / Map Section -->
    <section class="bg-surface-warm p-gutter-lg lg:p-page-margin border-b border-border-subtle">
      <div class="border border-border-subtle bg-surface-sage p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
        <div class="lg:col-span-5 flex flex-col gap-gutter-sm">
          <span class="text-label-mono uppercase text-on-surface-muted">WORKSHOP LOCATION</span>
          <h2 class="font-headline text-headline-lg text-on-surface">Jepara, Central Java.</h2>
          <p class="text-body-md text-on-surface-muted">Visit our showroom and timber workshop by appointment. Located 90 minutes from Semarang Ahmad Yani International Airport.</p>
          <span class="text-label-mono text-on-surface-muted pt-gutter-sm tabular-nums">-6.6095° S, 110.6746° E</span>
        </div>
        <div class="lg:col-span-7 aspect-[16/7] bg-muted-charcoal border border-border-subtle overflow-hidden relative">
          <img src="/images/asset_06_e84a46c811.jpg" alt="Z_Furnitur Jepara Workshop Location" class="w-full h-full object-cover opacity-80">
          <div class="absolute bottom-4 left-4 bg-deep-olive-brown text-on-dark px-gutter-md py-gutter-xs text-label-mono uppercase border border-border-dark">
            Z_Furnitur STUDIO · JEPARA
          </div>
        </div>
      </div>
    </section>

    <!-- Section 5: Final CTA -->
    <section class="bg-deep-olive-brown text-on-dark p-gutter-lg lg:p-page-margin flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-lg">
      <h2 class="font-display text-display-lg-mobile lg:text-display-lg text-on-dark">Tell Us About Your Next Project.</h2>
      <a href="#contact-form" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md rounded-none font-label text-label-lg hover:bg-surface hover:text-on-surface transition-colors shrink-0">
        <span>Start Brief</span>
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_upward</span>
      </a>
    </section>

    <!-- Global Footer -->
@endsection
