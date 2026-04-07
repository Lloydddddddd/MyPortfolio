<x-app-layout>
    <!-- Page Wrapper -->
    <div class="flex flex-col min-h-screen bg-white dark:bg-black">
        <section class="flex-grow max-w-6xl mx-auto mt-12">
            <h1 class="text-3xl font-bold mb-4 text-gray-800 dark:text-red-400 text-center">
                My Projects
            </h1>

            <!-- Intro Paragraph -->
            <p class="text-center text-gray-600 dark:text-gray-300 mb-10 max-w-3xl mx-auto leading-relaxed">
                Here are some of the projects I’ve built and showcased, combining frontend, backend, and database technologies.
            </p>

            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($projects as $project)
                    <div class="bg-red-50 dark:bg-gray-900 shadow-lg rounded-lg p-6 
                                hover:shadow-[0_0_15px_rgba(220,38,38,0.7)] transition">
                        <h2 class="text-xl font-semibold mb-2 text-red-600 dark:text-red-400">
                            {{ $project->title }}
                        </h2>
                        <!-- Fixed description wrapping -->
                        <p class="text-gray-600 dark:text-gray-300 mb-2 break-words whitespace-normal">
                            {{ $project->description }}
                        </p>
                        <p class="text-xs text-indigo-600 dark:text-indigo-400 mb-4">
                            Tech: {{ $project->tech_stack }}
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

                        <!-- View Details -->
                        <div class="mt-3">
                            <a href="{{ route('projects.show', $project) }}" 
                               class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                View Details
                            </a>
                        </div>

                        <!-- Auth-only CRUD controls -->
                        @auth
                            <div class="mt-3 flex gap-3">
                                <a href="{{ route('projects.edit', $project) }}" 
                                   class="text-yellow-500 hover:underline">Edit</a>
                                <button type="button"
                                        class="text-red-500 hover:underline"
                                        onclick="document.getElementById('deleteModal-{{ $project->id }}').classList.remove('hidden')">
                                    Delete
                                </button>
                            </div>

                            <!-- Delete Confirmation Modal -->
                            <div id="deleteModal-{{ $project->id }}" 
                                 class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 max-w-sm w-full">
                                    <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">Confirm Delete</h3>
                                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                                        Are you sure you want to delete <strong>{{ $project->title }}</strong>?
                                    </p>
                                    <div class="flex justify-end gap-3">
                                        <button type="button"
                                                class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400"
                                                onclick="document.getElementById('deleteModal-{{ $project->id }}').classList.add('hidden')">
                                            Cancel
                                        </button>
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endauth
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 text-center col-span-3">
                        No projects yet.
                    </p>
                @endforelse
            </div>

            <!-- Auth-only Add Project -->
            @auth
                <div class="mt-12 text-center">
                    <a href="{{ route('projects.create') }}"
                       class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                        + Add New Project
                    </a>
                </div>
            @endauth
        </section>

        <!-- Glowing Divider -->
        <div class="h-2 mt-12 bg-gradient-to-r from-red-600 via-black to-red-600 dark:from-black dark:via-red-800 dark:to-black 
                    shadow-lg drop-shadow-[0_0_10px_rgba(220,38,38,0.8)]"></div>

        <!-- Footer -->
        <footer class="bg-red-600 dark:bg-black py-6 text-center text-white dark:text-red-400 text-sm shadow-inner">
            © 2026 Kristian Lloyd Pague | Portfolio
        </footer>
    </div>
</x-app-layout>