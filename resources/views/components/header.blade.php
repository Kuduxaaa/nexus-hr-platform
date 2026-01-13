<header class="sticky top-0 z-20 flex min-h-[64px] items-center gap-x-4 border-b border-gray-200 bg-white px-4 py-3 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
    
    <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden hover:text-brand-600 transition-colors" @click="sidebarOpen = true">
        <span class="sr-only">Open sidebar</span>
        <i data-lucide="menu" class="w-6 h-6"></i>
    </button>

    <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
        <form class="relative flex flex-1" action="#" method="GET">
            <label for="search-field" class="sr-only">Search...</label>
            <div class="relative w-full text-gray-400 focus-within:text-gray-600">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                </div>
                <input id="search-field" class="block h-full w-full border-0 py-0 pl-10 pr-0 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm bg-transparent" placeholder="Search..." type="search" name="search">
            </div>
        </form>
        
        <div class="flex items-center gap-x-3 lg:gap-x-6">
            <button type="button" class="-m-2.5 p-2.5 text-gray-400 hover:text-brand-500 transition-colors relative">
                <span class="sr-only">View notifications</span>
                <i data-lucide="bell" class="w-6 h-6"></i>
                <span class="absolute top-2 right-2.5 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
            </button>
            
            <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-200" aria-hidden="true"></div>

            @if(Auth::user()->company)
            <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-50 border border-brand-100">
                <i data-lucide="building" class="w-4 h-4 text-brand-600"></i>
                <span class="text-sm font-semibold text-brand-700 max-w-[150px] truncate">{{ Auth::user()->company->name }}</span>
            </div>
            @endif
        </div>
    </div>
</header>