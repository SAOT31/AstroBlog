@extends('layouts.public')

@section('content')
<div class="space-y-12">
    <!-- Header / Hero -->
    <div class="text-center py-16 px-4 sm:px-6 lg:px-8 bg-white rounded-3xl shadow-sm border border-gray-100">
        <h1 class="text-5xl font-extrabold tracking-tight text-gray-900 mb-4">
            Bienvenido a <span class="text-tenant-primary">{{ $blog->name }}</span>
        </h1>
        <p class="text-xl text-gray-500 max-w-2xl mx-auto">
            Explora mis últimas publicaciones.
        </p>
    </div>

    <!-- Posts Grid -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col">
                <div class="p-8 flex-1">
                    <p class="text-sm text-gray-500 mb-3">{{ $post->created_at->format('d M, Y') }}</p>
                    <a href="{{ route('public.blog.post.show', ['subdomain' => $blog->subdomain, 'slug' => $post->slug]) }}" class="block mt-2">
                        <h3 class="text-2xl font-bold text-gray-900 hover:text-tenant-primary transition-colors">
                            {{ $post->title }}
                        </h3>
                        <p class="mt-4 text-base text-gray-500 line-clamp-3">
                            {{ Str::limit(strip_tags($post->content), 150) }}
                        </p>
                    </a>
                </div>
                <div class="p-8 pt-0 mt-auto">
                    <a href="{{ route('public.blog.post.show', ['subdomain' => $blog->subdomain, 'slug' => $post->slug]) }}" class="tenant-btn w-full text-center">
                        Leer Artículo
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">Este blog aún no tiene publicaciones.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $posts->links() }}
    </div>
</div>
@endsection
