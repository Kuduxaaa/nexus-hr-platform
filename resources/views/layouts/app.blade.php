<!DOCTYPE html>
<html lang="en" class="h-full bg-[#f5f8fa]">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus HR - @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="h-full font-sans antialiased text-gray-600">

    <div x-data="{ sidebarOpen: false }" class="h-full flex overflow-hidden">

        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-gray-900/50 z-40 lg:hidden"
            @click="sidebarOpen = false"></div>

        <x-sidebar />

        <div class="flex flex-1 flex-col lg:pl-0 min-w-0 bg-[#f5f8fa] overflow-y-auto">

            <x-header />

            <main class="py-8">
                <div class="px-4 sm:px-6 lg:px-8">

                    <div class="sm:flex sm:items-center sm:justify-between mb-8">

                        <div class="min-w-0 flex-1">
                            <h2
                                class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                                @yield('header')
                            </h2>
                        </div>

                        <div class="mt-4 flex sm:ml-4 sm:mt-0">
                            @yield('actions')
                        </div>
                    </div>

                    @yield('content')

                </div>
            </main>
        </div>
    </div>


    <div x-data="{ show: false, message: '', type: 'success' }" x-init="@if (session()->has('success')) message = '{{ session('success') }}';
            type = 'success';
            show = true; @endif
    
    @if (session()->has('error')) message = '{{ session('error') }}';
            type = 'error';
            show = true; @endif
    
    @if ($errors->any()) message = '{{ $errors->first() }}';
            type = 'error';
            show = true; @endif
    
    if (show) {
        setTimeout(() => { show = false }, 5000);
        $nextTick(() => { if (window.refreshIcons) window.refreshIcons() });
    }" x-show="show" x-cloak
        class="fixed bottom-5 right-5 z-[100] min-w-[300px]">
        <div :class="type === 'success' ? 'bg-white border-emerald-500' : 'bg-rose-50 border-rose-500'"
            class="flex items-center p-4 rounded-xl shadow-lg border-l-4 ring-1 ring-black/5">

            <div class="mr-3">
                <template x-if="type === 'success'">
                    <i data-lucide="check-circle" class="text-emerald-500 w-6 h-6"></i>
                </template>
                <template x-if="type === 'error'">
                    <i data-lucide="alert-circle" class="text-rose-500 w-6 h-6"></i>
                </template>
            </div>

            <div class="flex-1">
                <p class="text-sm font-bold text-gray-900" x-text="message"></p>
            </div>

            <button @click="show = false" class="ml-4 text-gray-400 hover:text-gray-600">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

</body>
</html>
