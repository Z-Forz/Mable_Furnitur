<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Z_Furnitur</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Manrope:wght@600;700&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-deep-olive-brown text-on-dark min-h-screen flex items-center justify-center p-gutter-lg antialiased">
    <div class="w-full max-w-md bg-surface text-on-surface border border-border-subtle p-gutter-xl">
        <div class="border-b border-border-subtle pb-gutter-md mb-gutter-lg">
            <span class="font-display text-headline-md text-on-surface block">Z_Furnitur.</span>
            <span class="text-label-mono uppercase text-on-surface-muted block mt-gutter-xs">Administration Portal</span>
        </div>

        @if(session('error'))
            <div class="bg-error text-on-error px-gutter-md py-gutter-sm text-body-sm mb-gutter-md">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <div>
                <label for="username" class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">Username</label>
                <input type="text" id="username" name="username" required autofocus
                       placeholder="zforz"
                       class="w-full bg-surface-warm border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:outline-none focus:border-deep-olive-brown">
            </div>

            <div>
                <label for="password" class="text-label-mono uppercase text-on-surface-muted block mb-gutter-xs">Password</label>
                <input type="password" id="password" name="password" required
                       placeholder="••••••••"
                       class="w-full bg-surface-warm border border-border-subtle px-gutter-md py-gutter-sm text-body-md text-on-surface focus:outline-none focus:border-deep-olive-brown">
            </div>

            <button type="submit" class="mt-gutter-sm w-full bg-accent text-on-accent font-medium text-label-lg py-gutter-sm px-gutter-lg hover:bg-deep-olive-brown hover:text-on-dark transition-colors cursor-pointer">
                Sign In to Dashboard
            </button>
        </form>

        <div class="mt-gutter-lg pt-gutter-md border-t border-border-subtle flex items-center justify-between text-body-sm text-on-surface-muted">
            <a href="{{ route('home') }}" class="hover:text-on-surface">← Back to Public Site</a>
            <span class="text-label-mono">v1.0</span>
        </div>
    </div>
</body>
</html>
