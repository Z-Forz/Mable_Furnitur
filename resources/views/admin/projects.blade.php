@extends('layouts.admin')

@section('title', 'Projects — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Projects')
@section('page_title', 'Projects')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
        <div>
          <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-on-surface">Projects</h1>
          <p class="text-body-md text-on-surface-muted mt-gutter-xs">Manage portfolio case studies displayed on the public Z_Furnitur website.</p>
        </div>
        <a href="../admin-project-form/AdminProjectForm.html" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md font-label text-label-lg hover:bg-deep-olive-brown hover:text-on-dark transition-colors shrink-0">
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">add</span>
          <span>Add New Project</span>
        </a>
      </div>

      <!-- Filter Bar -->
      <div class="bg-surface-warm border border-border-subtle p-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-md">
        <div class="md:col-span-6 flex items-center bg-surface border border-border-subtle px-gutter-sm py-gutter-xs">
          <span class="material-symbols-outlined text-body-md text-on-surface-muted mr-gutter-xs" aria-hidden="true">search</span>
          <input type="search" placeholder="Search projects by title or location..." class="bg-transparent border-0 p-0 text-body-sm text-on-surface w-full focus:ring-0">
        </div>
        <div class="md:col-span-3">
          <select aria-label="Filter by category" class="w-full bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-sm text-on-surface focus:ring-0 focus:border-deep-olive-brown">
            <option>All Categories</option>
            <option>Residential</option>
            <option>Hospitality</option>
            <option>Commercial</option>
            <option>Custom Furniture</option>
          </select>
        </div>
        <div class="md:col-span-3">
          <select aria-label="Filter by status" class="w-full bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-sm text-on-surface focus:ring-0 focus:border-deep-olive-brown">
            <option>All Statuses</option>
            <option>Published</option>
            <option>Draft</option>
          </select>
        </div>
      </div>

      <!-- Data Table -->
      <div class="bg-surface-warm border border-border-subtle overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-border-subtle bg-surface-sage text-label-mono uppercase text-on-surface">
              <th class="p-gutter-md">Thumbnail</th>
              <th class="p-gutter-md">Project Name</th>
              <th class="p-gutter-md">Category</th>
              <th class="p-gutter-md">Year</th>
              <th class="p-gutter-md">Status</th>
              <th class="p-gutter-md">Last Updated</th>
              <th class="p-gutter-md text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border-subtle text-body-sm">
            <tr class="hover:bg-surface">
              <td class="p-gutter-md"><img src="/images/asset_01_836cd93178.jpg" alt="The Organic Residence" class="w-16 h-12 object-cover border border-border-subtle"></td>
              <td class="p-gutter-md font-medium text-on-surface">The Organic Residence</td>
              <td class="p-gutter-md text-on-surface-muted">Residential</td>
              <td class="p-gutter-md text-on-surface-muted tabular-nums">2025</td>
              <td class="p-gutter-md"><span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase">Published</span></td>
              <td class="p-gutter-md text-on-surface-muted tabular-nums">Nov 29, 2026</td>
              <td class="p-gutter-md text-right whitespace-nowrap">
                <a href="../project-detail/ProjectDetail.html" class="text-label-mono uppercase text-on-surface-muted hover:text-on-surface mr-gutter-sm">Preview</a>
                <a href="../admin-project-form/AdminProjectForm.html" class="text-label-mono uppercase text-on-surface underline mr-gutter-sm">Edit</a>
                <button type="button" onclick="openDeleteModal(&#39;The Organic Residence&#39;)" class="text-label-mono uppercase text-error hover:underline">Delete</button>
              </td>
            </tr>
            <tr class="hover:bg-surface">
              <td class="p-gutter-md"><img src="/images/asset_02_f3ea86830b.jpg" alt="The Heritage Dining Space" class="w-16 h-12 object-cover border border-border-subtle"></td>
              <td class="p-gutter-md font-medium text-on-surface">The Heritage Dining Space</td>
              <td class="p-gutter-md text-on-surface-muted">Custom Furniture</td>
              <td class="p-gutter-md text-on-surface-muted tabular-nums">2025</td>
              <td class="p-gutter-md"><span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase">Published</span></td>
              <td class="p-gutter-md text-on-surface-muted tabular-nums">Nov 21, 2026</td>
              <td class="p-gutter-md text-right whitespace-nowrap">
                <a href="../project-detail/ProjectDetail.html" class="text-label-mono uppercase text-on-surface-muted hover:text-on-surface mr-gutter-sm">Preview</a>
                <a href="../admin-project-form/AdminProjectForm.html" class="text-label-mono uppercase text-on-surface underline mr-gutter-sm">Edit</a>
                <button type="button" onclick="openDeleteModal(&#39;The Heritage Dining Space&#39;)" class="text-label-mono uppercase text-error hover:underline">Delete</button>
              </td>
            </tr>
            <tr class="hover:bg-surface">
              <td class="p-gutter-md"><img src="/images/asset_03_800c9c81f9.jpg" alt="Contemporary Hospitality Project" class="w-16 h-12 object-cover border border-border-subtle"></td>
              <td class="p-gutter-md font-medium text-on-surface">Contemporary Hospitality Project</td>
              <td class="p-gutter-md text-on-surface-muted">Hospitality</td>
              <td class="p-gutter-md text-on-surface-muted tabular-nums">2024</td>
              <td class="p-gutter-md"><span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase">Published</span></td>
              <td class="p-gutter-md text-on-surface-muted tabular-nums">Nov 14, 2026</td>
              <td class="p-gutter-md text-right whitespace-nowrap">
                <a href="../project-detail/ProjectDetail.html" class="text-label-mono uppercase text-on-surface-muted hover:text-on-surface mr-gutter-sm">Preview</a>
                <a href="../admin-project-form/AdminProjectForm.html" class="text-label-mono uppercase text-on-surface underline mr-gutter-sm">Edit</a>
                <button type="button" onclick="openDeleteModal(&#39;Contemporary Hospitality Project&#39;)" class="text-label-mono uppercase text-error hover:underline">Delete</button>
              </td>
            </tr>
            <tr class="hover:bg-surface">
              <td class="p-gutter-md"><img src="/images/asset_04_3500aeab89.jpg" alt="Sava Lounge Edition" class="w-16 h-12 object-cover border border-border-subtle"></td>
              <td class="p-gutter-md font-medium text-on-surface">Sava Lounge Edition</td>
              <td class="p-gutter-md text-on-surface-muted">Custom Furniture</td>
              <td class="p-gutter-md text-on-surface-muted tabular-nums">2025</td>
              <td class="p-gutter-md"><span class="bg-surface border border-border-subtle px-gutter-xs text-label-mono uppercase">Draft</span></td>
              <td class="p-gutter-md text-on-surface-muted tabular-nums">Nov 10, 2026</td>
              <td class="p-gutter-md text-right whitespace-nowrap">
                <a href="../project-detail/ProjectDetail.html" class="text-label-mono uppercase text-on-surface-muted hover:text-on-surface mr-gutter-sm">Preview</a>
                <a href="../admin-project-form/AdminProjectForm.html" class="text-label-mono uppercase text-on-surface underline mr-gutter-sm">Edit</a>
                <button type="button" onclick="openDeleteModal(&#39;Sava Lounge Edition&#39;)" class="text-label-mono uppercase text-error hover:underline">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="flex items-center justify-between pt-gutter-sm">
        <span class="text-label-mono uppercase text-on-surface-muted">Showing 1–4 of 24 projects</span>
        <div class="flex items-center gap-gutter-xs">
          <span class="w-8 h-8 bg-deep-olive-brown text-on-dark flex items-center justify-center text-label-mono">01</span>
          <a href="#p2" class="w-8 h-8 border border-border-subtle bg-surface-warm flex items-center justify-center text-label-mono text-on-surface">02</a>
          <a href="#p3" class="w-8 h-8 border border-border-subtle bg-surface-warm flex items-center justify-center text-label-mono text-on-surface">03</a>
        </div>
      </div>
@endsection
