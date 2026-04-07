<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    @vite('resources/css/app.css')
    <!--<link rel="stylesheet" href="/resources/css/app.css">-->
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-lg rounded-xl max-w-md w-full">

        <!-- Header Banner -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-6 rounded-t-xl text-center">
            <h1 class="text-3xl font-bold">Kristian Lloyd Pague</h1>
            <p class="text-lg">Student Developer</p>
        </div>

        <!-- Profile Content -->
        <div class="p-8 text-center">
            <!-- Profile Image -->
            <img src="/images/profilepic.jpg" 
                 alt="Profile Photo" 
                 class="mx-auto rounded-full border-4 border-blue-600 mb-4 w-32 h-32 object-cover transform hover:scale-105 transition duration-300">

            <!-- Details -->
            <div class="text-left space-y-2 mb-6">
                <p class="text-gray-700 flex items-center gap-2">
                    <!-- Map Pin Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/>
                    </svg>
                    <strong>Address:</strong> Plaridel, Misamis Occidental
                </p>
                <p class="text-gray-700 flex items-center gap-2">
                    <!-- Envelope Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6 0 10H3V8z"/>
                    </svg>
                    <strong>Email:</strong> kristian_pague@dmc.edu.ph
                </p>
                <p class="text-gray-700 flex items-center gap-2">
                    <!-- Phone Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h2l3.6 7.59-1.35 2.44a1 1 0 00.45 1.36l2.12 1.06a1 1 0 001.36-.45l1.35-2.44L19 19h2"/>
                    </svg>
                    <strong>Phone:</strong> +63 912 345 6789
                </p>
            </div>

            <!-- About Me -->
            <div class="mt-6">
                <p class="text-gray-700 leading-relaxed">
                    I am a dedicated student with a passion for technology and design. 
                    Currently exploring the world of web development, 
                    I enjoy building projects that are both functional and visually polished. 
                    My goal is to grow into a future developer who can create solutions that make learning and everyday life more accessible. 
                    With interests in Laravel, React, C#, and UI/UX design, 
                    I am committed to continuously improving my skills and preparing for a career in software development.
                </p>
            </div>

            <!-- Skills Section -->
            <div class="mt-6 text-left">
                <h2 class="text-xl font-semibold text-gray-800 mb-3">Skills</h2>
                <div class="flex flex-wrap gap-2">
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">Laravel</span>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">React</span>
                    <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">UI/UX Design</span>
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">C#</span>
                </div>
            </div>

            <!-- Education Section -->
            <div class="mt-6 text-left">
                <h2 class="text-xl font-semibold text-gray-800 mb-3">Education</h2>
                <p class="text-gray-700">Bachelor of Science in Computer Science (Ongoing)</p>
                <p class="text-gray-500 text-sm">DMC College Foundation</p>
            </div>

            <!-- Social Links -->
            <div class="mt-6 flex justify-center gap-6">
                <a href="https://www.facebook.com/Llowiyd" target="_blank" 
                class="text-blue-600 hover:text-blue-800 flex items-center gap-2 transform hover:scale-105 transition duration-300">
                    <!-- Facebook Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.988h-2.54v-2.89h2.54V9.797c0-2.507 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562v1.875h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                    </svg>
                    Facebook
                </a>

                <a href="https://www.instagram.com/404lloydnotfoundd/" target="_blank" 
                class="text-pink-600 hover:text-pink-800 flex items-center gap-2 transform hover:scale-105 transition duration-300">
                    <!-- Instagram Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm10 2a3 3 0 013 3v10a3 3 0 01-3 3H7a3 3 0 01-3-3V7a3 3 0 013-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-2a1.5 1.5 0 11-3.001-.001A1.5 1.5 0 0116.5 7z"/>
                    </svg>
                    Instagram
                </a>

                <a href="https://github.com/Lloydddddddd" target="_blank" 
                class="text-gray-800 hover:text-black flex items-center gap-2 transform hover:scale-105 transition duration-300">
                    <!-- GitHub Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 .5C5.648.5.5 5.648.5 12c0 5.086 3.292 9.386 7.865 10.907.575.106.785-.25.785-.556 0-.274-.01-1.002-.015-1.967-3.2.696-3.878-1.543-3.878-1.543-.523-1.33-1.278-1.684-1.278-1.684-1.044-.714.079-.699.079-.699 1.154.081 1.76 1.185 1.76 1.185 1.027 1.76 2.695 1.251 3.352.957.104-.744.402-1.251.732-1.539-2.554-.291-5.236-1.277-5.236-5.68 0-1.255.448-2.282 1.183-3.087-.119-.29-.513-1.459.112-3.043 0 0 .965-.309 3.162 1.178a11.02 11.02 0 012.88-.387c.976.004 1.96.132 2.88.387 2.197-1.487 3.161-1.178 3.161-1.178.626 1.584.232 2.753.114 3.043.737.805 1.183 1.832 1.183 3.087 0 4.414-2.686 5.385-5.248 5.671.413.356.78 1.057.78 2.132 0 1.54-.014 2.78-.014 3.157 0 .309.208.667.79.554C20.71 21.383 24 17.083 24 12c0-6.352-5.148-11.5-12-11.5z"/>
                    </svg>
                    Github
                </a>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-50 py-4 text-center text-gray-500 text-sm rounded-b-xl">
            © 2026 Kristian Lloyd Pague | Student Developer Portfolio
        </footer>
    </div>
</body>
</html>