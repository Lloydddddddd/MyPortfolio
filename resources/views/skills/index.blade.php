<x-app-layout>
    <div class="flex flex-col min-h-screen bg-white dark:bg-black">
        <section class="flex-grow max-w-5xl mx-auto mt-12">
            <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-red-400 text-center">
                Manage Skills
            </h1>

            <!-- Success Message -->
            @if(session('success'))
                <x-toast type="success">
                    {{ session('success') }}
                </x-toast>
            @endif

            <!-- Error Message -->
            @if ($errors->any())
                <x-toast type="error">
                    Please fix the errors and try again.
                </x-toast>
            @endif

            <!-- Add Skill Button -->
            @auth
                <a href="{{ route('skills.create') }}"
                   class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition mb-6 inline-block shadow-md">
                    + Add Skill
                </a>
            @endauth

            <!-- Skills Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($skills as $skill)
                    <div class="bg-white dark:bg-gray-900 shadow-lg rounded-lg p-6 
                                hover:shadow-[0_0_15px_rgba(220,38,38,0.7)] transition flex flex-col items-center">
                        
                        <!-- Skill Icon -->
                        @if($skill->image)
                            <img src="{{ asset('storage/' . $skill->image) }}" alt="{{ $skill->name }}"
                                 class="w-16 h-16 object-contain mb-4">
                        @else
                            <div class="w-16 h-16 flex items-center justify-center bg-gray-200 dark:bg-red-800 rounded mb-4">
                                <span class="text-xs text-gray-500 dark:text-red-300">No Icon</span>
                            </div>
                        @endif

                        <!-- Skill Info -->
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-red-400">{{ $skill->name }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Category: {{ ucfirst($skill->category) }}</p>

                        <!-- Actions -->
                        @auth
                            <div class="flex gap-3">
                                <a href="{{ route('skills.edit', $skill) }}" 
                                   class="text-yellow-500 hover:underline">Edit</a>
                                <form action="{{ route('skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Delete this skill?');">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:underline">Delete</button>
                                </form>
                            </div>
                        @endauth
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400">No skills found.</p>
                @endforelse
            </div>
        </section>

        <!-- Glowing Divider -->
        <div class="h-2 mt-12 bg-gradient-to-r from-red-600 via-black to-red-600 dark:from-black dark:via-red-800 dark:to-black 
                    shadow-lg drop-shadow-[0_0_15px_rgba(220,38,38,0.8)]"></div>

        <!-- Footer -->
        <footer class="bg-red-600 dark:bg-black py-6 text-center text-white dark:text-red-400 text-sm shadow-inner">
            © 2026 Kristian Lloyd Pague | Portfolio
        </footer>
    </div>
</x-app-layout>