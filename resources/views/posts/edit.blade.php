<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-base-content leading-tight">
            {{ __('Edit Post') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-base-200 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-base-100 shadow-xl sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        
                        <div class="form-control w-full mb-4">
                            <label class="label"><span class="label-text font-bold">Title</span></label>
                            <input type="text" name="title" value="{{ old('title', $post->title) }}" class="input input-bordered w-full @error('title') input-error @enderror" required />
                            @error('title') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-control w-full mb-4">
                            <label class="label"><span class="label-text font-bold">Category</span></label>
                            <select name="category_id" class="select select-bordered w-full @error('category_id') select-error @enderror">
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-control w-full mb-4">
                            <label class="label"><span class="label-text font-bold">Cover Image</span></label>
                            @if($post->cover_image_path)
                                @php
                                    $disk = env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && env('AWS_BUCKET') ? 's3' : 'public';
                                    $url = Storage::disk($disk)->url($post->cover_image_path);
                                @endphp
                                <div class="mb-3">
                                    <img src="{{ $url }}" class="w-48 rounded shadow-md" alt="Current Cover Image">
                                </div>
                            @endif
                            <input type="file" name="cover_image" class="file-input file-input-bordered w-full @error('cover_image') file-input-error @enderror" accept="image/*" />
                            <label class="label"><span class="label-text-alt opacity-70">Uploading a new image will replace the current one. Maximum size: 5MB</span></label>
                            @error('cover_image') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-control w-full mb-6">
                            <label class="label"><span class="label-text font-bold">Content</span></label>
                            <textarea name="content" rows="10" class="textarea textarea-bordered w-full @error('content') textarea-error @enderror" required>{{ old('content', $post->content) }}</textarea>
                            @error('content') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-control mb-6">
                            <label class="label cursor-pointer justify-start gap-4">
                                <input type="checkbox" name="is_published" class="toggle toggle-primary" value="1" {{ old('is_published', $post->is_published) ? 'checked' : '' }} />
                                <span class="label-text font-bold">Published</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="btn btn-primary">Update Changes</button>
                            <a href="{{ route('posts.index') }}" class="btn btn-ghost">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
