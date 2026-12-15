@extends('layouts.admin')

@section('title', 'Dashboard — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Overview')
@section('page_title', 'Dashboard')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-xl')

@section('content')
<!-- Page Header -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
        <div>
          <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">THU, DEC 03, 2026 · JEPARA CMS</span>
          <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-on-surface">Dashboard</h1>
          <p class="text-body-md text-on-surface-muted mt-gutter-xs">Overview of your website performance and recent activities.</p>
        </div>
        <a href="../admin-project-form/AdminProjectForm.html" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md font-label text-label-lg hover:bg-deep-olive-brown hover:text-on-dark transition-colors shrink-0">
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">add</span>
          <span>Add New Project</span>
        </a>
      </div>

      <!-- 5 Summary Cards -->
      <section aria-label="Key Metrics" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-md">
        <div class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col justify-between gap-gutter-md">
          <div class="flex items-center justify-between text-on-surface-muted">
            <span class="text-label-mono uppercase">Total Projects</span>
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">architecture</span>
          </div>
          <div>
            <span class="font-display text-headline-lg text-on-surface tabular-nums block">24</span>
            <span class="text-body-sm text-on-surface-muted">+2 this quarter</span>
          </div>
        </div>

        <div class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col justify-between gap-gutter-md">
          <div class="flex items-center justify-between text-on-surface-muted">
            <span class="text-label-mono uppercase">Published Projects</span>
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">check_circle</span>
          </div>
          <div>
            <span class="font-display text-headline-lg text-on-surface tabular-nums block">19</span>
            <span class="text-body-sm text-on-surface-muted">5 drafts pending</span>
          </div>
        </div>

        <div class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col justify-between gap-gutter-md">
          <div class="flex items-center justify-between text-on-surface-muted">
            <span class="text-label-mono uppercase">Total Services</span>
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">design_services</span>
          </div>
          <div>
            <span class="font-display text-headline-lg text-on-surface tabular-nums block">4</span>
            <span class="text-body-sm text-on-surface-muted">All active on site</span>
          </div>
        </div>

        <div class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col justify-between gap-gutter-md">
          <div class="flex items-center justify-between text-on-surface-muted">
            <span class="text-label-mono uppercase">Published Articles</span>
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">article</span>
          </div>
          <div>
            <span class="font-display text-headline-lg text-on-surface tabular-nums block">14</span>
            <span class="text-body-sm text-on-surface-muted">5 categories</span>
          </div>
        </div>

        <div class="bg-surface-lime border border-deep-olive-brown p-gutter-lg flex flex-col justify-between gap-gutter-md">
          <div class="flex items-center justify-between text-on-surface">
            <span class="text-label-mono uppercase">Unread Inquiries</span>
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">mark_email_unread</span>
          </div>
          <div>
            <span class="font-display text-headline-lg text-on-surface tabular-nums block">4</span>
            <span class="text-body-sm text-on-surface-muted">2 hospitality leads</span>
          </div>
        </div>
      </section>

      <!-- Content Distribution & Quick Actions -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
        <section class="lg:col-span-7 bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-lg">
          <div class="flex items-center justify-between border-b border-border-subtle pb-gutter-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Website Content Overview</h2>
            <span class="text-label-mono uppercase text-on-surface-muted">46 TOTAL ITEMS</span>
          </div>
          <div class="flex flex-col gap-gutter-md">
            <div>
              <div class="flex justify-between text-body-sm mb-gutter-xs">
                <span class="text-on-surface font-medium">Projects (24)</span>
                <span class="text-on-surface-muted tabular-nums">52%</span>
              </div>
              <div class="w-full h-3 bg-surface border border-border-subtle">
                <div class="h-full bg-deep-olive-brown w-[52%]"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between text-body-sm mb-gutter-xs">
                <span class="text-on-surface font-medium">Journal Articles (14)</span>
                <span class="text-on-surface-muted tabular-nums">30%</span>
              </div>
              <div class="w-full h-3 bg-surface border border-border-subtle">
                <div class="h-full bg-accent w-[30%]"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between text-body-sm mb-gutter-xs">
                <span class="text-on-surface font-medium">Services (4)</span>
                <span class="text-on-surface-muted tabular-nums">9%</span>
              </div>
              <div class="w-full h-3 bg-surface border border-border-subtle">
                <div class="h-full bg-muted-charcoal w-[9%]"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between text-body-sm mb-gutter-xs">
                <span class="text-on-surface font-medium">Testimonials (4)</span>
                <span class="text-on-surface-muted tabular-nums">9%</span>
              </div>
              <div class="w-full h-3 bg-surface border border-border-subtle">
                <div class="h-full bg-sage-beige w-[9%]"></div>
              </div>
            </div>
          </div>
        </section>

        <section class="lg:col-span-5 bg-surface-sage border border-border-subtle p-gutter-lg flex flex-col justify-between gap-gutter-md">
          <div>
            <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">SHORTCUTS</span>
            <h2 class="font-headline text-headline-sm text-on-surface">Quick Actions</h2>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
            <a href="../admin-project-form/AdminProjectForm.html" class="bg-surface border border-border-subtle p-gutter-md flex items-center gap-gutter-sm hover:border-deep-olive-brown">
              <span class="material-symbols-outlined text-body-lg text-on-surface" aria-hidden="true">add_box</span>
              <span class="text-label-lg text-on-surface">Add New Project</span>
            </a>
            <a href="../admin-journal/AdminJournal.html" class="bg-surface border border-border-subtle p-gutter-md flex items-center gap-gutter-sm hover:border-deep-olive-brown">
              <span class="material-symbols-outlined text-body-lg text-on-surface" aria-hidden="true">edit_note</span>
              <span class="text-label-lg text-on-surface">Create Article</span>
            </a>
            <a href="../admin-services/AdminServices.html" class="bg-surface border border-border-subtle p-gutter-md flex items-center gap-gutter-sm hover:border-deep-olive-brown">
              <span class="material-symbols-outlined text-body-lg text-on-surface" aria-hidden="true">design_services</span>
              <span class="text-label-lg text-on-surface">Add Service</span>
            </a>
            <a href="../admin-messages/AdminMessages.html" class="bg-deep-olive-brown text-on-dark border border-deep-olive-brown p-gutter-md flex items-center gap-gutter-sm hover:bg-accent hover:text-on-accent">
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">inbox</span>
              <span class="text-label-lg">View Messages</span>
            </a>
          </div>
        </section>
      </div>

      <!-- Recent Inquiries & Recent Activities -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
        <section class="lg:col-span-7 bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
          <div class="flex items-center justify-between border-b border-border-subtle pb-gutter-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Recent Inquiries</h2>
            <a href="../admin-messages/AdminMessages.html" class="text-label-lg text-on-surface hover:text-on-surface-muted">View All →</a>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-border-subtle text-label-mono uppercase text-on-surface-muted">
                  <th class="py-gutter-sm pr-gutter-md">Sender Name</th>
                  <th class="py-gutter-sm pr-gutter-md">Inquiry Type</th>
                  <th class="py-gutter-sm pr-gutter-md">Date</th>
                  <th class="py-gutter-sm pr-gutter-md">Status</th>
                  <th class="py-gutter-sm text-right">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-border-subtle text-body-sm">
                <tr>
                  <td class="py-gutter-sm pr-gutter-md font-medium text-on-surface">Nadia Kusuma</td>
                  <td class="py-gutter-sm pr-gutter-md text-on-surface-muted">Hospitality</td>
                  <td class="py-gutter-sm pr-gutter-md text-on-surface-muted tabular-nums">Dec 03, 2026</td>
                  <td class="py-gutter-sm pr-gutter-md"><span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase">New</span></td>
                  <td class="py-gutter-sm text-right"><a href="../admin-messages/AdminMessages.html" class="text-label-lg text-on-surface underline">Open</a></td>
                </tr>
                <tr>
                  <td class="py-gutter-sm pr-gutter-md font-medium text-on-surface">Studio Tanah</td>
                  <td class="py-gutter-sm pr-gutter-md text-on-surface-muted">Custom Design</td>
                  <td class="py-gutter-sm pr-gutter-md text-on-surface-muted tabular-nums">Dec 02, 2026</td>
                  <td class="py-gutter-sm pr-gutter-md"><span class="bg-accent text-on-accent px-gutter-xs text-label-mono uppercase">In Progress</span></td>
                  <td class="py-gutter-sm text-right"><a href="../admin-messages/AdminMessages.html" class="text-label-lg text-on-surface underline">Open</a></td>
                </tr>
                <tr>
                  <td class="py-gutter-sm pr-gutter-md font-medium text-on-surface">Hendra Wijaya</td>
                  <td class="py-gutter-sm pr-gutter-md text-on-surface-muted">Manufacturing</td>
                  <td class="py-gutter-sm pr-gutter-md text-on-surface-muted tabular-nums">Nov 30, 2026</td>
                  <td class="py-gutter-sm pr-gutter-md"><span class="bg-surface border border-border-subtle px-gutter-xs text-label-mono uppercase">Responded</span></td>
                  <td class="py-gutter-sm text-right"><a href="../admin-messages/AdminMessages.html" class="text-label-lg text-on-surface underline">Open</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="lg:col-span-5 bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
          <div class="flex items-center justify-between border-b border-border-subtle pb-gutter-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Recent Activities</h2>
            <span class="text-label-mono uppercase text-on-surface-muted">LOG</span>
          </div>
          <ul class="flex flex-col divide-y divide-border-subtle text-body-sm">
            <li class="py-gutter-sm flex items-start justify-between gap-gutter-md">
              <div>
                <span class="font-medium text-on-surface block">New inquiry received from Nadia Kusuma</span>
                <span class="text-on-surface-muted">Messages / Inquiries</span>
              </div>
              <span class="text-label-mono text-on-surface-muted shrink-0">2h ago</span>
            </li>
            <li class="py-gutter-sm flex items-start justify-between gap-gutter-md">
              <div>
                <span class="font-medium text-on-surface block">Published &#34;Selecting Kiln-Dried Teak&#34;</span>
                <span class="text-on-surface-muted">Journal / Articles</span>
              </div>
              <span class="text-label-mono text-on-surface-muted shrink-0">1d ago</span>
            </li>
            <li class="py-gutter-sm flex items-start justify-between gap-gutter-md">
              <div>
                <span class="font-medium text-on-surface block">Updated &#34;Custom Furniture Design&#34; copy</span>
                <span class="text-on-surface-muted">Services</span>
              </div>
              <span class="text-label-mono text-on-surface-muted shrink-0">2d ago</span>
            </li>
            <li class="py-gutter-sm flex items-start justify-between gap-gutter-md">
              <div>
                <span class="font-medium text-on-surface block">Created project &#34;The Organic Residence&#34;</span>
                <span class="text-on-surface-muted">Projects</span>
              </div>
              <span class="text-label-mono text-on-surface-muted shrink-0">4d ago</span>
            </li>
          </ul>
        </section>
      </div>
@endsection
