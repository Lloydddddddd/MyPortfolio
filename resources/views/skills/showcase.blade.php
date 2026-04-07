<x-app-layout>
    <!-- Page Wrapper -->
    <div class="flex flex-col min-h-screen bg-white dark:bg-black">
        <section class="flex-grow max-w-6xl mx-auto mt-12">
            <h1 class="text-3xl font-bold mb-4 text-gray-800 dark:text-red-400 text-center">
                My Skills
            </h1>
            
            <!-- Intro Paragraph -->
            <p class="text-center text-gray-600 dark:text-gray-300 mb-10 max-w-3xl mx-auto leading-relaxed">
                I have various programming knowledge across different technologies and continuously strive to improve my skills.
            </p>

            <!-- Grid of Skill Categories -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Frontend -->
                <div class="bg-red-50 dark:bg-gray-900 shadow-lg rounded-lg p-6 
                            hover:shadow-[0_0_15px_rgba(220,38,38,0.7)] transition">
                    <h2 class="text-xl font-semibold mb-4 text-red-600 dark:text-red-400">Frontend</h2>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">Technologies I use for building user interfaces:</p>
                    <div class="grid grid-cols-2 gap-6">
                        @forelse ($frontend as $skill)
                            <div class="relative flex flex-col items-center group">
                                @if($skill->image)
                                    <img src="{{ asset('storage/' . $skill->image) }}" alt="{{ $skill->name }}" 
                                         class="w-12 h-12 transform transition duration-300 group-hover:scale-110 group-hover:drop-shadow-[0_0_8px_rgba(220,38,38,0.7)]">
                                @endif
                                <span class="absolute -top-8 opacity-0 group-hover:opacity-100 transition-all duration-300 ease-in-out 
                                             text-sm text-white bg-red-600 dark:bg-red-500 px-2 py-1 rounded shadow 
                                             transform translate-y-2 group-hover:translate-y-0">
                                    {{ $skill->name }}
                                </span>
                            </div>
                        @empty
                            <p class="text-gray-500 dark:text-gray-400">No frontend skills yet.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Backend -->
                <div class="bg-red-50 dark:bg-gray-900 shadow-lg rounded-lg p-6 
                            hover:shadow-[0_0_15px_rgba(220,38,38,0.7)] transition">
                    <h2 class="text-xl font-semibold mb-4 text-red-600 dark:text-red-400">Backend</h2>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">Technologies I use for server-side development:</p>
                    <div class="grid grid-cols-2 gap-6">
                        @forelse ($backend as $skill)
                            <div class="relative flex flex-col items-center group">
                                @if($skill->image)
                                    <img src="{{ asset('storage/' . $skill->image) }}" alt="{{ $skill->name }}" 
                                         class="w-12 h-12 transform transition duration-300 group-hover:scale-110 group-hover:drop-shadow-[0_0_8px_rgba(220,38,38,0.7)]">
                                @endif
                                <span class="absolute -top-8 opacity-0 group-hover:opacity-100 transition-all duration-300 ease-in-out 
                                             text-sm text-white bg-red-600 dark:bg-red-500 px-2 py-1 rounded shadow 
                                             transform translate-y-2 group-hover:translate-y-0">
                                    {{ $skill->name }}
                                </span>
                            </div>
                        @empty
                            <p class="text-gray-500 dark:text-gray-400">No backend skills yet.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Database -->
                <div class="bg-red-50 dark:bg-gray-900 shadow-lg rounded-lg p-6 
                            hover:shadow-[0_0_15px_rgba(220,38,38,0.7)] transition">
                    <h2 class="text-xl font-semibold mb-4 text-red-600 dark:text-red-400">Database</h2>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">Technologies I use for data storage and management:</p>
                    <div class="grid grid-cols-2 gap-6">
                        @forelse ($database as $skill)
                            <div class="relative flex flex-col items-center group">
                                @if($skill->image)
                                    <img src="{{ asset('storage/' . $skill->image) }}" alt="{{ $skill->name }}" 
                                         class="w-12 h-12 transform transition duration-300 group-hover:scale-110 group-hover:drop-shadow-[0_0_8px_rgba(220,38,38,0.7)]">
                                @endif
                                <span class="absolute -top-8 opacity-0 group-hover:opacity-100 transition-all duration-300 ease-in-out 
                                             text-sm text-white bg-red-600 dark:bg-red-500 px-2 py-1 rounded shadow 
                                             transform translate-y-2 group-hover:translate-y-0">
                                    {{ $skill->name }}
                                </span>
                            </div>
                        @empty
                            <p class="text-gray-500 dark:text-gray-400">No database skills yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Auth-only CRUD controls -->
            @auth
                <div class="mt-12 text-center">
                    <a href="{{ route('skills.create') }}"
                       class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                        + Add Skill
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