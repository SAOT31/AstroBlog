<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-base-content leading-tight">
            {{ __('Configuración del Blog') }}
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
                    <form method="POST" action="{{ route('settings.update') }}">
                        @csrf
                        @method('PATCH')
                        
                        <!-- Primary Color -->
                        <div class="form-control w-full mb-6">
                            <label class="label"><span class="label-text font-bold">Color Principal (Acento)</span></label>
                            <div class="flex items-center gap-4">
                                <input type="color" name="primary_color" value="{{ old('primary_color', $settings->primary_color) }}" class="h-12 w-12 rounded cursor-pointer border-0 p-0 bg-transparent" required />
                                <span class="text-sm opacity-70">Este color se usará para los botones y enlaces en tu blog público.</span>
                            </div>
                            @error('primary_color') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Font Family -->
                        <div class="form-control w-full mb-6">
                            <label class="label"><span class="label-text font-bold">Tipografía</span></label>
                            <select name="font_family" class="select select-bordered w-full max-w-xs" required>
                                <option value="Inter" {{ old('font_family', $settings->font_family) == 'Inter' ? 'selected' : '' }}>Inter (Moderna)</option>
                                <option value="Merriweather" {{ old('font_family', $settings->font_family) == 'Merriweather' ? 'selected' : '' }}>Merriweather (Clásica)</option>
                                <option value="Fira Code" {{ old('font_family', $settings->font_family) == 'Fira Code' ? 'selected' : '' }}>Fira Code (Monospace)</option>
                            </select>
                            @error('font_family') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Author Bio -->
                        <div class="form-control w-full mb-6">
                            <label class="label"><span class="label-text font-bold">Biografía del Autor</span></label>
                            <textarea name="author_bio" rows="4" class="textarea textarea-bordered w-full @error('author_bio') textarea-error @enderror">{{ old('author_bio', $settings->author_bio) }}</textarea>
                            <label class="label"><span class="label-text-alt opacity-70">Aparecerá en el pie de página o en la barra lateral de tu blog.</span></label>
                            @error('author_bio') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center gap-4 mt-8">
                            <button type="submit" class="btn btn-primary">Guardar Configuración</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
