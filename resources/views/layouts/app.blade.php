<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }"
      :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Registration System')</title>

    <script>
        if (
            localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') &&
            window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const dateInput = document.querySelector('#date_of_birth');

            if (dateInput) {
                flatpickr(dateInput, {
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "F j, Y",
                    allowInput: false,
                    maxDate: "today",
                    monthSelectorType: "dropdown"
                });
            }

        });
    </script>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

</head>

<body class="min-h-screen bg-gray-100 text-gray-900 transition-colors duration-300
             dark:bg-gray-950 dark:text-gray-100">

    <!-- Navigation -->
    <nav class="border-b border-gray-200 bg-white/80 backdrop-blur-md
                dark:border-gray-800 dark:bg-gray-900/80">

        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- Brand -->
            <a href="{{ route('students.index') }}"
               class="text-xl font-bold tracking-tight">
                LSPU Main Campus - Student Registration System
            </a>

            <div class="flex items-center gap-3">

                <!-- Student List -->
                <a href="{{ route('students.index') }}"
                   class="hidden sm:inline-flex px-4 py-2 rounded-lg
                          text-sm font-medium
                          hover:bg-gray-100
                          dark:hover:bg-gray-800
                          transition">
                    Students
                </a>

                <!-- Register -->
                <a href="{{ route('students.create') }}"
                   class="px-4 py-2 rounded-lg
                          bg-gray-900 text-white
                          text-sm font-medium
                          hover:bg-gray-700
                          dark:bg-white dark:text-gray-900
                          dark:hover:bg-gray-200
                          transition">
                    Register
                </a>

                <!-- Theme Toggle -->
                <button
                    type="button"
                    @click="
                        darkMode = !darkMode;
                        localStorage.setItem('theme', darkMode ? 'dark' : 'light');
                    "
                    class="w-10 h-10 rounded-lg
                           flex items-center justify-center
                           border border-gray-200
                           bg-gray-100
                           hover:bg-gray-200
                           dark:border-gray-700
                           dark:bg-gray-800
                           dark:hover:bg-gray-700
                           transition"
                    aria-label="Toggle dark mode">

                    <span x-show="!darkMode" x-cloak>☀️</span>
                    <span x-show="darkMode" x-cloak>🌙</span>

                </button>

            </div>
        </div>
    </nav>


    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-6 py-10">

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-green-200
                        bg-green-50 px-5 py-4 text-green-800
                        dark:border-green-900
                        dark:bg-green-950
                        dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

</body>
</html>