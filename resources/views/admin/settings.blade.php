@extends('layouts.admin')

@section('title', 'Website Settings — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Settings')
@section('page_title', 'Website Settings')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-xl max-w-5xl')

@section('content')
<!-- General & Brand -->
      <section class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
        <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">GENERAL &amp; COMPANY INFORMATION</span>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
          <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Website Name</span><input type="text" value="Z_Furnitur" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
          <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Default Language</span><select class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"><option>English (EN)</option><option>Indonesian (ID)</option></select></label>
        </div>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Company Address</span><input type="text" value="Jl. Raya Tahunan No. 48, Jepara, Central Java, Indonesia" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
      </section>

      <!-- Contact & Social -->
      <section class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
        <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">CONTACT &amp; SOCIAL MEDIA</span>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
          <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Email</span><input type="email" value="studio@zfurnitur.id" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
          <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">WhatsApp Number</span><input type="tel" value="+62 812 3456 7890" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
          <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Business Hours</span><input type="text" value="Mon–Sat, 08:30–17:00 WIB" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
          <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Instagram</span><input type="text" value="@zfurnitur.jepara" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
          <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">LinkedIn</span><input type="text" value="linkedin.com/company/zfurnitur" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
          <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">YouTube</span><input type="text" value="youtube.com/@zfurnitur" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
        </div>
      </section>

      <!-- Homepage & SEO -->
      <section class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
        <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">HOMEPAGE, FOOTER &amp; SEO SETTINGS</span>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Hero Headline</span><input type="text" value="Furniture for a Better Tomorrow." class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Copyright Text</span><input type="text" value="© 2026 Z_Furnitur. All rights reserved." class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Default Meta Title</span><input type="text" value="Z_Furnitur — Bespoke Teak Furniture Studio, Jepara" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
      </section>
@endsection
