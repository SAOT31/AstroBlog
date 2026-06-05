@extends('layouts.public')

@section('content')
<article class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-8 md:p-16">
        <header class="mb-10 text-center max-w-3xl mx-auto">
            <p class="text-base text-tenant-primary font-semibold tracking-wide uppercase mb-2">
                Publicado el {{ $post->created_at->format('d M, Y') }}
            </p>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
                {{ $post->title }}
            </h1>
        </header>

        <div class="prose prose-lg sm:prose-xl mx-auto text-gray-600 prose-a:text-tenant-primary" style="max-width: 65ch;">
            {!! nl2br(e($post->content)) !!}
        </div>
        
        <div class="mt-16 text-center border-t border-gray-100 pt-12">
            <a href="{{ route('public.blog.index', ['subdomain' => $blog->subdomain]) }}" class="tenant-btn">
                &larr; Volver al inicio
            </a>
        </div>
    </div>
</article>
@endsection
