<x-app-layout>
    <div class="max-w-md mx-auto mt-12 bg-white dark:bg-gray-800 shadow-xl rounded-lg overflow-hidden">
        <div class="p-6">
            <!-- Skill Name -->
            <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 mb-2">
                {{ $skill->name }}
            </h2>

            <!-- Skill Level -->
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                Level: {{ $skill->level ?? 'N/A' }}
            </p>

            <!-- Actions -->
            <div class="flex gap-4">
                @auth
                    <a href="{{ route('skills.edit', $skill) }}"
                       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                        Edit
                    </a>

                    <form action="{{ route('skills.destroy', $skill) }}" method="POST" 
                          onsubmit="return confirm('Delete this skill?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                            Delete
                        </button>
                    </form>
                @endauth

                <a href="{{ route('landing') }}"
                   class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 transition">
                    Back
                </a>
            </div>
        </div>
    </div>
</x-app-layout>