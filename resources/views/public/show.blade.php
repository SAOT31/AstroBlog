@extends('layouts.public')

@section('content')
<article class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden" style="background-color: var(--tenant-bg); color: var(--tenant-text); border-color: rgba(0,0,0,0.05);">
    @if($post->cover_image_path)
        @php
            $disk = env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && env('AWS_BUCKET') ? 's3' : 'public';
            $url = Storage::disk($disk)->url($post->cover_image_path);
        @endphp
        <div class="w-full max-h-[500px] overflow-hidden">
            <img src="{{ $url }}" class="w-full h-full object-cover" alt="{{ $post->title }}">
        </div>
    @endif
    <div class="p-8 md:p-16">
        <header class="mb-10 text-center max-w-3xl mx-auto">
            <div class="flex justify-center items-center gap-3 mb-2">
                <p class="text-sm text-gray-500 font-semibold uppercase">
                    Published on {{ $post->created_at->format('d M, Y') }}
                </p>
                @if($post->category)
                    <span class="badge badge-outline">{{ $post->category->name }}</span>
                @endif
            </div>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 tracking-tight mb-4" style="color: var(--tenant-text);">
                {{ $post->title }}
            </h1>
        </header>

        <div class="prose prose-lg sm:prose-xl mx-auto text-gray-600 prose-a:text-tenant-primary" style="max-width: 65ch; color: var(--tenant-text);">
            {!! nl2br(e($post->content)) !!}
        </div>
        
        <div class="mt-16 text-center border-t border-gray-100 pt-12">
            <a href="{{ route('public.blog.index', ['subdomain' => $blog->subdomain]) }}" class="tenant-btn">
                &larr; Back to Home
            </a>
        </div>
    </div>
</article>
@endsection
