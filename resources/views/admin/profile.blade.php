@extends('layouts.admin')

@section('title', 'Admin Profile — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Profile')
@section('page_title', 'Admin Profile')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl max-w-5xl')

@section('content')
<section class="lg:col-span-7 bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md">
        <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">ACCOUNT INFORMATION</span>
        <div class="flex items-center gap-gutter-md">
          <div class="w-16 h-16 bg-deep-olive-brown text-on-dark flex items-center justify-center font-display text-headline-md">BS</div>
          <div>
            <span class="font-headline text-headline-sm text-on-surface block">Bima Santoso</span>
            <span class="text-body-sm text-on-surface-muted">Lead Administrator · Jepara Studio</span>
          </div>
        </div>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Full Name</span><input type="text" value="Bima Santoso" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Email Address</span><input type="email" value="bima@zfurnitur.id" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Username</span><input type="text" value="bima_admin" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
      </section>

      <section class="lg:col-span-5 bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md self-start">
        <span class="text-label-mono uppercase text-on-surface-muted border-b border-border-subtle pb-gutter-xs">CHANGE PASSWORD</span>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Current Password</span><input type="password" value="••••••••••••" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">New Password</span><input type="password" placeholder="Minimum 12 characters" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="text-label-lg">Confirm New Password</span><input type="password" placeholder="Repeat new password" class="bg-surface border border-border-subtle px-gutter-md py-gutter-sm"></label>
      </section>
@endsection
