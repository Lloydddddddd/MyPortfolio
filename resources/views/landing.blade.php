<x-app-layout>
    <!-- Hero Section -->
    <section id="home" class="bg-gradient-to-r from-red-700 via-black to-red-900 text-white py-20 dark:bg-gradient-to-r dark:from-black dark:via-red-800 dark:to-black">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 items-center gap-12">
            <!-- Left: Intro -->
            <div class="text-center md:text-left">
                <h1 class="text-5xl font-bold mb-4 text-white dark:text-red-400">Kristian Lloyd Pague</h1>
                <p class="text-xl mb-6 text-white dark:text-red-300">Student Developer</p>
                <p class="text-lg mb-8 text-white dark:text-gray-300 leading-relaxed">
                    Passionate about blending creativity with technology to build functional and visually polished projects.
                </p>
                <div class="flex justify-center md:justify-start gap-4">
                    <a href="{{ route('about') }}" 
                       class="bg-red-600 text-white px-6 py-3 rounded-lg font-semibold 
                              hover:bg-red-700 hover:scale-105 hover:shadow-lg 
                              transition transform duration-300 ease-in-out">
                        About Me
                    </a>

                    <a href="{{ route('skills.public') }}" 
                       class="bg-red-600 text-white px-6 py-3 rounded-lg font-semibold 
                              hover:bg-red-700 hover:scale-105 hover:shadow-lg 
                              transition transform duration-300 ease-in-out">
                        Skills
                    </a>
                </div>
            </div>

            <!-- Right: Profile Picture -->
            <div class="flex justify-center md:justify-end">
                <img src="/images/profilepic.jpg" alt="Profile Photo"
                     class="rounded-full border-4 border-red-600 w-64 h-64 object-cover transform hover:scale-105 transition">
            </div>
        </div>
    </section>

    <!-- Glowing Divider -->
    <div class="h-2 bg-gradient-to-r from-red-600 via-black to-red-600 dark:from-black dark:via-red-800 dark:to-black 
                shadow-lg drop-shadow-[0_0_10px_rgba(220,38,38,0.8)]"></div>

    <!-- Contact Section -->
    <section id="contact" class="bg-red-50 dark:bg-black py-16 mt-0 text-center rounded-lg shadow-lg">
        <h2 class="text-3xl font-bold mb-6 text-black-700 dark:text-red-400">Contact Me</h2>
        <p class="text-gray-700 dark:text-gray-300 mb-4">Feel free to reach out for collaborations or questions.</p>
        <p>
            <span class="font-semibold text-gray-800 dark:text-gray-200">Email:</span>
            <span class="text-red-700 dark:text-red-300">kristian_pague@dmc.edu.ph</span>
        </p>
        <p>
            <span class="font-semibold text-gray-800 dark:text-gray-200">Phone:</span>
            <span class="text-red-700 dark:text-red-300">+63 915 454 2866</span>
        </p>
        <div class="flex justify-center gap-8 mt-6">
            <a href="https://www.facebook.com/Llowiyd" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-600">Facebook</a>
            <a href="https://www.instagram.com/404lloydnotfoundd/" target="_blank" class="text-pink-600 dark:text-pink-400 hover:text-pink-800 dark:hover:text-pink-600">Instagram</a>
            <a href="https://github.com/Lloydddddddd" target="_blank" class="text-gray-800 dark:text-gray-200 hover:text-black dark:hover:text-gray-400">Github</a>
        </div>
    </section>

    <!-- Glowing Divider -->
    <div class="h-2 bg-gradient-to-r from-red-600 via-black to-red-600 dark:from-black dark:via-red-800 dark:to-black 
                shadow-lg drop-shadow-[0_0_10px_rgba(220,38,38,0.8)]"></div>

    <!-- Footer -->
    <footer class="bg-red-600 dark:bg-black py-6 mt-0 text-center text-white dark:text-red-400 text-sm shadow-inner">
        © 2026 Kristian Lloyd Pague | Portfolio
    </footer>
</x-app-layout>