@extends('layouts.admin')

@section('title', 'Services — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Services')
@section('page_title', 'Services')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-xl')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
        <div>
          <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-on-surface">Services</h1>
          <p class="text-body-md text-on-surface-muted mt-gutter-xs">Control service offerings, display order, and process details.</p>
        </div>
        <button type="button" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md font-label text-label-lg hover:bg-deep-olive-brown hover:text-on-dark">
          <span class="material-symbols-outlined text-body-md">add</span>
          <span>Add New Service</span>
        </button>
      </div>

      <!-- Service Listing Table -->
      <div class="bg-surface-warm border border-border-subtle overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-border-subtle bg-surface-sage text-label-mono uppercase text-on-surface">
              <th class="p-gutter-md">Image</th>
              <th class="p-gutter-md">Service Name</th>
              <th class="p-gutter-md">Short Description</th>
              <th class="p-gutter-md">Order</th>
              <th class="p-gutter-md">Status</th>
              <th class="p-gutter-md text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border-subtle text-body-sm">
            <tr>
              <td class="p-gutter-md"><img src="/images/asset_01_836cd93178.jpg" alt="Custom Design" class="w-16 h-12 object-cover border border-border-subtle"></td>
              <td class="p-gutter-md font-medium text-on-surface">Custom Furniture Design</td>
              <td class="p-gutter-md text-on-surface-muted max-w-xs">Bespoke silhouettes engineered around spatial briefs.</td>
              <td class="p-gutter-md tabular-nums">01</td>
              <td class="p-gutter-md"><span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase">Published</span></td>
              <td class="p-gutter-md text-right"><span class="underline cursor-pointer">Edit</span></td>
            </tr>
            <tr>
              <td class="p-gutter-md"><img src="/images/asset_02_f3ea86830b.jpg" alt="Manufacturing" class="w-16 h-12 object-cover border border-border-subtle"></td>
              <td class="p-gutter-md font-medium text-on-surface">Furniture Manufacturing</td>
              <td class="p-gutter-md text-on-surface-muted max-w-xs">Kiln-dried timber and contract-grade joinery in Jepara.</td>
              <td class="p-gutter-md tabular-nums">02</td>
              <td class="p-gutter-md"><span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase">Published</span></td>
              <td class="p-gutter-md text-right"><span class="underline cursor-pointer">Edit</span></td>
            </tr>
            <tr>
              <td class="p-gutter-md"><img src="/images/asset_03_800c9c81f9.jpg" alt="Interior Solutions" class="w-16 h-12 object-cover border border-border-subtle"></td>
              <td class="p-gutter-md font-medium text-on-surface">Interior Furniture Solutions</td>
              <td class="p-gutter-md text-on-surface-muted max-w-xs">Turnkey packages for hospitality and commercial spaces.</td>
              <td class="p-gutter-md tabular-nums">03</td>
              <td class="p-gutter-md"><span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase">Published</span></td>
              <td class="p-gutter-md text-right"><span class="underline cursor-pointer">Edit</span></td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Inline Service Editor Panel -->
      <section class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between border-b border-border-subtle pb-gutter-sm">
          <h2 class="font-headline text-headline-sm text-on-surface">Edit Service — Custom Furniture Design</h2>
          <div class="flex items-center gap-gutter-sm">
            <button type="button" class="border border-deep-olive-brown px-gutter-md py-gutter-xs text-label-lg text-on-surface">Preview</button>
            <button type="button" class="bg-accent text-on-accent px-gutter-md py-gutter-xs text-label-lg">Publish Changes</button>
          </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-surface">Service Name</span>
            <input type="text" value="Custom Furniture Design" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md">
          </label>
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-surface">Display Order</span>
            <input type="number" value="1" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-gutter-xs md:col-span-2">
            <span class="font-label text-label-lg text-on-surface">Benefits &amp; Working Process</span>
            <textarea rows="3" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-body-md">Bespoke CAD &amp; Shop Drawings, Timber &amp; Fabric Sampling, Ergonomic Prototyping, Small-Batch Editions.</textarea>
          </label>
        </div>
      </section>
@endsection
