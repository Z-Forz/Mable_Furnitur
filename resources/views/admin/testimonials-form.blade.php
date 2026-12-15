@extends('layouts.admin')

@php $isEdit = isset($id); @endphp
@section('title', ($isEdit ? 'Edit Testimonial' : 'Add Testimonial') . ' — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Testimonials / ' . ($isEdit ? 'Edit' : 'Create'))
@section('page_title', $isEdit ? 'Edit Testimonial' : 'Add Testimonial')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg max-w-3xl')

@section('content')
<div x-data="{
        editId: @js($id ?? null),
        notFound: false,
        form: {
            client_name: '',
            position: '',
            company: '',
            content: '',
            status: 'ACTIVE'
        },
        errors: {},
        init() {
            if (!this.editId) return;
            const store = window.zfAdmin.load();
            const found = (store.testimonials || []).find(t => String(t.id) === String(this.editId));
            if (!found) {
                this.notFound = true;
                return;
            }
            this.form = {
                client_name: found.client_name || '',
                position: found.position || '',
                company: found.company || '',
                content: found.content || '',
                status: found.status || 'ACTIVE'
            };
        },
        validate() {
            this.errors = {};
            if (!this.form.client_name.trim()) this.errors.client_name = 'Client name is required.';
            if (!this.form.position.trim()) this.errors.position = 'Position is required.';
            if (!this.form.company.trim()) this.errors.company = 'Company is required.';
            if (!this.form.content.trim()) this.errors.content = 'Testimonial content is required.';
            return Object.keys(this.errors).length === 0;
        },
        save() {
            if (!this.validate()) return;
            const store = window.zfAdmin.load();
            if (this.editId) {
                const idx = store.testimonials.findIndex(t => String(t.id) === String(this.editId));
                if (idx === -1) {
                    this.notFound = true;
                    return;
                }
                store.testimonials[idx] = { id: String(this.editId), ...this.form };
            } else {
                const nextId = String(Date.now());
                store.testimonials.unshift({ id: nextId, ...this.form });
            }
            if (window.zfAdmin.save(store)) {
                window.zfAdmin.toast(this.editId ? 'Testimonial updated.' : 'Testimonial added.', 'success', true);
                window.location.href = '{{ route('admin.testimonials') }}';
            }
        }
     }"
     class="flex flex-col gap-gutter-lg">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
        <div>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface" x-text="editId ? 'Edit Testimonial' : 'Add Testimonial'"></h1>
            <p class="text-body-md text-on-surface-muted mt-1">Client quote, role, and publication status.</p>
        </div>
        <a href="{{ route('admin.testimonials') }}"
           class="border border-border-subtle bg-surface px-gutter-md py-gutter-xs font-label text-label-lg text-on-surface inline-flex items-center gap-gutter-xs hover:border-deep-olive-brown self-start sm:self-auto whitespace-nowrap">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Not Found State -->
    <div x-show="notFound" x-cloak class="bg-surface-warm border border-border-subtle p-gutter-xl flex flex-col gap-gutter-md">
        <p class="text-body-md text-error font-medium">Testimonial not found.</p>
        <p class="text-body-sm text-on-surface-muted">The requested testimonial ID does not exist or has been deleted.</p>
        <div>
            <a href="{{ route('admin.testimonials') }}" class="bg-deep-olive-brown text-on-dark px-gutter-md py-gutter-xs text-label-lg inline-block">Back to Testimonials</a>
        </div>
    </div>

    <!-- Form -->
    <form x-show="!notFound" @submit.prevent="save()" class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md" novalidate>
        <span class="text-label-mono uppercase text-on-surface-muted">TESTIMONIAL DETAILS</span>

        <div class="flex flex-col gap-gutter-xs">
            <label for="client_name" class="text-label-lg text-on-surface">Client Name</label>
            <input id="client_name" type="text" x-model="form.client_name" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-md text-on-surface">
            <p x-show="errors.client_name" x-text="errors.client_name" class="text-body-sm text-error"></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <label for="position" class="text-label-lg text-on-surface">Position</label>
                <input id="position" type="text" x-model="form.position" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                <p x-show="errors.position" x-text="errors.position" class="text-body-sm text-error"></p>
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <label for="company" class="text-label-lg text-on-surface">Company</label>
                <input id="company" type="text" x-model="form.company" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                <p x-show="errors.company" x-text="errors.company" class="text-body-sm text-error"></p>
            </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="content" class="text-label-lg text-on-surface">Testimonial Content</label>
            <textarea id="content" rows="4" x-model="form.content" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-md text-on-surface"></textarea>
            <p x-show="errors.content" x-text="errors.content" class="text-body-sm text-error"></p>
        </div>

        <div class="flex flex-col gap-gutter-xs max-w-xs">
            <label for="status" class="text-label-lg text-on-surface">Status</label>
            <select id="status" x-model="form.status" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                <option value="ACTIVE">ACTIVE</option>
                <option value="DRAFT">DRAFT</option>
            </select>
        </div>

        <div class="flex items-center justify-end gap-gutter-sm border-t border-border-subtle pt-gutter-md mt-gutter-sm">
            <a href="{{ route('admin.testimonials') }}" class="border border-border-subtle bg-surface px-gutter-lg py-gutter-xs text-label-lg text-on-surface hover:border-deep-olive-brown">Batal</a>
            <button type="submit" class="bg-accent text-on-accent px-gutter-lg py-gutter-xs text-label-lg hover:bg-vintage-olive/90">Simpan</button>
        </div>
    </form>
</div>
@endsection
