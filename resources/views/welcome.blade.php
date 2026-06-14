<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AstroBlog - Your personal space on the web</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via CDN for instant styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col justify-between">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center">
                        <span class="text-white font-extrabold text-lg">A</span>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-slate-800">AstroBlog</span>
                </div>
                
                <!-- Actions -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 rounded-lg transition-all">
                        Register
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="flex-grow flex items-center">
        <div class="max-w-6xl mx-auto px-6 py-16 w-full">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                
                <!-- Text Content -->
                <div class="space-y-6 text-left">
                    <h1 class="text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-tight">
                        Create your personal blog <span class="text-emerald-600">instantly</span>
                    </h1>
                    
                    <p class="text-lg text-slate-600 font-light leading-relaxed">
                        Sign up and immediately get your own personal web space with a custom subdomain. Choose your colors, favorite typography, and start writing with full data privacy.
                    </p>
                    
                    <div class="flex gap-4 pt-2">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3.5 text-base font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all shadow-sm">
                            Get started now
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-3.5 text-base font-semibold text-slate-700 bg-white hover:bg-slate-50 rounded-xl border border-slate-200 transition-all">
                            Access my dashboard
                        </a>
                    </div>
                </div>

                <!-- Visual Mockup -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 space-y-4 max-w-md mx-auto w-full">
                    <div class="flex items-center gap-1.5 border-b border-slate-100 pb-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                        <span class="text-xs text-slate-400 ml-2 font-mono">demo.localhost:8000</span>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="h-32 w-full rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 font-medium">
                            Cover Image
                        </div>
                        <h3 class="text-xl font-bold text-slate-800">My first published post</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">
                            This is the reader view. Every blogger has their own independent subdomain and isolated database.
                        </p>
                        
                        <div class="flex items-center gap-2 pt-2">
                            <div class="w-8 h-8 rounded-full bg-slate-200"></div>
                            <span class="text-xs font-semibold text-slate-700">Blog Author</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-8">
        <div class="max-w-6xl mx-auto px-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <span class="text-sm font-bold text-slate-800">AstroBlog</span>
            <p class="text-xs text-slate-500">Multi-Tenant Personal Blog Platform.</p>
        </div>
    </footer>

</body>
</html>
