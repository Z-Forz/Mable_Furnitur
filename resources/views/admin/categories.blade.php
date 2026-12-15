@extends('layouts.admin')

@section('title', 'Categories — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Categories')
@section('page_title', 'Categories')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg')

@section('content')
<div x-data="{
        categories: [],
        projects: [],
        journal: [],
        search: '',
        typeFilter: 'ALL',
        init() {
            const store = window.zfAdmin.load();
            this.categories = store.categories || [];
            this.projects = store.projects || [];
            this.journal = store.journal || [];
        },
        usageCount(cat) {
            if (cat.type === 'project') {
                return this.projects.filter(p => String(p.category_id) === String(cat.id)).length;
            }
            return this.journal.filter(j => String(j.category_id) === String(cat.id)).length;
        },
        filteredByType(type) {
            const q = this.search.trim().toLowerCase();
            return this.categories.filter(c => {
                if (c.type !== type) return false;
                if (!q) return true;
                return (c.name || '').toLowerCase().includes(q) ||
                       (c.slug || '').toLowerCase().includes(q) ||
                       (c.description || '').toLowerCase().includes(q);
            });
        },
        askDelete(cat) {
            const count = this.usageCount(cat);
            if (count > 0) {
                const label = cat.type === 'project' ? 'project(s)' : 'article(s)';
                window.zfAdmin.toast('Cannot delete ' + cat.name + ': still used by ' + count + ' ' + label + '.', 'error');
                return;
            }
            window.zfAdmin.confirmDelete({
                title: 'Delete Category',
                message: 'Delete ' + cat.type + ' category ' + cat.name + '? This action cannot be undone.',
                onConfirm: () => {
                    const store = window.zfAdmin.load();
                    store.categories = store.categories.filter(c => String(c.id) !== String(cat.id));
                    if (window.zfAdmin.save(store)) {
                        this.categories = store.categories;
                        window.zfAdmin.toast('Category deleted.');
                    }
                }
            });
        }
     }"
     class="flex flex-col gap-gutter-lg">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
        <div>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface">Categories</h1>
            <p class="text-body-md text-on-surface-muted mt-1">Organize project and journal taxonomies.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}"
           class="bg-accent text-on-accent px-gutter-lg py-gutter-sm font-label text-label-lg inline-flex items-center gap-gutter-xs hover:bg-vintage-olive/90 transition-colors self-start sm:self-auto whitespace-nowrap">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">add</span>
            <span>Add Category</span>
        </a>
    </div>

    <!-- Search & Type Filter -->
    <div class="bg-surface-warm border border-border-subtle p-gutter-md flex flex-col sm:flex-row gap-gutter-md">
        <div class="flex-1 flex items-center bg-surface border border-border-subtle px-gutter-sm py-gutter-xs">
            <span class="material-symbols-outlined text-body-md text-on-surface-muted mr-gutter-xs" aria-hidden="true">search</span>
            <input type="search"
                   x-model="search"
                   placeholder="Search category name, slug, or description..."
                   aria-label="Search categories"
                   class="bg-transparent border-0 p-0 text-body-sm text-on-surface placeholder:text-on-surface-muted focus:outline-none w-full">
        </div>
        <select x-model="typeFilter" aria-label="Filter by category type" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-sm text-on-surface">
            <option value="ALL">All Types</option>
            <option value="project">Project Categories</option>
            <option value="journal">Journal Categories</option>
        </select>
    </div>

    <!-- Project Categories -->
    <div x-show="typeFilter === 'ALL' || typeFilter === 'project'" class="bg-surface-warm border border-border-subtle">
        <div class="px-gutter-lg py-gutter-md border-b border-border-subtle bg-surface-sage flex items-center justify-between">
            <h2 class="font-headline text-headline-sm text-on-surface">Project Categories</h2>
            <span class="text-label-mono uppercase text-on-surface-muted" x-text="filteredByType('project').length + ' CATEGORIES'"></span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-border-subtle text-label-mono uppercase text-on-surface-muted">
                        <th class="p-gutter-md">Category Name</th>
                        <th class="p-gutter-md">Slug</th>
                        <th class="p-gutter-md">Description</th>
                        <th class="p-gutter-md">Items</th>
                        <th class="p-gutter-md text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle text-body-sm">
                    <template x-for="cat in filteredByType('project')" :key="cat.id">
                        <tr class="hover:bg-surface">
                            <td class="p-gutter-md font-medium text-on-surface" x-text="cat.name"></td>
                            <td class="p-gutter-md text-label-mono text-on-surface-muted" x-text="cat.slug"></td>
                            <td class="p-gutter-md text-on-surface-muted" x-text="cat.description"></td>
                            <td class="p-gutter-md text-on-surface" x-text="usageCount(cat)"></td>
                            <td class="p-gutter-md text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-gutter-md">
                                    <a :href="'/admin/categories/' + cat.id + '/edit'" class="text-label-mono uppercase text-on-surface hover:underline">Edit</a>
                                    <button type="button" @click="askDelete(cat)" class="text-label-mono uppercase text-error hover:underline">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredByType('project').length === 0" x-cloak>
                        <td colspan="5" class="p-gutter-lg text-center text-on-surface-muted">No project categories found.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Journal Categories -->
    <div x-show="typeFilter === 'ALL' || typeFilter === 'journal'" class="bg-surface-warm border border-border-subtle">
        <div class="px-gutter-lg py-gutter-md border-b border-border-subtle bg-surface-sage flex items-center justify-between">
            <h2 class="font-headline text-headline-sm text-on-surface">Journal Categories</h2>
            <span class="text-label-mono uppercase text-on-surface-muted" x-text="filteredByType('journal').length + ' CATEGORIES'"></span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-border-subtle text-label-mono uppercase text-on-surface-muted">
                        <th class="p-gutter-md">Category Name</th>
                        <th class="p-gutter-md">Slug</th>
                        <th class="p-gutter-md">Description</th>
                        <th class="p-gutter-md">Items</th>
                        <th class="p-gutter-md text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle text-body-sm">
                    <template x-for="cat in filteredByType('journal')" :key="cat.id">
                        <tr class="hover:bg-surface">
                            <td class="p-gutter-md font-medium text-on-surface" x-text="cat.name"></td>
                            <td class="p-gutter-md text-label-mono text-on-surface-muted" x-text="cat.slug"></td>
                            <td class="p-gutter-md text-on-surface-muted" x-text="cat.description"></td>
                            <td class="p-gutter-md text-on-surface" x-text="usageCount(cat)"></td>
                            <td class="p-gutter-md text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-gutter-md">
                                    <a :href="'/admin/categories/' + cat.id + '/edit'" class="text-label-mono uppercase text-on-surface hover:underline">Edit</a>
                                    <button type="button" @click="askDelete(cat)" class="text-label-mono uppercase text-error hover:underline">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredByType('journal').length === 0" x-cloak>
                        <td colspan="5" class="p-gutter-lg text-center text-on-surface-muted">No journal categories found.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
