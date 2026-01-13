@extends('layouts.app')

@section('title', 'My Attendance')

@section('header')
    <div class="flex items-center gap-x-3">
        <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 shadow-sm">
            <i data-lucide="clock" class="h-5 w-5"></i>
        </div>
        <div>
            <h2 class="text-lg font-bold text-gray-900 leading-tight">My Attendance</h2>
            <p class="text-xs text-gray-500">History & Stats for {{ now()->format('F Y') }}</p>
        </div>
    </div>
@endsection

@section('content')

    {{-- Personal Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        {{-- Days Present --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5 flex items-center justify-between group hover:shadow-md hover:ring-indigo-200 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Days Present</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['days_present'] }}</p>
                    <span class="text-xs font-medium text-gray-500">this month</span>
                </div>
            </div>
            <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <i data-lucide="calendar-check" class="w-6 h-6"></i>
            </div>
        </div>

        {{-- Avg Hours --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5 flex items-center justify-between group hover:shadow-md hover:ring-emerald-200 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Avg. Work Hours</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['average_hours'] }}</p>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Hrs/Day</span>
                </div>
            </div>
            <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="watch" class="w-6 h-6"></i>
            </div>
        </div>

        {{-- Late Arrivals --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5 flex items-center justify-between group hover:shadow-md hover:ring-rose-200 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Late Arrivals</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['late_arrivals'] }}</p>
                    @if($stats['late_arrivals'] == 0)
                        <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Perfect!</span>
                    @else
                        <span class="text-xs font-medium text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full">Try better</span>
                    @endif
                </div>
            </div>
            <div class="h-12 w-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    {{-- History List --}}
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Activity</h3>
        </div>
        
        @if($attendances->isEmpty())
            <div class="p-12 text-center">
                <div class="mx-auto h-16 w-16 rounded-full bg-gray-50 flex items-center justify-center mb-4">
                    <i data-lucide="history" class="h-8 w-8 text-gray-400"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">No records yet</h3>
                <p class="mt-1 text-sm text-gray-500">Your attendance history will appear here.</p>
            </div>
        @else
            <ul role="list" class="divide-y divide-gray-100">
                @foreach($attendances as $record)
                    <li class="relative flex justify-between gap-x-6 px-6 py-5 hover:bg-gray-50 transition-colors">
                        <div class="flex min-w-0 gap-x-4">
                            <div class="flex-auto min-w-0">
                                <p class="text-sm font-semibold leading-6 text-gray-900 flex items-center gap-2">
                                    {{ $record->date->format('l, F jS') }}
                                    @if($record->date->isToday())
                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">Today</span>
                                    @endif
                                </p>
                                <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                                    <span class="flex items-center gap-1">
                                        <i data-lucide="log-in" class="w-3 h-3 text-emerald-500"></i> 
                                        {{ $record->check_in ? $record->check_in->format('H:i') : '--:--' }}
                                    </span>
                                    <span class="text-gray-300">|</span>
                                    <span class="flex items-center gap-1">
                                        <i data-lucide="log-out" class="w-3 h-3 text-rose-500"></i> 
                                        {{ $record->check_out ? $record->check_out->format('H:i') : '--:--' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-x-4">
                            <div class="hidden sm:flex sm:flex-col sm:items-end">
                                <p class="text-sm leading-6 text-gray-900 font-bold">
                                    {{ $record->getFormattedDuration() ?? 'Active' }}
                                </p>
                                @if(!$record->check_out)
                                    <p class="mt-1 text-xs leading-5 text-emerald-500 font-medium animate-pulse">Working now</p>
                                @else
                                    <p class="mt-1 text-xs leading-5 text-gray-500">Total duration</p>
                                @endif
                            </div>
                            <i data-lucide="chevron-right" class="h-5 w-5 flex-none text-gray-400"></i>
                        </div>
                    </li>
                @endforeach
            </ul>
            
            @if($attendances->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $attendances->links() }}
                </div>
            @endif
        @endif
    </div>

@endsection