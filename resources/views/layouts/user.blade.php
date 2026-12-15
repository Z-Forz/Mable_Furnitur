<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Z_Furnitur — Bespoke Furniture & Architectural Craftsmanship')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Manrope:wght@600;700&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased selection:bg-accent selection:text-on-accent pb-24 lg:pb-0" x-data="{ mobileMenuOpen: false }">

@php
    $navItems = [
        ['route' => 'home', 'label' => 'Home', 'pattern' => 'home'],
        ['route' => 'about', 'label' => 'About', 'pattern' => 'about'],
        ['route' => 'services', 'label' => 'Services', 'pattern' => 'services'],
        ['route' => 'work', 'label' => 'Our Work', 'pattern' => 'work*'],
        ['route' => 'journal', 'label' => 'Journal', 'pattern' => 'journal*'],
        ['route' => 'contact', 'label' => 'Contact', 'pattern' => 'contact'],
    ];
@endphp

<div class="min-h-screen flex flex-col">
    <!-- Unified 3-Capsule Floating Pill Navigation -->
    <header class="fixed top-0 left-0 right-0 z-40 pointer-events-none px-gutter-lg lg:px-page-margin py-gutter-md">
        <div class="flex items-center justify-between gap-gutter-md">
            <!-- Left Brand Pill -->
            <a href="{{ route('home') }}" class="pointer-events-auto inline-flex items-center gap-gutter-sm rounded-full bg-deep-olive-brown border border-border-dark px-gutter-md py-gutter-xs shrink-0 hover:border-accent transition-colors">
                <span class="w-6 h-6 rounded-full bg-accent text-on-accent inline-flex items-center justify-center font-display text-label-mono font-bold" aria-hidden="true">Z</span>
                <span class="font-display text-label-lg text-on-dark tracking-tight uppercase">Z_Furnitur</span>
            </a>

            <!-- Center Navigation Pill -->
            <nav aria-label="Primary Navigation" class="pointer-events-auto hidden lg:flex items-center rounded-full bg-deep-olive-brown border border-border-dark p-1 gap-gutter-xs">
                @foreach($navItems as $item)
                    @php $isActive = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="inline-flex items-center justify-center rounded-full px-gutter-md py-gutter-xs font-label text-label-lg whitespace-nowrap transition-colors duration-state-change {{ $isActive ? 'bg-muted-charcoal text-on-dark font-medium' : 'text-on-dark-muted hover:text-on-dark' }}"
                       @if($isActive) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Right Utility / Menu Pill -->
            <div class="pointer-events-auto inline-flex items-center rounded-full bg-deep-olive-brown border border-border-dark p-1 gap-gutter-xs shrink-0">
                <div class="hidden lg:inline-flex items-center gap-1">
                    <div class="inline-flex items-center rounded-full bg-on-surface p-0.5" aria-label="Language selector">
                        <span class="rounded-full px-gutter-xs py-0.5 text-label-mono text-on-dark-muted">ID</span>
                        <span class="rounded-full bg-muted-charcoal text-on-dark px-gutter-xs py-0.5 text-label-mono">EN</span>
                    </div>
                    <a href="{{ route('contact') }}" aria-label="Contact Studio" class="w-7 h-7 rounded-full border border-border-dark text-on-dark-muted hover:text-on-dark hover:border-accent inline-flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-body-sm" aria-hidden="true">mail</span>
                    </a>
                </div>
                <button type="button" @click="mobileMenuOpen = true" aria-label="Toggle navigation menu" class="lg:hidden inline-flex items-center gap-gutter-xs rounded-full px-gutter-md py-gutter-xs text-on-dark font-label text-label-lg">
                    <span>Menu</span>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">menu</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer -->
    <div x-show="mobileMenuOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-deep-olive-brown text-on-dark z-50 p-gutter-xl flex flex-col justify-between md:hidden">
        <div class="flex items-center justify-between border-b border-border-dark pb-gutter-md">
            <span class="font-display text-headline-md">Z_Furnitur.</span>
            <button type="button" @click="mobileMenuOpen = false" aria-label="Close navigation menu" class="inline-flex items-center justify-center rounded-full border border-border-dark p-gutter-xs text-on-dark hover:border-accent">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <nav class="flex flex-col gap-gutter-md my-auto">
            @foreach($navItems as $item)
                @php $isActive = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   @click="mobileMenuOpen = false"
                   class="inline-flex items-center justify-between rounded-full px-gutter-lg py-gutter-sm font-headline text-headline-md {{ $isActive ? 'bg-accent text-on-accent' : 'border border-border-dark text-on-dark-muted hover:text-on-dark' }}"
                   @if($isActive) aria-current="page" @endif>
                    <span>{{ $item['label'] }}</span>
                    @if($isActive)
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_right_alt</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="text-label-mono text-on-dark-muted uppercase">Jepara, Central Java, Indonesia</div>
    </div>

    <!-- Main Content -->
    <main id="top" class="flex-1 min-w-0 flex flex-col">
        <div class="flex-1">
            @yield('content')
        </div>

        <!-- Global Editorial Footer -->
        <footer class="bg-deep-olive-brown text-on-dark border-t border-border-dark px-gutter-lg lg:px-page-margin pt-section-md pb-24 lg:pb-section-md">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-border-dark">
                <div class="md:col-span-4 flex flex-col gap-gutter-md">
                    <span class="font-display text-headline-md text-on-dark">Z_Furnitur.</span>
                    <p class="text-body-sm text-on-dark-muted max-w-xs">
                        Contemporary furniture design and manufacturing studio based in Jepara, Central Java, Indonesia.
                    </p>
                </div>
                <div class="md:col-span-2 flex flex-col gap-gutter-sm">
                    <span class="text-label-mono uppercase text-on-dark-muted mb-gutter-xs">Navigation</span>
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}" class="text-body-sm {{ request()->routeIs($item['pattern']) ? 'text-on-dark' : 'text-on-dark-muted hover:text-on-dark' }}">{{ $item['label'] }}</a>
                    @endforeach
                </div>
                <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                    <span class="text-label-mono uppercase text-on-dark-muted mb-gutter-xs">Services</span>
                    <a href="{{ route('services') }}" class="text-body-sm text-on-dark-muted hover:text-on-dark">Custom Furniture Design</a>
                    <a href="{{ route('services') }}" class="text-body-sm text-on-dark-muted hover:text-on-dark">Furniture Manufacturing</a>
                    <a href="{{ route('services') }}" class="text-body-sm text-on-dark-muted hover:text-on-dark">Interior Solutions</a>
                    <a href="{{ route('services') }}" class="text-body-sm text-on-dark-muted hover:text-on-dark">Project Collaboration</a>
                </div>
                <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                    <span class="text-label-mono uppercase text-on-dark-muted mb-gutter-xs">Studio</span>
                    <span class="text-body-sm text-on-dark-muted">Jl. Raya Tahunan, Jepara, Central Java, Indonesia</span>
                    <a href="mailto:studio@zfurnitur.id" class="text-body-sm text-on-dark hover:text-on-dark-muted">studio@zfurnitur.id</a>
                    <span class="text-body-sm text-on-dark-muted tabular-nums">+62 812 3456 7890</span>
                </div>
            </div>

            <div class="pt-gutter-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md">
                <span class="text-body-sm text-on-dark-muted">© 2026 Z_Furnitur. All rights reserved.</span>
                <div class="flex items-center gap-gutter-lg">
                    <a href="#privacy" class="text-body-sm text-on-dark-muted hover:text-on-dark">Privacy Policy</a>
                    <a href="#terms" class="text-body-sm text-on-dark-muted hover:text-on-dark">Terms of Service</a>
                    <a href="#top" aria-label="Back to top" class="inline-flex items-center justify-center w-9 h-9 bg-accent text-on-accent rounded-none hover:bg-surface hover:text-on-surface transition-colors">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_upward</span>
                    </a>
                </div>
            </div>
        </footer>
    </main>
</div>

<!-- Floating WhatsApp Contact Button -->
<a href="{{ route('contact') }}" aria-label="Contact Z_Furnitur on WhatsApp" class="fixed bottom-6 right-6 z-40 inline-flex items-center gap-gutter-sm bg-deep-olive-brown text-on-dark border border-accent px-gutter-md py-gutter-sm rounded-none hover:bg-accent hover:text-on-accent transition-colors duration-state-change">
    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">chat</span>
    <span class="text-label-mono uppercase hidden sm:inline">WhatsApp</span>
</a>

</body>
</html>
