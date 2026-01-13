@extends('layouts.app')

@section('title', $user->name)
@section('header', '') 

@section('content')
<div x-data="{ activeTab: 'overview' }" class="-mt-8">

    <div class="relative">
        <div class="h-64 w-full bg-[#1e1e2d] relative overflow-hidden rounded-3xl">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-brand-500 rounded-full blur-[128px] opacity-20"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-indigo-600 rounded-full blur-[100px] opacity-20"></div>
            
            @if(Auth::id() !== $user->id)
                <a href="{{ url()->previous() }}" class="absolute top-6 left-6 p-2 bg-white/10 hover:bg-white/20 text-white rounded-lg backdrop-blur-sm transition-all">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
            @endif
        </div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
            <div class="-mt-20 sm:-mt-24 bg-white rounded-2xl shadow-lg ring-1 ring-black/5 p-6 sm:p-8 relative z-10">
                <div class="flex flex-col sm:flex-row items-start sm:items-end gap-6">
                    <div class="relative -mt-16 sm:-mt-20 shrink-0">
                        <div class="h-32 w-32 sm:h-40 sm:w-40 rounded-2xl bg-white p-1.5 shadow-xl">
                            <div class="h-full w-full rounded-xl bg-gradient-to-br from-brand-500 to-indigo-600 flex items-center justify-center text-5xl font-bold text-white uppercase select-none">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        </div>
                        
                        <div class="absolute bottom-2 -right-2 bg-white p-1 rounded-full">
                            @if($user->is_active)
                                <span class="flex items-center gap-1 bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full text-xs font-bold border border-white shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                </span>
                            @else
                                <span class="flex items-center gap-1 bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full text-xs font-bold border border-white shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span> Inactive
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex-1 min-w-0 pt-2 sm:pt-0 pb-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ $user->name }}</h1>
                                <p class="text-sm font-medium text-brand-600 mt-1 flex items-center gap-2">
                                    {{ $user->position->title ?? 'No Position' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                @if(Auth::user()->can('update', $user) && Auth::id() !== $user->id)
                                    <a href="{{ route('employees.edit', $user->id) }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:text-brand-600 transition-all">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                        Edit
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-x-6 gap-y-3 text-sm text-gray-500">
                            <div class="flex items-center gap-2">
                                <i data-lucide="building-2" class="w-4 h-4 text-gray-400"></i>
                                {{ $user->company->name ?? 'Global Account' }}
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="mail" class="w-4 h-4 text-gray-400"></i>
                                {{ $user->email }}
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="shield-check" class="w-4 h-4 text-gray-400"></i>
                                {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-10 border-b border-gray-100 flex gap-8">
                    <button @click="activeTab = 'overview'" 
                        class="pb-4 text-sm font-bold border-b-2 transition-colors flex items-center gap-2"
                        :class="activeTab === 'overview' ? 'border-brand-500 text-brand-600' : 'border-transparent text-gray-500 hover:text-gray-800 hover:border-gray-300'">
                        <i data-lucide="layout-grid" class="w-4 h-4"></i> Overview
                    </button>
                    
                    @if(Auth::id() === $user->id)
                    <button @click="activeTab = 'security'" 
                        class="pb-4 text-sm font-bold border-b-2 transition-colors flex items-center gap-2"
                        :class="activeTab === 'security' ? 'border-brand-500 text-brand-600' : 'border-transparent text-gray-500 hover:text-gray-800 hover:border-gray-300'">
                        <i data-lucide="lock" class="w-4 h-4"></i> Security
                    </button>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div x-show="activeTab === 'overview'" x-transition.opacity.duration.300ms class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/30 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide">Work Structure</h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="group flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:border-brand-200 hover:bg-brand-50/30 transition-all">
                            <div class="h-12 w-12 flex-none rounded-full bg-white flex items-center justify-center text-gray-400 ring-1 ring-gray-200 group-hover:text-brand-500 group-hover:ring-brand-100">
                                <i data-lucide="arrow-up-circle" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase">Reports To</p>
                                @if($user->manager)
                                    <a href="{{ route('profile.show', $user->manager->id) }}" class="text-sm font-bold text-gray-900 hover:text-brand-600 hover:underline block mt-0.5">
                                        {{ $user->manager->name }}
                                    </a>
                                    <p class="text-xs text-gray-500">{{ $user->manager->position->title ?? 'Manager' }}</p>
                                @else
                                    <p class="text-sm font-bold text-gray-900 mt-0.5">Top Management</p>
                                    <p class="text-xs text-gray-500">No direct manager</p>
                                @endif
                            </div>
                        </div>

                        <div class="group flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:border-brand-200 hover:bg-brand-50/30 transition-all">
                            <div class="h-12 w-12 flex-none rounded-full bg-white flex items-center justify-center text-gray-400 ring-1 ring-gray-200 group-hover:text-brand-500 group-hover:ring-brand-100">
                                <i data-lucide="users" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase">Team Size</p>
                                <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $user->subordinates->count() }} Members</p>
                                @if($user->subordinates->count() > 0)
                                    <div class="flex -space-x-2 mt-2">
                                        @foreach($user->subordinates->take(4) as $sub)
                                            <div class="h-6 w-6 rounded-full bg-indigo-100 ring-2 ring-white flex items-center justify-center text-[9px] font-bold text-indigo-600" title="{{ $sub->name }}">
                                                {{ substr($sub->name, 0, 1) }}
                                            </div>
                                        @endforeach
                                        @if($user->subordinates->count() > 4)
                                            <div class="h-6 w-6 rounded-full bg-gray-100 ring-2 ring-white flex items-center justify-center text-[9px] font-bold text-gray-500">
                                                +{{ $user->subordinates->count() - 4 }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Activity Log --}}
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/30 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide">Recent Attendance</h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($user->attendances as $attendance)
                            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="flex flex-col items-center justify-center w-12 h-12 bg-gray-50 rounded-lg border border-gray-100">
                                        <span class="text-[10px] font-bold text-gray-400 uppercase">{{ $attendance->date->format('M') }}</span>
                                        <span class="text-lg font-bold text-gray-900">{{ $attendance->date->format('d') }}</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">Work Day</p>
                                        <p class="text-xs text-gray-500 flex items-center gap-2">
                                            <span class="text-emerald-600">{{ $attendance->check_in ? $attendance->check_in->format('H:i') : '--' }}</span>
                                            <i data-lucide="arrow-right" class="w-3 h-3 text-gray-300"></i>
                                            <span class="text-rose-600">{{ $attendance->check_out ? $attendance->check_out->format('H:i') : '--' }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                        {{ $attendance->getFormattedDuration() ?? 'Active' }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center">
                                <p class="text-sm text-gray-500">No attendance records found recently.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Right Column: Quick Stats / Contact --}}
            <div class="space-y-6">
                
                {{-- Quick Stats --}}
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 p-6">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-4">Leave Balance</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-emerald-50 border border-emerald-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-white p-2 rounded-lg text-emerald-600 shadow-sm">
                                    <i data-lucide="palmtree" class="w-4 h-4"></i>
                                </div>
                                <span class="text-sm font-medium text-emerald-900">Vacation</span>
                            </div>
                            <span class="text-lg font-bold text-emerald-700">24 <span class="text-xs font-normal opacity-70">days</span></span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-blue-50 border border-blue-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-white p-2 rounded-lg text-blue-600 shadow-sm">
                                    <i data-lucide="thermometer" class="w-4 h-4"></i>
                                </div>
                                <span class="text-sm font-medium text-blue-900">Sick Leave</span>
                            </div>
                            <span class="text-lg font-bold text-blue-700">12 <span class="text-xs font-normal opacity-70">days</span></span>
                        </div>
                    </div>
                </div>

                {{-- Contact Info --}}
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 p-6">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-4">Contact</h3>
                    <ul class="space-y-4">
                        <li>
                            <p class="text-xs font-medium text-gray-400 uppercase">Work Email</p>
                            <div class="flex items-center gap-2 mt-1">
                                <i data-lucide="mail" class="w-4 h-4 text-brand-500"></i>
                                <a href="mailto:{{ $user->email }}" class="text-sm font-medium text-gray-900 hover:text-brand-600 truncate">
                                    {{ $user->email }}
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        {{-- SECURITY TAB --}}
        @if(Auth::id() === $user->id)
        <div x-show="activeTab === 'security'" x-cloak class="w-full mx-auto">
            <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/30">
                    <h3 class="text-base font-bold text-gray-900">Password & Security</h3>
                    <p class="text-xs text-gray-500 mt-1">Manage your account access credentials.</p>
                </div>
                
                <div class="p-6 sm:p-8">
                    <form action="{{ route('profile.update-password', $user->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Current Password</label>
                            <input type="password" name="current_password" required class="block w-full rounded-xl border-0 py-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm bg-gray-50/50 focus:bg-white transition-all">
                            @error('current_password') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">New Password</label>
                                <input type="password" name="password" required class="block w-full rounded-xl border-0 py-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm bg-gray-50/50 focus:bg-white transition-all">
                                @error('password') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Confirm Password</label>
                                <input type="password" name="password_confirmation" required class="block w-full rounded-xl border-0 py-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm bg-gray-50/50 focus:bg-white transition-all">
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t border-gray-100 mt-6">
                            <button type="submit" class="flex items-center gap-2 rounded-xl bg-gray-900 px-6 py-2.5 text-sm font-bold text-white shadow-lg hover:bg-black transition-all transform hover:-translate-y-0.5">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection