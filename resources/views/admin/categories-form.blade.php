@extends('layouts.admin')

@php $isEdit = isset($id); @endphp
@section('title', ($isEdit ? 'Edit Category' : 'Add Category') . ' — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Categories / ' . ($isEdit ? 'Edit' : 'Create'))
@section('page_title', $isEdit ? 'Edit Category' : 'Add Category')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg max-w-3xl')

@section('content')
<div x-data="{
        editId: @js($id ?? null),
        notFound: false,
        slugEdited: false,
        form: {
            type: 'project',
            name: '',
            slug: '',
            description: ''
        },
        errors: {},
        init() {
            if (!this.editId) return;
            const store = window.zfAdmin.load();
            const found = (store.categories || []).find(c => String(c.id) === String(this.editId));
            if (!found) {
                this.notFound = true;
                return;
            }
            this.form = {
                type: found.type || 'project',
                name: found.name || '',
                slug: found.slug || '',
                description: found.description || ''
            };
            this.slugEdited = true;
        },
        slugify(val) {
            return (val || '').toLowerCase().trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        },
        onNameInput() {
            if (!this.slugEdited) {
                this.form.slug = this.slugify(this.form.name);
            }
        },
        validate(store) {
            this.errors = {};
            const name = this.form.name.trim();
            const slug = this.slugify(this.form.slug);
            this.form.slug = slug;
            if (!name) this.errors.name = 'Category name is required.';
            if (!slug) this.errors.slug = 'Slug is required.';
            if (!this.form.description.trim()) this.errors.description = 'Description is required.';

            const sameType = (store.categories || []).filter(c => c.type === this.form.type && String(c.id) !== String(this.editId || ''));
            if (name && sameType.some(c => c.name.toLowerCase() === name.toLowerCase())) {
                this.errors.name = 'Category name must be unique for ' + this.form.type + ' categories.';
            }
            if (slug && sameType.some(c => c.slug.toLowerCase() === slug.toLowerCase())) {
                this.errors.slug = 'Slug must be unique for ' + this.form.type + ' categories.';
            }
            return Object.keys(this.errors).length === 0;
        },
        save() {
            const store = window.zfAdmin.load();
            if (!this.validate(store)) return;
            if (this.editId) {
                const idx = store.categories.findIndex(c => String(c.id) === String(this.editId));
                if (idx === -1) {
                    this.notFound = true;
                    return;
                }
                store.categories[idx] = { id: String(this.editId), ...this.form, name: this.form.name.trim() };
            } else {
                const nextId = 'cat-' + Date.now();
                store.categories.push({ id: nextId, ...this.form, name: this.form.name.trim() });
            }
            if (window.zfAdmin.save(store)) {
                window.zfAdmin.toast(this.editId ? 'Category updated.' : 'Category added.', 'success', true);
                window.location.href = '{{ route('admin.categories') }}';
            }
        }
     }"
     class="flex flex-col gap-gutter-lg">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
        <div>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface" x-text="editId ? 'Edit Category' : 'Add Category'"></h1>
            <p class="text-body-md text-on-surface-muted mt-1">Category name, unique slug, and taxonomy type.</p>
        </div>
        <a href="{{ route('admin.categories') }}"
           class="border border-border-subtle bg-surface px-gutter-md py-gutter-xs font-label text-label-lg text-on-surface inline-flex items-center gap-gutter-xs hover:border-deep-olive-brown self-start sm:self-auto whitespace-nowrap">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Not Found State -->
    <div x-show="notFound" x-cloak class="bg-surface-warm border border-border-subtle p-gutter-xl flex flex-col gap-gutter-md">
        <p class="text-body-md text-error font-medium">Category not found.</p>
        <p class="text-body-sm text-on-surface-muted">The requested category ID does not exist or has been deleted.</p>
        <div>
            <a href="{{ route('admin.categories') }}" class="bg-deep-olive-brown text-on-dark px-gutter-md py-gutter-xs text-label-lg inline-block">Back to Categories</a>
        </div>
    </div>

    <!-- Form -->
    <form x-show="!notFound" @submit.prevent="save()" class="bg-surface-warm border border-border-subtle p-gutter-lg flex flex-col gap-gutter-md" novalidate>
        <span class="text-label-mono uppercase text-on-surface-muted">CATEGORY DETAILS</span>

        <div class="flex flex-col gap-gutter-xs max-w-xs">
            <label for="type" class="text-label-lg text-on-surface">Category Type</label>
            <select id="type" x-model="form.type" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                <option value="project">Project Category</option>
                <option value="journal">Journal Category</option>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <label for="name" class="text-label-lg text-on-surface">Category Name</label>
                <input id="name" type="text" x-model="form.name" @input="onNameInput()" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                <p x-show="errors.name" x-text="errors.name" class="text-body-sm text-error"></p>
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <label for="slug" class="text-label-lg text-on-surface">Slug</label>
                <input id="slug" type="text" x-model="form.slug" @input="slugEdited = true" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-md text-on-surface font-mono">
                <p x-show="errors.slug" x-text="errors.slug" class="text-body-sm text-error"></p>
            </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="description" class="text-label-lg text-on-surface">Description</label>
            <textarea id="description" rows="3" x-model="form.description" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-md text-on-surface"></textarea>
            <p x-show="errors.description" x-text="errors.description" class="text-body-sm text-error"></p>
        </div>

        <div class="flex items-center justify-end gap-gutter-sm border-t border-border-subtle pt-gutter-md mt-gutter-sm">
            <a href="{{ route('admin.categories') }}" class="border border-border-subtle bg-surface px-gutter-lg py-gutter-xs text-label-lg text-on-surface hover:border-deep-olive-brown">Batal</a>
            <button type="submit" class="bg-accent text-on-accent px-gutter-lg py-gutter-xs text-label-lg hover:bg-vintage-olive/90">Simpan</button>
        </div>
    </form>
</div>
@endsection
