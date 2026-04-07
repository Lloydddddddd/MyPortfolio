<nav x-data="{ open: false }" class="bg-white dark:bg-black border-b border-red-600">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('landing') }}">
                        <span class="text-2xl font-bold text-red-600 dark:text-red-500">Lloyd.</span>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('landing')" :active="request()->routeIs('landing')"
                        class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                        Home
                    </x-nav-link>
                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')"
                        class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                        About
                    </x-nav-link>
                    <x-nav-link href="{{ route('landing') }}#contact"
                        class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                        Contact
                    </x-nav-link>
                    <x-nav-link :href="route('education')" :active="request()->routeIs('education')"
                        class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                        Education
                    </x-nav-link>
                    <x-nav-link :href="route('skills.public')" :active="request()->routeIs('skills.public')"
                        class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                        Skills
                    </x-nav-link>
                    <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')"
                        class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                        Projects
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown + Theme Toggle (Desktop) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md 
                                        text-red-600 dark:text-red-400 bg-white dark:bg-black hover:text-red-700 dark:hover:text-red-300 
                                        focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 
                                            10.586l3.293-3.293a1 1 0 111.414 
                                            1.414l-4 4a1 1 0 01-1.414 
                                            0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                @guest
                    <div class="text-gray-500 dark:text-gray-400">Guest</div>
                @endguest

                <!-- Theme Toggle -->
                <button @click="$store.theme.toggle()" 
                    class="ml-4 px-3 py-2 rounded bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 
                        hover:bg-red-200 dark:hover:bg-red-800 transition flex items-center gap-2">
                    <svg x-show="!$store.theme.dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4V2m0 20v-2m8-8h2M2 12H4m15.364-7.364l1.414-1.414M4.222 
                            19.778l1.414-1.414M19.778 19.778l-1.414-1.414M4.222 
                            4.222L5.636 5.636" />
                    </svg>
                    <svg x-show="$store.theme.dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                    </svg>
                    <span x-text="$store.theme.dark ? 'Dark' : 'Light'"></span>
                </button>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-red-500 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 hover:bg-red-100 dark:hover:bg-red-900 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <!-- Links -->
            <x-responsive-nav-link :href="route('landing')" :active="request()->routeIs('landing')"
                class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                Home
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')"
                class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                About
            </x-responsive-nav-link>
            <x-responsive-nav-link href="{{ route('landing') }}#contact"
                class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                Contact
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('education')" :active="request()->routeIs('education')"
                class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                Education
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('skills.public')" :active="request()->routeIs('skills.public')"
                class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                Skills
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')"
                class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                Projects
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-red-600 dark:border-red-800">
            <div class="px-4">
                @auth
                    <div class="font-medium text-base text-red-600 dark:text-red-400">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</div>
                @endauth

                @guest
                    <div class="font-medium text-base text-gray-800 dark:text-gray-200">Guest</div>
                @endguest
            </div>

            @auth
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')"
                        class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                        Profile
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition">
                            Log Out
                        </x-responsive-nav-link>
                    </form>
                </div>
            @endauth
        </div>

        <!-- Theme Toggle (Mobile) -->
        <div class="px-4 py-2 border-t border-red-600 dark:border-red-800">
            <button @click="$store.theme.toggle()" 
                class="w-full px-3 py-2 rounded bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 
                    hover:bg-red-200 dark:hover:bg-red-800 transition flex items-center gap-2 justify-center">
                <svg x-show="!$store.theme.dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 4V2m0 20v-2m8-8h2M2 12H4m15.364-7.364l1.414-1.414M4.222 
                        19.778l1.414-1.414M19.778 19.778l-1.414-1.414M4.222 
                        4.222L5.636 5.636" />
                </svg>
                <svg x-show="$store.theme.dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                </svg>
                <span x-text="$store.theme.dark ? 'Dark' : 'Light'"></span>
            </button>
        </div>
    </div>
</nav>