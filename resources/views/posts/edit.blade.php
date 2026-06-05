<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-base-content leading-tight">
            {{ __('Editar Post') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-base-200 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-base-100 shadow-xl sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <form method="POST" action="{{ route('posts.update', $post) }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="form-control w-full mb-4">
                            <label class="label"><span class="label-text font-bold">Título</span></label>
                            <input type="text" name="title" value="{{ old('title', $post->title) }}" class="input input-bordered w-full @error('title') input-error @enderror" required />
                            @error('title') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-control w-full mb-6">
                            <label class="label"><span class="label-text font-bold">Contenido</span></label>
                            <textarea name="content" rows="10" class="textarea textarea-bordered w-full @error('content') textarea-error @enderror" required>{{ old('content', $post->content) }}</textarea>
                            @error('content') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-control mb-6">
                            <label class="label cursor-pointer justify-start gap-4">
                                <input type="checkbox" name="is_published" class="toggle toggle-primary" value="1" {{ old('is_published', $post->is_published) ? 'checked' : '' }} />
                                <span class="label-text font-bold">Publicado</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
                            <a href="{{ route('posts.index') }}" class="btn btn-ghost">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
