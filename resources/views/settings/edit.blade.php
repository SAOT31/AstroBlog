<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-base-content leading-tight">
            {{ __('Blog Settings') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-base-200 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="alert alert-success shadow-lg mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-base-100 shadow-xl sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        
                        <!-- Blog Name -->
                        <div class="form-control w-full mb-6">
                            <label class="label"><span class="label-text font-bold">Blog Name</span></label>
                            <input type="text" name="name" value="{{ old('name', $blog->name) }}" class="input input-bordered w-full @error('name') input-error @enderror" required />
                            @error('name') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Primary Color -->
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-bold">Primary Color</span></label>
                                <div class="flex items-center gap-4">
                                    <input type="color" name="primary_color" value="{{ old('primary_color', $settings->primary_color) }}" class="h-12 w-12 rounded cursor-pointer border border-base-300 p-0 bg-transparent" required />
                                    <span class="text-sm opacity-70">Primary buttons and key components.</span>
                                </div>
                                @error('primary_color') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Accent Color -->
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-bold">Accent / Link Color</span></label>
                                <div class="flex items-center gap-4">
                                    <input type="color" name="accent_color" value="{{ old('accent_color', $settings->accent_color ?? '#2563eb') }}" class="h-12 w-12 rounded cursor-pointer border border-base-300 p-0 bg-transparent" required />
                                    <span class="text-sm opacity-70">Links and highlighted text.</span>
                                </div>
                                @error('accent_color') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Background Color -->
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-bold">Background Color</span></label>
                                <div class="flex items-center gap-4">
                                    <input type="color" name="bg_color" value="{{ old('bg_color', $settings->bg_color ?? '#ffffff') }}" class="h-12 w-12 rounded cursor-pointer border border-base-300 p-0 bg-transparent" required />
                                    <span class="text-sm opacity-70">Background of the public blog page.</span>
                                </div>
                                @error('bg_color') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Text Color -->
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-bold">Main Text Color</span></label>
                                <div class="flex items-center gap-4">
                                    <input type="color" name="text_color" value="{{ old('text_color', $settings->text_color ?? '#1f2937') }}" class="h-12 w-12 rounded cursor-pointer border border-base-300 p-0 bg-transparent" required />
                                    <span class="text-sm opacity-70">Readability color of posts.</span>
                                </div>
                                @error('text_color') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Font Family -->
                        <div class="form-control w-full mb-6">
                            <label class="label"><span class="label-text font-bold">Blog Typography</span></label>
                            <select name="font_family" class="select select-bordered w-full max-w-xs" required>
                                <option value="Inter" {{ old('font_family', $settings->font_family) == 'Inter' ? 'selected' : '' }}>Inter (Modern / Sans)</option>
                                <option value="Roboto" {{ old('font_family', $settings->font_family) == 'Roboto' ? 'selected' : '' }}>Roboto (Clean / Neutral)</option>
                                <option value="Outfit" {{ old('font_family', $settings->font_family) == 'Outfit' ? 'selected' : '' }}>Outfit (Elegant / Geometric)</option>
                            </select>
                            @error('font_family') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Images (Logo / Avatar) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Logo Upload -->
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-bold">Blog Logo</span></label>
                                @if($settings->logo_path)
                                    @php
                                        $disk = env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && env('AWS_BUCKET') ? 's3' : 'public';
                                        $logoUrl = Storage::disk($disk)->url($settings->logo_path);
                                    @endphp
                                    <div class="mb-3">
                                        <img src="{{ $logoUrl }}" class="h-12 object-contain" alt="Logo">
                                    </div>
                                @endif
                                <input type="file" name="logo" class="file-input file-input-bordered w-full @error('logo') file-input-error @enderror" accept="image/*" />
                                @error('logo') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Avatar Upload -->
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-bold">Avatar / Profile Picture</span></label>
                                @if($settings->avatar_path)
                                    @php
                                        $disk = env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && env('AWS_BUCKET') ? 's3' : 'public';
                                        $avatarUrl = Storage::disk($disk)->url($settings->avatar_path);
                                    @endphp
                                    <div class="mb-3 text-left">
                                        <div class="avatar">
                                            <div class="w-16 h-16 rounded-full ring ring-primary ring-offset-base-100 ring-offset-2">
                                                <img src="{{ $avatarUrl }}" alt="Avatar">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <input type="file" name="avatar" class="file-input file-input-bordered w-full @error('avatar') file-input-error @enderror" accept="image/*" />
                                @error('avatar') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Author Bio -->
                        <div class="form-control w-full mb-6">
                            <label class="label"><span class="label-text font-bold">Author Bio</span></label>
                            <textarea name="author_bio" rows="4" class="textarea textarea-bordered w-full @error('author_bio') textarea-error @enderror">{{ old('author_bio', $settings->author_bio) }}</textarea>
                            <label class="label"><span class="label-text-alt opacity-70">Will appear on the public profile of your blog.</span></label>
                            @error('author_bio') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center gap-4 mt-8">
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
