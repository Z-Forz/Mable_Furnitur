<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Z_Furnitur')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Manrope:wght@600;700&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface antialiased selection:bg-accent selection:text-on-accent"
      x-data="{
          adminMenuOpen: false,
          toastMessage: '',
          toastVisible: false,
          showToast(msg) {
              this.toastMessage = msg;
              this.toastVisible = true;
              setTimeout(() => { this.toastVisible = false; }, 3000);
          }
      }"
      @toast.window="showToast($event.detail)">

<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Admin Sidebar -->
    <aside class="hidden lg:block lg:w-[240px] lg:shrink-0 bg-deep-olive-brown text-on-dark border-r border-border-dark">
        <div class="sticky top-0 flex flex-col justify-between min-h-screen p-gutter-lg">
            <div class="flex flex-col gap-gutter-lg">
                <div class="border-b border-border-dark pb-gutter-md">
                    <a href="{{ route('admin.dashboard') }}" class="font-display text-headline-md text-on-dark tracking-tight block">Z_Furnitur.</a>
                    <span class="text-label-mono uppercase text-accent block mt-gutter-xs">ADMINISTRATION</span>
                </div>

                <nav aria-label="Admin Navigation" class="flex flex-col gap-gutter-lg">
                    <div>
                        <span class="text-label-mono uppercase text-on-dark-muted block mb-gutter-xs px-gutter-sm">OVERVIEW</span>
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.dashboard') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">dashboard</span>
                            <span>Dashboard</span>
                        </a>
                    </div>

                    <div>
                        <span class="text-label-mono uppercase text-on-dark-muted block mb-gutter-xs px-gutter-sm">CONTENT MANAGEMENT</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <a href="{{ route('admin.projects') }}"
                               class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.projects*') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">architecture</span>
                                <span>Projects</span>
                            </a>
                            <a href="{{ route('admin.services') }}"
                               class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.services') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">design_services</span>
                                <span>Services</span>
                            </a>
                            <a href="{{ route('admin.journal') }}"
                               class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.journal') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">article</span>
                                <span>Journal / Articles</span>
                            </a>
                            <a href="{{ route('admin.categories') }}"
                               class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.categories') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">category</span>
                                <span>Categories</span>
                            </a>
                            <a href="{{ route('admin.testimonials') }}"
                               class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.testimonials') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">format_quote</span>
                                <span>Testimonials</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <span class="text-label-mono uppercase text-on-dark-muted block mb-gutter-xs px-gutter-sm">COMMUNICATION</span>
                        <a href="{{ route('admin.messages') }}"
                           class="flex items-center justify-between px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.messages') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                            <span class="flex items-center gap-gutter-sm">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">mail</span>
                                <span>Messages</span>
                            </span>
                            <span class="px-gutter-xs text-label-mono {{ request()->routeIs('admin.messages') ? 'bg-deep-olive-brown text-on-dark' : 'bg-accent text-on-accent' }}">4</span>
                        </a>
                    </div>

                    <div>
                        <span class="text-label-mono uppercase text-on-dark-muted block mb-gutter-xs px-gutter-sm">ASSETS</span>
                        <a href="{{ route('admin.media') }}"
                           class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.media') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">photo_library</span>
                            <span>Media Library</span>
                        </a>
                    </div>

                    <div>
                        <span class="text-label-mono uppercase text-on-dark-muted block mb-gutter-xs px-gutter-sm">CONFIGURATION</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <a href="{{ route('admin.settings') }}"
                               class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.settings') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">settings</span>
                                <span>Website Settings</span>
                            </a>
                            <a href="{{ route('admin.profile') }}"
                               class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-label-lg {{ request()->routeIs('admin.profile') ? 'bg-accent text-on-accent font-medium' : 'text-on-dark-muted hover:text-on-dark' }}">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">person</span>
                                <span>Admin Profile</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="border-t border-border-dark pt-gutter-md">
                <a href="{{ route('admin.logout') }}" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-on-dark-muted hover:text-on-dark text-label-lg">
                    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">logout</span>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- Mobile Drawer -->
    <div x-show="adminMenuOpen"
         x-cloak
         class="fixed inset-0 bg-deep-olive-brown text-on-dark z-50 p-gutter-xl flex flex-col justify-between lg:hidden overflow-y-auto">
        <div class="flex items-center justify-between border-b border-border-dark pb-gutter-md">
            <div>
                <span class="font-display text-headline-md">Z_Furnitur.</span>
                <span class="text-label-mono uppercase text-accent block">ADMINISTRATION</span>
            </div>
            <button type="button" @click="adminMenuOpen = false" aria-label="Close navigation menu" class="p-gutter-xs text-on-dark">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <nav class="flex flex-col gap-gutter-md my-gutter-lg">
            <a href="{{ route('admin.dashboard') }}" class="font-display text-headline-md {{ request()->routeIs('admin.dashboard') ? 'text-accent' : 'text-on-dark' }}">Dashboard</a>
            <a href="{{ route('admin.projects') }}" class="font-display text-headline-md {{ request()->routeIs('admin.projects*') ? 'text-accent' : 'text-on-dark' }}">Projects</a>
            <a href="{{ route('admin.services') }}" class="font-display text-headline-md {{ request()->routeIs('admin.services') ? 'text-accent' : 'text-on-dark' }}">Services</a>
            <a href="{{ route('admin.journal') }}" class="font-display text-headline-md {{ request()->routeIs('admin.journal') ? 'text-accent' : 'text-on-dark' }}">Journal / Articles</a>
            <a href="{{ route('admin.categories') }}" class="font-display text-headline-md {{ request()->routeIs('admin.categories') ? 'text-accent' : 'text-on-dark' }}">Categories</a>
            <a href="{{ route('admin.testimonials') }}" class="font-display text-headline-md {{ request()->routeIs('admin.testimonials') ? 'text-accent' : 'text-on-dark' }}">Testimonials</a>
            <a href="{{ route('admin.messages') }}" class="font-display text-headline-md {{ request()->routeIs('admin.messages') ? 'text-accent' : 'text-on-dark' }}">Messages (4)</a>
            <a href="{{ route('admin.media') }}" class="font-display text-headline-md {{ request()->routeIs('admin.media') ? 'text-accent' : 'text-on-dark' }}">Media Library</a>
            <a href="{{ route('admin.settings') }}" class="font-display text-headline-md {{ request()->routeIs('admin.settings') ? 'text-accent' : 'text-on-dark' }}">Website Settings</a>
            <a href="{{ route('admin.profile') }}" class="font-display text-headline-md {{ request()->routeIs('admin.profile') ? 'text-accent' : 'text-on-dark' }}">Admin Profile</a>
        </nav>
        <a href="{{ route('admin.logout') }}" class="text-label-mono uppercase text-on-dark-muted border-t border-border-dark pt-gutter-md">Logout to Public Site</a>
    </div>

    <!-- Main Column -->
    <div class="flex-1 min-w-0 flex flex-col">
        <!-- Topbar -->
        <header class="bg-surface-warm border-b border-border-subtle px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md sticky top-0 z-30">
            <div class="flex items-center gap-gutter-md min-w-0">
                <button type="button" @click="adminMenuOpen = true" aria-label="Open menu" class="lg:hidden p-gutter-xs text-on-surface border border-border-subtle shrink-0">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="min-w-0">
                    <span class="text-label-mono uppercase text-on-surface-muted block">@yield('breadcrumb', 'Administration')</span>
                    <span class="font-display text-headline-sm text-on-surface">@yield('page_title', 'Dashboard')</span>
                </div>
            </div>

            <div class="flex items-center gap-gutter-md shrink-0">
                <div class="hidden lg:flex items-center bg-surface border border-border-subtle px-gutter-sm py-gutter-xs w-64">
                    <span class="material-symbols-outlined text-body-md text-on-surface-muted mr-gutter-xs" aria-hidden="true">search</span>
                    <input type="search" placeholder="Search CMS..." aria-label="Search CMS" class="bg-transparent border-0 p-0 text-body-sm text-on-surface placeholder:text-on-surface-muted focus:outline-none w-full">
                </div>
                <a href="{{ route('admin.messages') }}" aria-label="Unread notifications" class="relative p-gutter-xs border border-border-subtle bg-surface hover:border-deep-olive-brown">
                    <span class="material-symbols-outlined text-body-lg text-on-surface" aria-hidden="true">notifications</span>
                    <span class="w-2 h-2 bg-accent absolute top-1 right-1"></span>
                </a>
                <a href="{{ route('admin.profile') }}" class="flex items-center gap-gutter-sm border border-border-subtle bg-surface px-gutter-sm py-gutter-xs hover:border-deep-olive-brown whitespace-nowrap">
                    <span class="w-7 h-7 bg-deep-olive-brown text-on-dark flex items-center justify-center text-label-mono shrink-0">BS</span>
                    <span class="hidden sm:inline text-label-lg text-on-surface whitespace-nowrap">Bima Santoso</span>
                    <span class="material-symbols-outlined text-body-md text-on-surface-muted hidden sm:inline" aria-hidden="true">expand_more</span>
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="@yield('main_class', 'flex-1 p-gutter-lg lg:p-gutter-xl')">
            @yield('content')
        </main>
    </div>
</div>

<!-- Toast Notification -->
<div x-data="{ visible: false, message: '', type: 'success', timer: null }"
     @zf-toast.window="message = $event.detail.message; type = $event.detail.type || 'success'; visible = true; clearTimeout(timer); timer = setTimeout(() => visible = false, 3200)"
     x-init="const pending = sessionStorage.getItem('zf_pending_toast'); if (pending) { sessionStorage.removeItem('zf_pending_toast'); const p = JSON.parse(pending); $dispatch('zf-toast', p); }"
     x-show="visible"
     x-cloak
     x-transition
     class="fixed bottom-6 right-6 z-50 bg-deep-olive-brown text-on-dark border px-gutter-lg py-gutter-md flex items-center gap-gutter-sm"
     :class="type === 'error' ? 'border-error' : 'border-accent'">
    <span class="material-symbols-outlined text-body-lg" :class="type === 'error' ? 'text-error' : 'text-accent'" x-text="type === 'error' ? 'error' : 'check_circle'"></span>
    <span class="text-body-sm" x-text="message"></span>
</div>

<!-- Reusable Delete Confirmation Modal -->
<div x-data="{ open: false, title: 'Confirm Delete', message: 'Are you sure you want to delete this item?', onConfirm: null }"
     @zf-confirm-delete.window="title = $event.detail.title || 'Confirm Delete'; message = $event.detail.message || 'Are you sure?'; onConfirm = $event.detail.onConfirm; open = true"
     x-show="open"
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center bg-on-surface/50 p-gutter-lg">
    <div @click.away="open = false" class="bg-surface border border-border-subtle w-full max-w-md p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex items-start justify-between gap-gutter-md">
            <div>
                <span class="text-label-mono uppercase text-error block mb-gutter-xs">CONFIRMATION</span>
                <h3 class="font-headline text-headline-md text-on-surface" x-text="title"></h3>
            </div>
            <button type="button" @click="open = false" class="text-on-surface-muted hover:text-on-surface">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <p class="text-body-md text-on-surface-muted" x-text="message"></p>
        <div class="flex items-center justify-end gap-gutter-sm border-t border-border-subtle pt-gutter-md">
            <button type="button" @click="open = false" class="border border-border-subtle px-gutter-md py-gutter-xs text-label-lg text-on-surface hover:border-deep-olive-brown">Cancel</button>
            <button type="button" @click="if (typeof onConfirm === 'function') onConfirm(); open = false" class="bg-error text-on-error px-gutter-md py-gutter-xs text-label-lg hover:opacity-90">Delete</button>
        </div>
    </div>
</div>

<script>
window.zfAdmin = {
    STORAGE_KEY: 'zf_admin_demo_v1',
    DEFAULT_DATA: {
        testimonials: [
            { id: '1', client_name: 'Raden Pratama', position: 'Principal Architect', company: 'Studio Tanah', content: 'Z_Furnitur translated our architectural drawings into solid teak pieces with remarkable precision.', status: 'ACTIVE' },
            { id: '2', client_name: 'Clara Wijaya', position: 'Creative Director', company: 'Lombok Retreat', content: 'Forty-two custom teak daybeds arrived ready for installation with consistent joinery across every unit.', status: 'DRAFT' }
        ],
        categories: [
            { id: 'cat-p1', type: 'project', name: 'Residential', slug: 'residential', description: 'Private homes and villas' },
            { id: 'cat-p2', type: 'project', name: 'Hospitality', slug: 'hospitality', description: 'Hotels, resorts, and dining venues' },
            { id: 'cat-p3', type: 'project', name: 'Commercial', slug: 'commercial', description: 'Studios, offices, and flagship retail' },
            { id: 'cat-p4', type: 'project', name: 'Custom Furniture', slug: 'custom-furniture', description: 'Limited edition and bespoke pieces' },
            { id: 'cat-j1', type: 'journal', name: 'Materials', slug: 'materials', description: 'Timber, stone, and upholstery studies' },
            { id: 'cat-j2', type: 'journal', name: 'Craftsmanship', slug: 'craftsmanship', description: 'Jepara joinery and workshop notes' },
            { id: 'cat-j3', type: 'journal', name: 'Sustainability', slug: 'sustainability', description: 'Responsible forestry and milling' }
        ],
        projects: [
            { id: '1', title: 'The Organic Residence', category_id: 'cat-p1', year: '2026', status: 'PUBLISHED' },
            { id: '2', title: 'Alila Ubud Pavilion', category_id: 'cat-p2', year: '2026', status: 'PUBLISHED' }
        ],
        journal: [
            { id: '1', title: 'Selecting Kiln-Dried Teak for Tropical Architecture', category_id: 'cat-j1', status: 'PUBLISHED' },
            { id: '2', title: 'Inside Jepara\'s Mortise-and-Tenon Tradition', category_id: 'cat-j2', status: 'PUBLISHED' }
        ]
    },
    load() {
        try {
            const raw = localStorage.getItem(this.STORAGE_KEY);
            if (!raw) {
                const seed = JSON.parse(JSON.stringify(this.DEFAULT_DATA));
                this.save(seed);
                return seed;
            }
            const parsed = JSON.parse(raw);
            for (const k of Object.keys(this.DEFAULT_DATA)) {
                if (!Array.isArray(parsed[k])) parsed[k] = JSON.parse(JSON.stringify(this.DEFAULT_DATA[k]));
            }
            return parsed;
        } catch (e) {
            return JSON.parse(JSON.stringify(this.DEFAULT_DATA));
        }
    },
    save(data) {
        try {
            localStorage.setItem(this.STORAGE_KEY, JSON.stringify(data));
            return true;
        } catch (e) {
            this.toast('Storage full: unable to save changes to localStorage.', 'error');
            return false;
        }
    },
    toast(message, type = 'success', persist = false) {
        if (persist) {
            sessionStorage.setItem('zf_pending_toast', JSON.stringify({ message, type }));
        } else {
            window.dispatchEvent(new CustomEvent('zf-toast', { detail: { message, type } }));
        }
    },
    confirmDelete(detail) {
        window.dispatchEvent(new CustomEvent('zf-confirm-delete', { detail }));
    }
};
</script>

</body>
</html>
