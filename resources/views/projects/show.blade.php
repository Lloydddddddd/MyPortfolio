<x-app-layout>
    <div class="flex flex-col min-h-screen bg-white dark:bg-black">
        <x-slot name="header">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-red-400 text-center">
                {{ $project->title }}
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

        <!-- Project Card Section -->
        <section class="flex-grow max-w-4xl mx-auto mt-12">
            <div class="bg-red-50 dark:bg-gray-900 shadow-lg rounded-lg p-8 
                        hover:shadow-[0_0_15px_rgba(220,38,38,0.7)] transition">

                <!-- Project Image -->
                @if($project->image)
                    <img src="{{ asset('storage/' . $project->image) }}" 
                         alt="{{ $project->title }}" 
                         class="mb-6 rounded-lg shadow-md">
                @endif

                <!-- Description -->
                <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed break-words whitespace-normal">
                    {{ $project->description }}
                </p>

                <!-- Tech Stack -->
                <p class="text-sm text-indigo-600 dark:text-indigo-400 mb-6">
                    Tech Stack: {{ $project->tech_stack }}
                </p>

                <!-- Links -->
                <div class="mb-4">
                    @if($project->github_link)
                        <a href="{{ $project->github_link }}" 
                        class="text-blue-500 hover:underline">GitHub</a>
                    @endif
                    @if($project->demo_link)
                        <a href="{{ $project->demo_link }}" 
                        class="ml-2 text-green-500 hover:underline">Demo</a>
                    @endif
                </div>

                <!-- Auth-only CRUD controls -->
                @auth
                    <div class="mt-6 flex gap-4">
                        <a href="{{ route('projects.edit', $project) }}" 
                           class="text-yellow-500 hover:underline">
                            Edit
                        </a>

                        <button type="button"
                                class="text-red-500 hover:underline"
                                onclick="document.getElementById('deleteModal-{{ $project->id }}').classList.remove('hidden')">
                            Delete
                        </button>
                    </div>
                @endauth

                <!-- Back Button -->
                <div class="mt-8 text-center">
                    <a href="{{ route('projects.index') }}" 
                       class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                        Back to Projects
                    </a>
                </div>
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
    </div>
</x-app-layout>