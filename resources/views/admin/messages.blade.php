@extends('layouts.admin')

@section('title', 'Messages — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Messages')
@section('page_title', 'Messages')
@section('main_class', 'flex-1 grid grid-cols-1 lg:grid-cols-12')

@section('content')
<!-- Left Inbox List -->
      <div class="lg:col-span-5 border-b lg:border-b-0 lg:border-r border-border-subtle bg-surface-warm divide-y divide-border-subtle">
        <div class="p-gutter-md bg-surface-lime border-l-4 border-deep-olive-brown">
          <div class="flex items-center justify-between mb-gutter-xs">
            <span class="font-headline text-headline-sm text-on-surface">Nadia Kusuma</span>
            <span class="text-label-mono uppercase text-on-surface-muted">Dec 03</span>
          </div>
          <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">HOSPITALITY · NEW</span>
          <p class="text-body-sm text-on-surface-muted truncate">Custom teak dining chairs and lounge seating for 28-room Ubud boutique hotel...</p>
        </div>

        <div class="p-gutter-md hover:bg-surface">
          <div class="flex items-center justify-between mb-gutter-xs">
            <span class="font-headline text-headline-sm text-on-surface">Studio Tanah</span>
            <span class="text-label-mono uppercase text-on-surface-muted">Dec 02</span>
          </div>
          <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">CUSTOM DESIGN · IN PROGRESS</span>
          <p class="text-body-sm text-on-surface-muted truncate">Follow-up shop drawings for Kemang Residence Phase 2 credenza...</p>
        </div>

        <div class="p-gutter-md hover:bg-surface">
          <div class="flex items-center justify-between mb-gutter-xs">
            <span class="font-headline text-headline-sm text-on-surface">Hendra Wijaya</span>
            <span class="text-label-mono uppercase text-on-surface-muted">Nov 30</span>
          </div>
          <span class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">MANUFACTURING · RESPONDED</span>
          <p class="text-body-sm text-on-surface-muted truncate">Container export lead time inquiry for Singapore hospitality distributor...</p>
        </div>
      </div>

      <!-- Right Message Detail -->
      <div class="lg:col-span-7 p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-lg bg-surface">
        <div class="flex flex-col gap-gutter-lg">
          <div class="border-b border-border-subtle pb-gutter-md flex flex-col sm:flex-row sm:items-start justify-between gap-gutter-md">
            <div>
              <span class="bg-surface-lime border border-deep-olive-brown px-gutter-xs text-label-mono uppercase inline-block mb-gutter-xs">NEW INQUIRY</span>
              <h1 class="font-headline text-headline-md text-on-surface">Nadia Kusuma — Alila Ubud Expansion</h1>
              <p class="text-body-sm text-on-surface-muted mt-gutter-xs">nadia@kusumadesign.id · +62 811 9876 5432 · Dec 03, 2026 at 14:22 WIB</p>
            </div>
            <div class="flex items-center gap-gutter-xs">
              <button type="button" class="border border-deep-olive-brown px-gutter-sm py-gutter-xs text-label-mono uppercase">Mark Responded</button>
              <button type="button" class="border border-border-subtle px-gutter-sm py-gutter-xs text-label-mono uppercase text-error">Delete</button>
            </div>
          </div>

          <div class="text-body-md text-on-surface max-w-prose flex flex-col gap-gutter-md">
            <p>Hello Z_Furnitur team,</p>
            <p>We are currently specifying custom solid teak dining tables, 56 dining chairs, and 14 low lounge daybeds for a 28-room boutique hospitality property in Ubud, Bali. Target site delivery is Q2 2027.</p>
            <p>Could you share your trade catalog and confirm availability for a workshop visit in Jepara next month?</p>
          </div>

          <div class="bg-surface-warm border border-border-subtle p-gutter-md flex flex-col gap-gutter-xs">
            <span class="text-label-mono uppercase text-on-surface-muted">INTERNAL NOTES</span>
            <textarea rows="2" placeholder="Add internal studio notes..." class="bg-surface border border-border-subtle p-gutter-sm text-body-sm">Assigned to Bima for timber quote and lead-time schedule.</textarea>
          </div>
        </div>

        <div class="border-t border-border-subtle pt-gutter-md flex flex-wrap gap-gutter-sm">
          <a href="mailto:nadia@kusumadesign.id" class="bg-accent text-on-accent px-gutter-lg py-gutter-sm font-label text-label-lg hover:bg-deep-olive-brown hover:text-on-dark">Reply via Email</a>
          <a href="#whatsapp" class="bg-deep-olive-brown text-on-dark px-gutter-lg py-gutter-sm font-label text-label-lg">Contact via WhatsApp</a>
          <button type="button" class="border border-border-subtle px-gutter-md py-gutter-sm font-label text-label-lg">Archive</button>
        </div>
      </div>
@endsection
