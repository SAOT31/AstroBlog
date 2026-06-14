<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title ?? $blog->name }} - {{ config('app.name', 'AstroBlog') }}</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $settings->author_bio ?? 'A blog on AstroBlog' }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if($settings->font_family == 'Inter')
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    @elseif($settings->font_family == 'Roboto')
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    @elseif($settings->font_family == 'Outfit')
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    @endif

    <style>
        :root {
            --tenant-primary: {{ $settings->primary_color }};
            --tenant-bg: {{ $settings->bg_color ?? '#ffffff' }};
            --tenant-text: {{ $settings->text_color ?? '#1f2937' }};
            --tenant-accent: {{ $settings->accent_color ?? '#2563eb' }};
            --tenant-font: '{{ $settings->font_family }}', sans-serif;
        }
        body {
            font-family: var(--tenant-font);
            background-color: var(--tenant-bg);
            color: var(--tenant-text);
        }
        .text-tenant-primary { color: var(--tenant-primary) !important; }
        .bg-tenant-primary { background-color: var(--tenant-primary) !important; }
        .border-tenant-primary { border-color: var(--tenant-primary) !important; }
        
        .tenant-btn {
            background-color: var(--tenant-primary);
            color: #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            display: inline-block;
        }
        .tenant-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            filter: brightness(1.1);
        }
        .tenant-link {
            transition: color 0.3s ease;
        }
        .tenant-link:hover {
            color: var(--tenant-accent);
        }
        
        /* Glassmorphism */
        .glass-header {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col">
    <!-- Navbar -->
    <header class="glass-header sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('public.blog.index', ['subdomain' => $blog->subdomain]) }}" class="text-2xl font-extrabold tracking-tight hover:opacity-80 transition-opacity flex items-center gap-2">
                        @if($settings->logo_path)
                            @php
                                $disk = env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && env('AWS_BUCKET') ? 's3' : 'public';
                                $logoUrl = Storage::disk($disk)->url($settings->logo_path);
                            @endphp
                            <img src="{{ $logoUrl }}" class="h-8 object-contain" alt="{{ $blog->name }}">
                        @else
                            <span class="text-tenant-primary">{{ substr($blog->name, 0, 1) }}</span>{{ substr($blog->name, 1) }}
                        @endif
                    </a>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="http://localhost:8000/dashboard" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold rounded-lg transition-all" style="background-color: #f3f4f6; color: #374151;">
                        Go Back
                    </a>
                    <a href="http://localhost:8000/logout" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold rounded-lg transition-all" style="background-color: #e11d48; color: #ffffff;">
                        Log Out
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12 py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-6 md:mb-0 flex items-center gap-4">
                @if($settings->avatar_path)
                    @php
                        $disk = env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && env('AWS_BUCKET') ? 's3' : 'public';
                        $avatarUrl = Storage::disk($disk)->url($settings->avatar_path);
                    @endphp
                    <div class="avatar">
                        <div class="w-16 h-16 rounded-full ring ring-primary/30 overflow-hidden">
                            <img src="{{ $avatarUrl }}" class="w-full h-full object-cover" alt="{{ $blog->name }}">
                        </div>
                    </div>
                @endif
                <div>
                    <p class="font-bold text-lg" style="color: var(--tenant-text);">{{ $blog->name }}</p>
                    @if($settings->author_bio)
                        <p class="text-gray-500 mt-1 max-w-md text-sm">{{ $settings->author_bio }}</p>
                    @endif
                </div>
            </div>
            <div class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} {{ $blog->user->name }}. All rights reserved.<br>
                Powered by <a href="http://localhost:8000" class="tenant-link font-semibold">AstroBlog Platform</a>.
            </div>
        </div>
    </footer>
</body>
</html>
