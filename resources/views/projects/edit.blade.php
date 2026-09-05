<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-red-400 text-center">
            {{ __('Edit Project') }}
        </h2>
    </x-slot>

    <!-- Toast Notifications -->
    <div class="fixed top-4 right-4 space-y-2 z-50">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="px-4 py-2 bg-green-600 text-white rounded shadow">
                {{ session('success') }}
            </div>
        @endif
        @if(session('warning'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="px-4 py-2 bg-yellow-500 text-white rounded shadow">
                {{ session('warning') }}
            </div>
        @endif
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="px-4 py-2 bg-red-600 text-white rounded shadow">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Form Card -->
    <section class="flex-grow max-w-3xl mx-auto mt-12">
        <div class="bg-red-50 dark:bg-gray-900 shadow-lg rounded-lg p-8 
                    hover:shadow-[0_0_15px_rgba(220,38,38,0.7)] transition">

            <!-- Global Validation Errors -->
            @if($errors->any())
                <div class="mb-4 px-4 py-2 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300">Title</label>
                    <input type="text" name="title" value="{{ old('title', $project->title ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 @error('title') border-red-500 @enderror"
                        required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300">Description</label>
                    <textarea name="description" rows="4"
                            class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 break-words whitespace-normal @error('description') border-red-500 @enderror">{{ old('description', $project->description ?? '') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tech Stack -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300">Tech Stack</label>
                    <input type="text" name="tech_stack" value="{{ old('tech_stack', $project->tech_stack ?? '') }}"
                           class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                </div>

                <!-- GitHub Link -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300">GitHub Link</label>
                    <input type="url" name="github_link" value="{{ old('github_link', $project->github_link ?? '') }}"
                           class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                </div>

                <!-- Demo Link -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300">Demo Link</label>
                    <input type="url" name="demo_link" value="{{ old('demo_link', $project->demo_link ?? '') }}"
                           class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                </div>

                <!-- Image -->
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300">Project Image</label>
                    <input type="file" name="image"
                           class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                    @if($project->image)
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Current:

                            <img src="{{ asset($project->image) }}" 
                                alt="{{ $project->title }}" 
                                class="h-20 mt-2 rounded">
                        </p>
                    @endif
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                        Update Project
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Glowing Divider -->
    <div class="h-2 mt-12 bg-gradient-to-r from-red-600 via-black to-red-600 
                dark:from-black dark:via-red-800 dark:to-black 
                shadow-lg drop-shadow-[0_0_10px_rgba(220,38,38,0.8)]"></div>

    <!-- Footer -->
    <footer class="bg-red-600 dark:bg-black py-6 text-center text-white dark:text-red-400 text-sm shadow-inner">
        © 2026 Kristian Lloyd Pague | Portfolio
    </footer>
</x-app-layout>