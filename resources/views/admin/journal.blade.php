@extends('layouts.admin')

@section('title', 'Journal / Articles — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Journal')
@section('page_title', 'Journal / Articles')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg')

@section('content')
<!-- View 1: Article Listing -->
      <section id="view-list" class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
          <div>
            <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-on-surface">Articles</h1>
            <p class="text-body-md text-on-surface-muted mt-gutter-xs">Manage editorial essays, material studies, and studio stories.</p>
          </div>
          <button type="button" onclick="switchJournalTab(&#39;editor&#39;)" class="inline-flex items-center gap-gutter-sm bg-accent text-on-accent px-gutter-lg py-gutter-md font-label text-label-lg hover:bg-deep-olive-brown hover:text-on-dark">
            <span class="material-symbols-outlined text-body-md">add</span>
            <span>Create Article</span>
          </button>
        </div>

        <div class="bg-surface-warm border border-border-subtle overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-border-subtle bg-surface-sage text-label-mono uppercase text-on-surface">
                <th class="p-gutter-md">Thumbnail</th>
                <th class="p-gutter-md">Article Title</th>
                <th class="p-gutter-md">Category</th>
                <th class="p-gutter-md">Author</th>
                <th class="p-gutter-md">Date</th>
                <th class="p-gutter-md">Status</th>
                <th class="p-gutter-md text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border-subtle text-body-sm">
              <tr>
                <td class="p-gutter-md"><img src="/images/asset_01_836cd93178.jpg" alt="Teak Grain" class="w-16 h-12 object-cover border border-border-subtle"></td>
                <td class="p-gutter-md font-medium text-on-surface">Selecting Kiln-Dried Teak for Tropical Architecture</td>
                <td class="p-gutter-md text-on-surface-muted">Materials</td>
                <td class="p-gutter-md text-on-surface-muted">Bima Santoso</td>
                <td class="p-gutter-md text-on-surface-muted tabular-nums">Nov 18, 2026</td>
                <td class="p-gutter-md"><span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase">Published</span></td>
                <td class="p-gutter-md text-right"><button type="button" onclick="switchJournalTab(&#39;editor&#39;)" class="underline">Edit</button></td>
              </tr>
              <tr>
                <td class="p-gutter-md"><img src="/images/asset_02_f3ea86830b.jpg" alt="Linen &amp; Stone" class="w-16 h-12 object-cover border border-border-subtle"></td>
                <td class="p-gutter-md font-medium text-on-surface">Balancing Raw Concrete with Natural Linen</td>
                <td class="p-gutter-md text-on-surface-muted">Interior Inspiration</td>
                <td class="p-gutter-md text-on-surface-muted">Rani Putri</td>
                <td class="p-gutter-md text-on-surface-muted tabular-nums">Oct 29, 2026</td>
                <td class="p-gutter-md"><span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase">Published</span></td>
                <td class="p-gutter-md text-right"><button type="button" onclick="switchJournalTab(&#39;editor&#39;)" class="underline">Edit</button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- View 2: Article Editor -->
      <section id="view-editor" class="hidden grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-8 bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
          <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">EDITORIAL COMPOSER</span>
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-surface">Article Title *</span>
            <input type="text" value="Selecting Kiln-Dried Teak for Tropical Architecture" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm text-headline-sm font-headline text-on-surface">
          </label>
          <div class="border border-border-subtle bg-surface">
            <div class="flex flex-wrap items-center gap-gutter-xs p-gutter-sm border-b border-border-subtle bg-surface-sage">
              <button type="button" class="px-gutter-sm py-gutter-xs border border-border-subtle bg-surface text-label-mono">H2</button>
              <button type="button" class="px-gutter-sm py-gutter-xs border border-border-subtle bg-surface font-bold text-body-sm">B</button>
              <button type="button" class="px-gutter-sm py-gutter-xs border border-border-subtle bg-surface italic text-body-sm">I</button>
              <button type="button" aria-label="Bulleted list" class="p-gutter-xs border border-border-subtle bg-surface"><span class="material-symbols-outlined text-body-md">format_list_bulleted</span></button>
              <button type="button" aria-label="Insert link" class="p-gutter-xs border border-border-subtle bg-surface"><span class="material-symbols-outlined text-body-md">link</span></button>
              <button type="button" aria-label="Insert image" class="p-gutter-xs border border-border-subtle bg-surface"><span class="material-symbols-outlined text-body-md">image</span></button>
              <button type="button" aria-label="Align left" class="p-gutter-xs border border-border-subtle bg-surface"><span class="material-symbols-outlined text-body-md">format_align_left</span></button>
            </div>
            <textarea rows="10" class="w-full bg-surface border-0 p-gutter-md text-body-md text-on-surface focus:ring-0">Timber is a hygroscopic material—it breathes with its environment. In coastal resorts and urban residences alike, moisture calibration at 10–12% determines whether solid teak endures decades cleanly.</textarea>
          </div>
          <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
            <button type="button" class="border border-deep-olive-brown px-gutter-md py-gutter-sm text-label-lg">Save Draft</button>
            <a href="../article-detail/ArticleDetail.html" class="border border-border-subtle px-gutter-md py-gutter-sm text-label-lg">Preview</a>
            <button type="button" class="bg-accent text-on-accent px-gutter-lg py-gutter-sm text-label-lg">Publish Article</button>
          </div>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
          <div class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
            <span class="text-label-mono uppercase text-on-surface-muted">METADATA &amp; SEO</span>
            <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Category</span><select class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs"><option>Materials</option><option>Craftsmanship</option></select></label>
            <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">SEO Title</span><input type="text" value="Kiln-Dried Teak Guide — Z_Furnitur" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-sm"></label>
            <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">SEO Description</span><textarea rows="2" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-sm">Moisture calibration and heartwood selection at Z_Furnitur Jepara.</textarea></label>
          </div>
        </div>
      </section>
@endsection
