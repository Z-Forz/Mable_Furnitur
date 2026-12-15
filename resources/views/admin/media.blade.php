@extends('layouts.admin')

@section('title', 'Media Library — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Media')
@section('page_title', 'Media Library')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl')

@section('content')
<!-- Media Grid -->
      <div class="lg:col-span-8 flex flex-col gap-gutter-md">
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-gutter-md">
          <div class="bg-surface-warm border-2 border-deep-olive-brown p-gutter-xs">
            <img src="/images/asset_01_836cd93178.jpg" alt="hero_lounge_chair.jpg" class="w-full aspect-[4/3] object-cover">
            <span class="text-label-mono block truncate mt-gutter-xs">hero_lounge_chair.jpg</span>
            <span class="text-body-sm text-on-surface-muted">JPG · 1.2 MB</span>
          </div>
          <div class="bg-surface-warm border border-border-subtle p-gutter-xs hover:border-deep-olive-brown">
            <img src="/images/asset_02_f3ea86830b.jpg" alt="about_dining_table.jpg" class="w-full aspect-[4/3] object-cover">
            <span class="text-label-mono block truncate mt-gutter-xs">about_dining_table.jpg</span>
            <span class="text-body-sm text-on-surface-muted">JPG · 980 KB</span>
          </div>
          <div class="bg-surface-warm border border-border-subtle p-gutter-xs hover:border-deep-olive-brown">
            <img src="/images/asset_03_800c9c81f9.jpg" alt="project_organic_residence.jpg" class="w-full aspect-[4/3] object-cover">
            <span class="text-label-mono block truncate mt-gutter-xs">project_organic_residence.jpg</span>
            <span class="text-body-sm text-on-surface-muted">JPG · 1.4 MB</span>
          </div>
          <div class="bg-surface-warm border border-border-subtle p-gutter-xs hover:border-deep-olive-brown">
            <img src="/images/asset_04_3500aeab89.jpg" alt="workshop_craftsmanship.jpg" class="w-full aspect-[4/3] object-cover">
            <span class="text-label-mono block truncate mt-gutter-xs">workshop_craftsmanship.jpg</span>
            <span class="text-body-sm text-on-surface-muted">JPG · 1.1 MB</span>
          </div>
          <div class="bg-surface-warm border border-border-subtle p-gutter-xs hover:border-deep-olive-brown">
            <img src="/images/asset_05_f9cee16088.jpg" alt="journal_teak_grain.jpg" class="w-full aspect-[4/3] object-cover">
            <span class="text-label-mono block truncate mt-gutter-xs">journal_teak_grain.jpg</span>
            <span class="text-body-sm text-on-surface-muted">JPG · 840 KB</span>
          </div>
          <div class="bg-surface-warm border border-border-subtle p-gutter-xs hover:border-deep-olive-brown">
            <img src="/images/asset_06_e84a46c811.jpg" alt="journal_linen_stone.jpg" class="w-full aspect-[4/3] object-cover">
            <span class="text-label-mono block truncate mt-gutter-xs">journal_linen_stone.jpg</span>
            <span class="text-body-sm text-on-surface-muted">JPG · 760 KB</span>
          </div>
        </div>
      </div>

      <!-- Detail Panel -->
      <aside class="lg:col-span-4 bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md self-start">
        <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">ASSET DETAILS</span>
        <img src="/images/asset_07_716f083456.jpg" alt="Selected preview" class="w-full aspect-[4/3] object-cover border border-border-subtle">
        <div class="flex flex-col gap-gutter-xs text-body-sm">
          <div><span class="text-on-surface-muted">File Name:</span> <span class="font-medium">hero_lounge_chair.jpg</span></div>
          <div><span class="text-on-surface-muted">Type:</span> <span>image/jpeg</span></div>
          <div><span class="text-on-surface-muted">Size:</span> <span class="tabular-nums">1.24 MB (1600 × 1200)</span></div>
          <div><span class="text-on-surface-muted">Uploaded:</span> <span class="tabular-nums">Nov 18, 2026</span></div>
        </div>
        <div class="border-t border-border-subtle pt-gutter-md flex items-center justify-between">
          <button type="button" class="bg-accent text-on-accent px-gutter-md py-gutter-xs text-label-lg">Select Image</button>
          <button type="button" class="text-label-mono uppercase text-error hover:underline">Delete</button>
        </div>
      </aside>
@endsection
