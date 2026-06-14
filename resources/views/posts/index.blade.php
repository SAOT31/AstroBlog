<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-base-content leading-tight">
                {{ __('Posts') }}
            </h2>
            <a href="{{ route('posts.create') }}" class="btn btn-primary">New Post</a>
        </div>
    </x-slot>

    <div class="py-12 bg-base-200 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="alert alert-success shadow-lg mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-base-100 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($posts as $post)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            @if($post->cover_image_path)
                                                @php
                                                    $disk = env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && env('AWS_BUCKET') ? 's3' : 'public';
                                                    $url = Storage::disk($disk)->url($post->cover_image_path);
                                                @endphp
                                                <div class="avatar">
                                                    <div class="mask mask-squircle w-12 h-12">
                                                        <img src="{{ $url }}" alt="Cover Image" />
                                                    </div>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-bold">{{ $post->title }}</div>
                                                <div class="text-sm opacity-50">{{ $post->slug }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($post->category)
                                            <span class="badge badge-outline badge-md">{{ $post->category->name }}</span>
                                        @else
                                            <span class="text-xs opacity-50">Uncategorized</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($post->is_published)
                                            <span class="badge badge-success badge-sm">Published</span>
                                        @else
                                            <span class="badge badge-warning badge-sm">Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ $post->created_at->format('d M, Y') }}</td>
                                    <td>
                                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-ghost">Edit</a>
                                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-error btn-outline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-base-content/60">
                                        You haven't created any posts yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
