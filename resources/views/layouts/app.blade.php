<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Personal Portfolio - Junior Web Developer')">
    <meta name="keywords" content="portfolio, web developer, laravel, php, frontend">
    <title>@yield('title', 'Portfolio') - David Krisnanto</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white dark:bg-slate-900 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="shrink-0">
                    <a href="/" class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                        DK
                    </a>
                </div>
                
                <!-- Navigation Links -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="/" class="px-3 py-2 rounded-md text-sm font-medium hover:text-blue-600 dark:hover:text-blue-400 transition @if(request()->is('/')) text-blue-600 dark:text-blue-400 @endif">
                            Home
                        </a>
                        <a href="/#about" class="px-3 py-2 rounded-md text-sm font-medium hover:text-blue-600 dark:hover:text-blue-400 transition">
                            About
                        </a>
                        <a href="/#projects" class="px-3 py-2 rounded-md text-sm font-medium hover:text-blue-600 dark:hover:text-blue-400 transition">
                            Projects
                        </a>
                        <a href="/#skills" class="px-3 py-2 rounded-md text-sm font-medium hover:text-blue-600 dark:hover:text-blue-400 transition">
                            Skills
                        </a>
                        <a href="/contact" class="px-3 py-2 rounded-md text-sm font-medium hover:text-blue-600 dark:hover:text-blue-400 transition @if(request()->is('contact')) text-blue-600 dark:text-blue-400 @endif">
                            Contact
                        </a>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button onclick="toggleMenu()" class="inline-flex items-center justify-center p-2 rounded-md hover:text-blue-600">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-3 space-y-1">
                <a href="/" class="block px-3 py-2 rounded-md text-base font-medium hover:text-blue-600">Home</a>
                <a href="/#about" class="block px-3 py-2 rounded-md text-base font-medium hover:text-blue-600">About</a>
                <a href="/#projects" class="block px-3 py-2 rounded-md text-base font-medium hover:text-blue-600">Projects</a>
                <a href="/#skills" class="block px-3 py-2 rounded-md text-base font-medium hover:text-blue-600">Skills</a>
                <a href="/contact" class="block px-3 py-2 rounded-md text-base font-medium hover:text-blue-600">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-100 dark:bg-slate-800 mt-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <!-- About Footer -->
                <div>
                    <h3 class="text-lg font-bold mb-4">David Krisnanto</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">
                        Junior Web Developer passionate about creating beautiful and functional web applications.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/" class="text-slate-600 dark:text-slate-400 hover:text-blue-600">Home</a></li>
                        <li><a href="/#about" class="text-slate-600 dark:text-slate-400 hover:text-blue-600">About</a></li>
                        <li><a href="/#projects" class="text-slate-600 dark:text-slate-400 hover:text-blue-600">Projects</a></li>
                        <li><a href="/contact" class="text-slate-600 dark:text-slate-400 hover:text-blue-600">Contact</a></li>
                    </ul>
                </div>

                <!-- Social Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Follow Me</h3>
                    <div class="flex space-x-4">
                        <a href="https://github.com" target="_blank" class="text-slate-600 dark:text-slate-400 hover:text-blue-600 transition">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.6.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v 3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                        </a>
                        <a href="https://linkedin.com" target="_blank" class="text-slate-600 dark:text-slate-400 hover:text-blue-600 transition">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.475-2.236-1.986-2.236-1.081 0-1.722.731-2.004 1.438-.103.25-.129.599-.129.948v5.419h-3.554s.05-8.736 0-9.646h3.554v1.364c.429-.66 1.191-1.6 2.897-1.6 2.117 0 3.704 1.385 3.704 4.362v5.52zM5.337 9.433c-1.144 0-1.915-.762-1.915-1.715 0-.955.77-1.715 1.916-1.715 1.144 0 1.914.76 1.914 1.715 0 .953-.77 1.715-1.914 1.715zm1.575 11.019H3.762V9.807h3.15v10.645zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/></svg>
                        </a>
                        <a href="https://twitter.com" target="_blank" class="text-slate-600 dark:text-slate-400 hover:text-blue-600 transition">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2s9 5 20 5a9.5 9.5 0 00-9-5.5c4.75 2.25 7-7 7-7z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-300 dark:border-slate-700 pt-8 text-center">
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    &copy; 2026 David Krisnanto. All rights reserved. | Built with Laravel & Tailwind CSS
                </p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>
</html>
