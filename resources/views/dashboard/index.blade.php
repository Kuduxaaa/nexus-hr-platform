@extends('layouts.app')

@section('title', 'Dashboard')

@section('header')
    <div class="flex items-center gap-x-3">
        <span>Overview</span>
        @if(Auth::user()->company)
            <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700 ring-1 ring-inset ring-brand-600/20">
                {{ Auth::user()->company->name }}
            </span>
        @endif
    </div>
@endsection

@section('content')
    
    @if(Auth::user()->isAdmin())
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <x-stats-card title="Total Companies" count="{{ $data['companies_count'] }}" color="brand">
                <i data-lucide="building-2" class="h-6 w-6"></i>
            </x-stats-card>
            <x-stats-card title="Total Users" count="{{ $data['total_users'] }}" color="emerald">
                <i data-lucide="users" class="h-6 w-6"></i>
            </x-stats-card>
            <x-stats-card title="Global Vacancies" count="{{ $data['active_vacancies'] }}" color="amber">
                <i data-lucide="briefcase" class="h-6 w-6"></i>
            </x-stats-card>
        </div>
    
    @elseif(Auth::user()->isCompanyAdmin() || Auth::user()->isHr())
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <x-stats-card title="Active Vacancies" count="{{ $data['active_vacancies'] }}" color="brand">
                <i data-lucide="briefcase" class="h-6 w-6"></i>
            </x-stats-card>

            <x-stats-card title="Employees" count="{{ $data['employees_count'] }}" color="emerald">
                <i data-lucide="users" class="h-6 w-6"></i>
            </x-stats-card>

            <x-stats-card title="Pending Leaves" count="{{ $data['pending_leaves'] }}" color="amber">
                <i data-lucide="calendar-clock" class="h-6 w-6"></i>
            </x-stats-card>

            <x-stats-card title="Present Today" count="{{ $data['todays_attendance'] }}" color="blue">
                <i data-lucide="user-check" class="h-6 w-6"></i>
            </x-stats-card>
        </div>

        <div class="mt-10">
            <h3 class="text-base font-semibold leading-6 text-gray-900 mb-5">Quick Actions</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <a href="{{ route('vacancies.create') }}" class="relative block w-full rounded-xl border-2 border-dashed border-gray-300 p-8 text-center hover:border-brand-500 hover:bg-brand-50/50 focus:outline-none transition-all duration-200 group">
                    <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-gray-50 group-hover:bg-brand-100 transition-colors">
                        <i data-lucide="plus" class="h-5 w-5 text-gray-400 group-hover:text-brand-600"></i>
                    </div>
                    <span class="mt-2 block text-sm font-semibold text-gray-900">Post New Vacancy</span>
                </a>
                
                <a href="{{ route('employees.create') }}" class="relative block w-full rounded-xl border-2 border-dashed border-gray-300 p-8 text-center hover:border-emerald-500 hover:bg-emerald-50/50 focus:outline-none transition-all duration-200 group">
                    <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-gray-50 group-hover:bg-emerald-100 transition-colors">
                        <i data-lucide="user-plus" class="h-5 w-5 text-gray-400 group-hover:text-emerald-600"></i>
                    </div>
                    <span class="mt-2 block text-sm font-semibold text-gray-900">Add Employee</span>
                </a>
            </div>
        </div>

    @else
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-900/5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="truncate text-sm font-medium text-slate-500">Today's Status</p>
                        @if($data['my_attendance_today'] && $data['my_attendance_today']->check_out)
                            <p class="mt-2 text-lg font-bold text-slate-900">Checked Out</p>
                            <p class="text-xs text-green-600">Completed</p>
                        @elseif($data['my_attendance_today'])
                            <p class="mt-2 text-lg font-bold text-brand-600">Checked In</p>
                            <p class="text-xs text-brand-500">
                                Since {{ $data['my_attendance_today']->check_in->format('H:i') }}
                            </p>
                        @else
                            <p class="mt-2 text-lg font-bold text-slate-400">Not Checked In</p>
                        @endif
                    </div>
                    
                    <div>
                        @if(!$data['my_attendance_today'])
                            <form action="{{ route('attendance.checkin') }}" method="POST">
                                @csrf
                                <button class="flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-bold transition-colors">
                                    <i data-lucide="log-in" class="w-4 h-4"></i> Check In
                                </button>
                            </form>
                        @elseif(!$data['my_attendance_today']->check_out)
                            <form action="{{ route('attendance.checkout') }}" method="POST">
                                @csrf
                                <button class="flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold transition-colors">
                                    <i data-lucide="log-out" class="w-4 h-4"></i> Check Out
                                </button>
                            </form>
                        @else
                            <div class="h-10 w-10 flex items-center justify-center rounded-full bg-green-100 text-green-600">
                                <i data-lucide="check" class="w-6 h-6"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <x-stats-card title="Vacation Days Left" count="{{ $data['vacation_days_left'] }}" color="purple">
                <i data-lucide="palmtree" class="h-6 w-6"></i>
            </x-stats-card>

            <x-stats-card title="My Pending Requests" count="{{ $data['my_pending_leaves'] }}" color="amber">
                <i data-lucide="clock" class="h-6 w-6"></i>
            </x-stats-card>
        </div>

        <div class="mt-10">
            <h3 class="text-base font-semibold leading-6 text-gray-900 mb-5">Self Service</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <a href="{{ route('leaves.index') }}" class="relative block w-full rounded-xl border-2 border-dashed border-gray-300 p-8 text-center hover:border-brand-500 hover:bg-brand-50/50 focus:outline-none transition-all duration-200 group">
                    <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-gray-50 group-hover:bg-brand-100 transition-colors">
                        <i data-lucide="calendar-plus" class="h-5 w-5 text-gray-400 group-hover:text-brand-600"></i>
                    </div>
                    <span class="mt-2 block text-sm font-semibold text-gray-900">Request Leave</span>
                </a>
            </div>
        </div>
    @endif

@endsection