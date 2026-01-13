<div 
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
    class="fixed inset-y-0 left-0 z-50 w-[265px] bg-brand-sidebar text-white transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 shadow-xl flex flex-col"
>
    <div class="flex h-20 shrink-0 items-center px-6 border-b border-gray-700/50">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-xl bg-brand-500 flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-brand-500/30">
                <i data-lucide="layers" class="w-6 h-6"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xl font-bold tracking-wide text-white leading-none">NEXUS</span>
                <span class="text-[10px] text-gray-400 uppercase tracking-[0.2em] font-semibold mt-1">HR Platform</span>
            </div>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-4 py-8 sidebar-scroll flex flex-col gap-y-8">
        <div>
            <p class="px-2 text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Main</p>
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/25' : 'text-gray-400 hover:bg-brand-sidebar-hover hover:text-white' }} group flex items-center gap-x-3 rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'group-hover:text-brand-500 transition-colors' }}"></i>
                    Dashboard
                </a>
            </div>
        </div>

        <div>
            <p class="px-2 text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">My Workspace</p>
            <div class="space-y-1">
                
                @if(!Auth::user()->isCompanyAdmin() && !Auth::user()->isAdmin())
                    <a href="{{ route('attendance.my') }}" class="{{ request()->routeIs('attendance.my') ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/25' : 'text-gray-400 hover:bg-brand-sidebar-hover hover:text-white' }} group flex items-center gap-x-3 rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200">
                        <i data-lucide="clock" class="w-5 h-5 {{ request()->routeIs('attendance.my') ? 'text-white' : 'group-hover:text-brand-500 transition-colors' }}"></i>
                        My Attendance
                    </a>
                @endif

                <a href="{{ route('leaves.index') }}" class="{{ request()->routeIs('leaves.index') ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/25' : 'text-gray-400 hover:bg-brand-sidebar-hover hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200">
                    <div class="flex items-center gap-x-3">
                        <i data-lucide="calendar-plus" class="w-5 h-5 {{ request()->routeIs('leaves.index') ? 'text-white' : 'group-hover:text-brand-500 transition-colors' }}"></i>
                        @if(Auth::user()->isEmployee()) My Leaves @else Leave Requests @endif
                    </div>

                    @if(Auth::user()->canApproveLeaves() && isset($pendingLeavesCount) && $pendingLeavesCount > 0)
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-500 text-[10px] font-bold text-white shadow-sm">{{ $pendingLeavesCount }}</span>
                    @endif
                </a>

                <a href="{{ route('profile.me') }}" class="{{ request()->routeIs('profile.me') ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/25' : 'text-gray-400 hover:bg-brand-sidebar-hover hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200">
                    <div class="flex items-center gap-x-3">
                        <i data-lucide="user" class="w-5 h-5 {{ request()->routeIs('profile.me') ? 'text-white' : 'group-hover:text-brand-500 transition-colors' }}"></i> 
                        My Profile
                    </div>
                </a>
            </div>
        </div>

        @if(Auth::user()->canApproveLeaves())
        <div>
            <p class="px-2 text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Management</p>
            <div class="space-y-1">
                
                <a href="{{ route('vacancies.index') }}" class="{{ request()->routeIs('vacancies.*') ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/25' : 'text-gray-400 hover:bg-brand-sidebar-hover hover:text-white' }} group flex items-center gap-x-3 rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200">
                    <i data-lucide="briefcase" class="w-5 h-5 {{ request()->routeIs('vacancies.*') ? 'text-white' : 'group-hover:text-brand-500 transition-colors' }}"></i>
                    Vacancies
                </a>

                <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/25' : 'text-gray-400 hover:bg-brand-sidebar-hover hover:text-white' }} group flex items-center gap-x-3 rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200">
                    <i data-lucide="users" class="w-5 h-5 {{ request()->routeIs('employees.*') ? 'text-white' : 'group-hover:text-brand-500 transition-colors' }}"></i>
                    Employees
                </a>

                <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.index') ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/25' : 'text-gray-400 hover:bg-brand-sidebar-hover hover:text-white' }} group flex items-center gap-x-3 rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200">
                    <i data-lucide="clipboard-list" class="w-5 h-5 {{ request()->routeIs('attendance.index') ? 'text-white' : 'group-hover:text-brand-500 transition-colors' }}"></i>
                    Attendance Report
                </a>

                <a href="{{ route('absences.index') }}" class="{{ request()->routeIs('absences.*') ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/25' : 'text-gray-400 hover:bg-brand-sidebar-hover hover:text-white' }} group flex items-center gap-x-3 rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200">
                    <i data-lucide="user-x" class="w-5 h-5 {{ request()->routeIs('absences.*') ? 'text-white' : 'group-hover:text-brand-500 transition-colors' }}"></i>
                    Absences
                </a>

            </div>
        </div>
        @endif

        @if(Auth::user()->hasGlobalAccess() || Auth::user()->isCompanyAdmin())
        <div>
            <p class="px-2 text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Administration</p>
            <div class="space-y-1">
                <a href="{{ route('companies.index') }}" 
                   class="{{ request()->routeIs('companies.*') ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/25' : 'text-gray-400 hover:bg-brand-sidebar-hover hover:text-white' }} group flex items-center gap-x-3 rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200">
                    
                    <i data-lucide="building-2" class="w-5 h-5 {{ request()->routeIs('companies.*') ? 'text-white' : 'group-hover:text-brand-500 transition-colors' }}"></i>
                    
                    @if(Auth::user()->hasGlobalAccess())
                        Companies
                    @else
                        Company Settings
                    @endif
                </a>
            </div>
        </div>
        @endif

    </nav>

    <div class="border-t border-gray-700/50 p-4 bg-[#151521]">
        <div class="flex items-center justify-between group cursor-pointer rounded-xl p-2 hover:bg-brand-sidebar-hover transition-colors">
            <a href="{{ route('profile.me') }}" class="flex items-center gap-3 flex-1 min-w-0">
                <div class="h-10 w-10 rounded-lg bg-gray-700 border border-gray-600 flex items-center justify-center text-white font-bold overflow-hidden relative">
                    <span class="z-10">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    <div class="absolute inset-0 bg-gradient-to-tr from-brand-500/20 to-transparent"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</p>
                </div>
            </a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-gray-500 hover:text-white hover:bg-red-500/20 p-2 rounded-lg transition-all" title="Logout">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </button>
            </form>
        </div>
    </div>
</div>