@extends('layouts.admin')

@section('title', 'Add / Edit Project — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Projects / Edit')
@section('page_title', 'Add / Edit Project')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl')

@section('content')
<!-- Left Column: Basic Info & Case Study -->
      <div class="lg:col-span-8 flex flex-col gap-gutter-xl">
        <section class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
          <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">BASIC INFORMATION</span>
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-surface">Project Title *</span>
            <input type="text" value="The Organic Residence" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:ring-0 focus:border-deep-olive-brown">
          </label>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Slug</span>
              <input type="text" value="the-organic-residence" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:ring-0 focus:border-deep-olive-brown">
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Project Category</span>
              <select class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:ring-0 focus:border-deep-olive-brown">
                <option selected>Residential</option>
                <option>Hospitality</option>
                <option>Commercial</option>
                <option>Custom Furniture</option>
              </select>
            </label>
          </div>
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-surface">Short Description</span>
            <textarea rows="2" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:ring-0 focus:border-deep-olive-brown">A complete teak and natural linen furniture suite for a minimalist concrete residence in South Jakarta.</textarea>
          </label>
        </section>

        <section class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
          <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">CASE STUDY CONTENT</span>
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-surface">Project Overview</span>
            <textarea rows="3" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:ring-0 focus:border-deep-olive-brown">Commissioned for a two-story concrete home in South Jakarta, Z_Furnitur produced 18 bespoke pieces across the living hall, dining room, and private study.</textarea>
          </label>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Design Challenge</span>
              <textarea rows="3" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:ring-0 focus:border-deep-olive-brown">Board-formed concrete walls and high ceilings required furniture with substantial architectural mass.</textarea>
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Design Approach</span>
              <textarea rows="3" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:ring-0 focus:border-deep-olive-brown">Wide-plank teak frames with wedged tenons and zero-VOC matte oil finishes.</textarea>
            </label>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Materials Used</span>
              <input type="text" value="Perhutani Teak, Belgian Linen, Honed Travertine" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:ring-0 focus:border-deep-olive-brown">
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Final Result</span>
              <input type="text" value="Delivered and installed on schedule in 10 weeks." class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:ring-0 focus:border-deep-olive-brown">
            </label>
          </div>
        </section>
      </div>

      <!-- Right Column: Details, Assets & Publishing -->
      <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
        <section class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
          <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">PROJECT DETAILS</span>
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-surface">Client Name</span>
            <input type="text" value="Studio Tanah / Private" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface">
          </label>
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-surface">Project Location</span>
            <input type="text" value="Jakarta, Indonesia" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface">
          </label>
          <div class="grid grid-cols-2 gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Year</span>
              <input type="text" value="2025" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface tabular-nums">
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-on-surface">Project Type</span>
              <input type="text" value="Turnkey" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface">
            </label>
          </div>
        </section>

        <section class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
          <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">VISUAL ASSETS</span>
          <div class="aspect-[16/10] bg-muted-charcoal border border-border-subtle overflow-hidden">
            <img src="/images/asset_01_836cd93178.jpg" alt="Cover preview" class="w-full h-full object-cover">
          </div>
          <div class="border border-dashed border-deep-olive-brown bg-surface p-gutter-md text-center flex flex-col items-center gap-gutter-xs">
            <span class="material-symbols-outlined text-headline-md text-on-surface-muted">upload_file</span>
            <span class="text-body-sm text-on-surface">Upload Cover or Gallery Images</span>
          </div>
        </section>

        <section class="bg-surface-lime border border-deep-olive-brown p-gutter-lg flex flex-col gap-gutter-sm">
          <span class="text-label-mono uppercase text-on-surface-muted">PUBLICATION STATUS</span>
          <span class="font-headline text-headline-sm text-on-surface">Currently: Published</span>
          <span class="text-body-sm text-on-surface-muted">Last saved Nov 29, 2026 by Bima Santoso.</span>
        </section>
      </div>
@endsection
