<x-app-layout>
    <div class="flex flex-col min-h-screen bg-white dark:bg-black">
        <!-- Form Section -->
        <section class="flex-grow flex items-start justify-center mt-12">
            <div class="max-w-md w-full bg-white dark:bg-gray-900 shadow-xl rounded-lg p-8">
                <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-red-200 text-center">Edit Skill</h1>

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>- {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('skills.update', $skill->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Skill Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Skill Name</label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $skill->name) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 transition"
                               required>
                    </div>

                    <!-- Skill Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                        <select name="category" id="category"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 transition">
                            <option value="frontend" {{ $skill->category == 'frontend' ? 'selected' : '' }}>Frontend</option>
                            <option value="backend" {{ $skill->category == 'backend' ? 'selected' : '' }}>Backend</option>
                            <option value="database" {{ $skill->category == 'database' ? 'selected' : '' }}>Database</option>
                        </select>
                    </div>

                    <!-- Skill Icon -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Skill Icon</label>
                        <input type="file" name="image" id="image"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 transition">

                        @if ($skill->image)
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Current Icon:
                            </p>

                            <img src="{{ asset($skill->image) }}" 
                                alt="{{ $skill->name }}" 
                                class="w-12 h-12 mt-1">
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition shadow-md">
                            Update Skill
                        </button>
                        <a href="{{ route('skills.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-red-400">Cancel</a>
                    </div>
                </form>
            </div>
        </section>

        <!-- Glowing Divider -->
        <div class="h-2 bg-gradient-to-r from-red-600 via-black to-red-600 dark:from-black dark:via-red-800 dark:to-black 
                    shadow-lg drop-shadow-[0_0_15px_rgba(220,38,38,0.8)]"></div>

        <!-- Footer -->
        <footer class="bg-red-600 dark:bg-black py-6 text-center text-white dark:text-red-400 text-sm shadow-inner">
            © 2026 Kristian Lloyd Pague | Portfolio
        </footer>
    </div>
</x-app-layout>