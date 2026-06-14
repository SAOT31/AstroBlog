<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-base-content leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-base-200 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="alert alert-success shadow-lg mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Welcome Card -->
                <div class="card bg-base-100 shadow-xl col-span-1 md:col-span-2">
                    <div class="card-body">
                        <h2 class="card-title text-2xl">Hello, {{ Auth::user()->name }}! 👋</h2>
                        <p class="text-base-content/70">Your blog <strong class="text-primary">{{ $blog->name }}</strong> is active and ready for the world.</p>
                        
                        <div class="flex gap-4 mt-4">
                            <a href="http://{{ $blog->subdomain }}.localhost:8000" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                View my Blog
                            </a>
                            <a href="{{ route('posts.create') }}" class="btn btn-outline btn-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                New Post
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="card bg-primary text-primary-content shadow-xl">
                    <div class="card-body items-center text-center justify-center">
                        <h2 class="card-title text-lg opacity-80">Total Posts</h2>
                        <div class="text-6xl font-bold">{{ $postsCount }}</div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8">
                <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('posts.index') }}" class="card bg-base-100 hover:bg-base-200 transition-colors shadow cursor-pointer">
                        <div class="card-body flex-row items-center gap-4">
                            <div class="p-3 bg-secondary/10 rounded-lg text-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Manage Posts</h4>
                                <p class="text-sm opacity-70">Edit, delete or publish drafts.</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('categories.index') }}" class="card bg-base-100 hover:bg-base-200 transition-colors shadow cursor-pointer">
                        <div class="card-body flex-row items-center gap-4">
                            <div class="p-3 bg-primary/10 rounded-lg text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Manage Categories</h4>
                                <p class="text-sm opacity-70">Create, edit or delete categories for your blog.</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('settings.edit') }}" class="card bg-base-100 hover:bg-base-200 transition-colors shadow cursor-pointer">
                        <div class="card-body flex-row items-center gap-4">
                            <div class="p-3 bg-accent/10 rounded-lg text-accent">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Customize Design</h4>
                                <p class="text-sm opacity-70">Change colors, typography, and biography.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
