<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title ?? $blog->name }} - {{ config('app.name', 'AstroBlog') }}</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $settings->author_bio ?? 'Un blog en AstroBlog' }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if($settings->font_family == 'Inter')
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    @elseif($settings->font_family == 'Merriweather')
        <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,400;0,700;1,400&display=swap" rel="stylesheet">
    @elseif($settings->font_family == 'Fira Code')
        <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;600&display=swap" rel="stylesheet">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    @endif

    <style>
        :root {
            --tenant-primary: {{ $settings->primary_color }};
            --tenant-font: '{{ $settings->font_family }}', sans-serif;
        }
        body {
            font-family: var(--tenant-font);
            background-color: #f8fafc;
            color: #0f172a;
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
            color: var(--tenant-primary);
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
                    <a href="{{ route('public.blog.index', ['subdomain' => $blog->subdomain]) }}" class="text-2xl font-extrabold tracking-tight hover:opacity-80 transition-opacity">
                        <span class="text-tenant-primary">{{ substr($blog->name, 0, 1) }}</span>{{ substr($blog->name, 1) }}
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="http://localhost:8000/dashboard" class="text-sm font-medium opacity-70 hover:opacity-100 tenant-link transition-opacity">
                        AstroBlog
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
            <div class="mb-6 md:mb-0">
                <p class="font-bold text-lg">{{ $blog->name }}</p>
                @if($settings->author_bio)
                    <p class="text-gray-500 mt-2 max-w-md">{{ $settings->author_bio }}</p>
                @endif
            </div>
            <div class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} {{ $blog->user->name }}. Todos los derechos reservados.<br>
                Desarrollado sobre <a href="http://localhost:8000" class="tenant-link font-semibold">AstroBlog Plataforma</a>.
            </div>
        </div>
    </footer>
</body>
</html>
