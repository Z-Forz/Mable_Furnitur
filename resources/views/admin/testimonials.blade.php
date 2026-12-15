@extends('layouts.admin')

@section('title', 'Testimonials — Z_Furnitur Admin')
@section('breadcrumb', 'Administration / Testimonials')
@section('page_title', 'Testimonials')
@section('main_class', 'p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg')

@section('content')
<div x-data="{
        items: [],
        search: '',
        statusFilter: 'ALL',
        init() {
            const store = window.zfAdmin.load();
            this.items = store.testimonials || [];
        },
        get filteredItems() {
            const q = this.search.trim().toLowerCase();
            return this.items.filter(item => {
                const matchStatus = this.statusFilter === 'ALL' || item.status === this.statusFilter;
                const matchQuery = !q ||
                    (item.client_name || '').toLowerCase().includes(q) ||
                    (item.company || '').toLowerCase().includes(q) ||
                    (item.position || '').toLowerCase().includes(q) ||
                    (item.content || '').toLowerCase().includes(q);
                return matchStatus && matchQuery;
            });
        },
        toggleStatus(id) {
            const store = window.zfAdmin.load();
            const idx = store.testimonials.findIndex(t => String(t.id) === String(id));
            if (idx === -1) return;
            store.testimonials[idx].status = store.testimonials[idx].status === 'ACTIVE' ? 'DRAFT' : 'ACTIVE';
            if (window.zfAdmin.save(store)) {
                this.items = store.testimonials;
                window.zfAdmin.toast('Testimonial status updated to ' + store.testimonials[idx].status + '.');
            }
        },
        askDelete(item) {
            window.zfAdmin.confirmDelete({
                title: 'Delete Testimonial',
                message: 'Delete testimonial from ' + item.client_name + ' (' + item.company + ')? This action cannot be undone.',
                onConfirm: () => {
                    const store = window.zfAdmin.load();
                    store.testimonials = store.testimonials.filter(t => String(t.id) !== String(item.id));
                    if (window.zfAdmin.save(store)) {
                        this.items = store.testimonials;
                        window.zfAdmin.toast('Testimonial deleted.');
                    }
                }
            });
        }
     }"
     class="flex flex-col gap-gutter-lg">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
        <div>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface">Testimonials</h1>
            <p class="text-body-md text-on-surface-muted mt-1">Manage client endorsements displayed on the website.</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}"
           class="bg-accent text-on-accent px-gutter-lg py-gutter-sm font-label text-label-lg inline-flex items-center gap-gutter-xs hover:bg-vintage-olive/90 transition-colors self-start sm:self-auto whitespace-nowrap">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">add</span>
            <span>Add Testimonial</span>
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-surface-warm border border-border-subtle p-gutter-md flex flex-col sm:flex-row gap-gutter-md">
        <div class="flex-1 flex items-center bg-surface border border-border-subtle px-gutter-sm py-gutter-xs">
            <span class="material-symbols-outlined text-body-md text-on-surface-muted mr-gutter-xs" aria-hidden="true">search</span>
            <input type="search"
                   x-model="search"
                   placeholder="Search client, company, or quote..."
                   aria-label="Search testimonials"
                   class="bg-transparent border-0 p-0 text-body-sm text-on-surface placeholder:text-on-surface-muted focus:outline-none w-full">
        </div>
        <select x-model="statusFilter" aria-label="Filter by status" class="bg-surface border border-border-subtle px-gutter-sm py-gutter-xs text-body-sm text-on-surface">
            <option value="ALL">All Statuses</option>
            <option value="ACTIVE">Active</option>
            <option value="DRAFT">Draft</option>
        </select>
    </div>

    <!-- Testimonials Table -->
    <div class="bg-surface-warm border border-border-subtle overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-border-subtle text-label-mono uppercase text-on-surface-muted bg-surface-sage">
                    <th class="p-gutter-md">Client</th>
                    <th class="p-gutter-md">Company</th>
                    <th class="p-gutter-md">Preview</th>
                    <th class="p-gutter-md">Status</th>
                    <th class="p-gutter-md text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-subtle text-body-sm">
                <template x-for="item in filteredItems" :key="item.id">
                    <tr class="hover:bg-surface">
                        <td class="p-gutter-md">
                            <p class="font-medium text-on-surface" x-text="item.client_name"></p>
                            <p class="text-on-surface-muted text-body-sm" x-text="item.position"></p>
                        </td>
                        <td class="p-gutter-md text-on-surface-muted" x-text="item.company"></td>
                        <td class="p-gutter-md text-on-surface-muted max-w-md truncate" x-text="'&ldquo;' + item.content + '&rdquo;'"></td>
                        <td class="p-gutter-md">
                            <button type="button"
                                    @click="toggleStatus(item.id)"
                                    title="Click to toggle Active / Draft"
                                    class="text-label-mono uppercase border px-gutter-xs py-0.5 transition-colors"
                                    :class="item.status === 'ACTIVE' ? 'bg-surface-lime text-on-surface border-border-subtle' : 'bg-surface text-on-surface-muted border-border-subtle'"
                                    x-text="item.status"></button>
                        </td>
                        <td class="p-gutter-md text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-gutter-md">
                                <a :href="'/admin/testimonials/' + item.id + '/edit'" class="text-label-mono uppercase text-on-surface hover:underline">Edit</a>
                                <button type="button" @click="askDelete(item)" class="text-label-mono uppercase text-error hover:underline">Delete</button>
                            </div>
                        </td>
                    </tr>
                </template>
                <tr x-show="filteredItems.length === 0" x-cloak>
                    <td colspan="5" class="p-gutter-xl text-center text-on-surface-muted">
                        <span x-show="items.length === 0">No testimonials yet. Click "Add Testimonial" to create one.</span>
                        <span x-show="items.length > 0">No testimonials match your search or filter.</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
