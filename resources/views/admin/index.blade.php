<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-base-content leading-tight">
            {{ __('Central Panel - Super Admin') }}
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

            <!-- Global Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Blogs count -->
                <div class="card bg-base-100 shadow-xl">
                    <div class="card-body flex-row items-center justify-between">
                        <div>
                            <h2 class="text-base-content/75 font-semibold text-sm uppercase">Total Blogs</h2>
                            <div class="text-4xl font-bold mt-1 text-primary">{{ $totalBlogs }}</div>
                        </div>
                        <div class="p-3 bg-primary/10 rounded-full text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                        </div>
                    </div>
                </div>

                <!-- Users count -->
                <div class="card bg-base-100 shadow-xl">
                    <div class="card-body flex-row items-center justify-between">
                        <div>
                            <h2 class="text-base-content/75 font-semibold text-sm uppercase">Active Bloggers</h2>
                            <div class="text-4xl font-bold mt-1 text-secondary">{{ $totalUsers }}</div>
                        </div>
                        <div class="p-3 bg-secondary/10 rounded-full text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                    </div>
                </div>

                <!-- Posts volume -->
                <div class="card bg-base-100 shadow-xl">
                    <div class="card-body flex-row items-center justify-between">
                        <div>
                            <h2 class="text-base-content/75 font-semibold text-sm uppercase">Total Posts</h2>
                            <div class="text-4xl font-bold mt-1 text-accent">{{ $totalPosts }}</div>
                        </div>
                        <div class="p-3 bg-accent/10 rounded-full text-accent">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Blogs Moderation Panel -->
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h3 class="card-title text-xl mb-4 font-bold">List of Registered Blogs</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="table table-zebra w-full">
                            <thead>
                                <tr>
                                    <th>Blog</th>
                                    <th>Subdomain</th>
                                    <th>Creator</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blogs as $blog)
                                    <tr>
                                        <td>
                                            <div class="font-bold">{{ $blog->name }}</div>
                                        </td>
                                        <td>
                                            <a href="http://{{ $blog->subdomain }}.localhost:8000" target="_blank" class="link link-primary font-mono">
                                                {{ $blog->subdomain }}.localhost
                                            </a>
                                        </td>
                                        <td>
                                            <div>{{ $blog->user->name }}</div>
                                            <div class="text-xs opacity-50 font-mono">{{ $blog->user->email }}</div>
                                        </td>
                                        <td>
                                            @if($blog->is_active)
                                                <span class="badge badge-success gap-1">Active</span>
                                            @else
                                                <span class="badge badge-error gap-1">Suspended</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="flex gap-2">
                                                <form action="{{ route('admin.blogs.toggle', $blog) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm {{ $blog->is_active ? 'btn-warning' : 'btn-success' }}">
                                                        {{ $blog->is_active ? 'Suspend' : 'Activate' }}
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this blog permanently? This will destroy its tenant database.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-error">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-6 opacity-55">
                                            There are no blogs registered on the platform.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
