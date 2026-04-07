<x-app-layout>
    <!-- Page Wrapper with Background -->
    <div class="flex flex-col min-h-screen bg-white dark:bg-black">
        <!-- About Page -->
        <section class="flex-grow max-w-5xl mx-auto pt-12 grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Left: Profile Card -->
            <div class="bg-red-50 dark:bg-gray-900 shadow-xl rounded-lg p-8">
                <img src="/images/profilepic.jpg" alt="Profile Photo"
                    class="mx-auto rounded-full border-4 border-red-600 mb-6 w-40 h-40 object-cover transform hover:scale-105 transition">
                <h2 class="text-2xl font-bold text-center mb-2 text-red-600 dark:text-red-400">
                    Kristian Lloyd Pague
                </h2>
                <p class="text-center text-gray-600 dark:text-red-300 mb-6">Student Developer</p>

                <div class="space-y-2 text-gray-700 dark:text-gray-300">
                    <p><span class="font-semibold text-gray-800 dark:text-gray-200">Address:</span>
                       <span>Plaridel, Misamis Occidental, Philippines</span></p>
                    <p><span class="font-semibold text-gray-800 dark:text-gray-200">Nationality:</span>
                       <span>Filipino</span></p>
                    <p><span class="font-semibold text-gray-800 dark:text-gray-200">Languages:</span>
                       <span>English, Tagalog, Bisaya</span></p>
                    <p><span class="font-semibold text-gray-800 dark:text-gray-200">Email:</span>
                       <span class="text-red-700 dark:text-red-300">kristian_pague@dmc.edu.ph</span></p>
                    <p><span class="font-semibold text-gray-800 dark:text-gray-200">Phone:</span>
                       <span class="text-red-700 dark:text-red-300">+63 915 454 2866</span></p>
                </div>
            </div>

            <!-- Right: About Me -->
            <div class="bg-red-50 dark:bg-gray-900 shadow-xl rounded-lg p-8">
                <h2 class="text-2xl font-semibold mb-4 text-red-600 dark:text-red-400">
                    About Me
                </h2>
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                    I am a dedicated student with a passion for technology and design. 
                    Currently exploring the world of web development, I enjoy building projects that are both functional and visually polished. 
                    My goal is to grow into a future developer who can create solutions that make learning and everyday life more accessible. 
                    With interests in Laravel, React, C#, and UI/UX design, I am committed to continuously improving my skills and preparing for a career in software development.
                </p>
            </div>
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