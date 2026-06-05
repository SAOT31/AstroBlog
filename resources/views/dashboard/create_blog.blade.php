<x-app-layout>
    <div class="py-12 bg-base-200 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="card bg-base-100 shadow-xl overflow-hidden border border-base-300">
                <div class="flex flex-col md:flex-row">
                    <!-- Left Side Graphic -->
                    <div class="md:w-1/3 bg-primary text-primary-content p-8 flex flex-col justify-center items-center text-center">
                        <svg class="w-24 h-24 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        <h2 class="text-3xl font-bold mb-2">AstroBlog</h2>
                        <p class="opacity-90">Tu voz, tu espacio, tus reglas.</p>
                    </div>

                    <!-- Right Side Form -->
                    <div class="md:w-2/3 p-8">
                        <h3 class="text-2xl font-bold mb-6 text-base-content">Crea tu primer blog</h3>
                        
                        <form method="POST" action="{{ route('dashboard.blog.store') }}">
                            @csrf
                            
                            <!-- Blog Name -->
                            <div class="form-control w-full mb-4">
                                <label class="label">
                                    <span class="label-text font-semibold">Nombre del Blog</span>
                                </label>
                                <input type="text" name="name" placeholder="Ej: Las aventuras de Juan" class="input input-bordered w-full @error('name') input-error @enderror" value="{{ old('name') }}" required autofocus />
                                @error('name')
                                    <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
                                @enderror
                            </div>

                            <!-- Subdomain -->
                            <div class="form-control w-full mb-6">
                                <label class="label">
                                    <span class="label-text font-semibold">Dirección Web (Subdominio)</span>
                                </label>
                                <div class="join w-full">
                                    <input type="text" name="subdomain" placeholder="juan" class="input input-bordered join-item w-full @error('subdomain') input-error @enderror" value="{{ old('subdomain') }}" required />
                                    <span class="btn btn-neutral join-item pointer-events-none">.localhost</span>
                                </div>
                                <label class="label">
                                    <span class="label-text-alt text-base-content/70">Solo letras minúsculas y números (sin espacios).</span>
                                </label>
                                @error('subdomain')
                                    <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
                                @enderror
                            </div>

                            <div class="form-control mt-6">
                                <button type="submit" class="btn btn-primary w-full shadow-lg shadow-primary/30 transition-all hover:scale-[1.02]">
                                    Lanzar mi Blog 🚀
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
