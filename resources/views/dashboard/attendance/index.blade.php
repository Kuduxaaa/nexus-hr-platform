@extends('layouts.app')

@section('title', 'Attendance Report')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
        <div class="flex items-center gap-x-3">
            <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 shadow-sm">
                <i data-lucide="clipboard-list" class="h-5 w-5"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900 leading-tight">Attendance Report</h2>
                <p class="text-xs text-gray-500">Monitor employee check-ins and check-outs</p>
            </div>
        </div>

        {{-- Date Filter Form --}}
        <form action="{{ route('attendance.index') }}" method="GET" class="flex items-center gap-2 bg-white p-1 rounded-lg shadow-sm ring-1 ring-gray-200">
            <div class="pl-3 text-gray-400">
                <i data-lucide="calendar" class="w-4 h-4"></i>
            </div>
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" 
                class="border-0 bg-transparent py-1.5 pl-2 pr-3 text-sm text-gray-600 focus:ring-0 cursor-pointer font-medium">
        </form>
    </div>
@endsection

@section('content')
    
    {{-- Stats Overview --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Card 1: Present --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5 flex items-center justify-between group hover:shadow-md hover:ring-emerald-200 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Present Today</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <p class="text-3xl font-bold text-gray-900">{{ $presentCount }}</p>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">On site</span>
                </div>
            </div>
            <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                <i data-lucide="user-check" class="w-6 h-6"></i>
            </div>
        </div>

        {{-- Card 2: On Leave --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5 flex items-center justify-between group hover:shadow-md hover:ring-amber-200 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">On Leave</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <p class="text-3xl font-bold text-gray-900">{{ $onLeaveCount }}</p>
                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Approved</span>
                </div>
            </div>
            <div class="h-12 w-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300">
                <i data-lucide="palmtree" class="w-6 h-6"></i>
            </div>
        </div>

        {{-- Card 3: Absent / Late --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5 flex items-center justify-between group hover:shadow-md hover:ring-rose-200 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Absent / Late</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <p class="text-3xl font-bold text-gray-900">{{ $absentCount }}</p>
                    <span class="text-xs font-medium text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full">Action needed</span>
                </div>
            </div>
            <div class="h-12 w-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                <i data-lucide="user-x" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    {{-- Attendance Table --}}
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        @if($attendances->isEmpty())
            <div class="p-12 text-center">
                <div class="mx-auto h-16 w-16 rounded-full bg-gray-50 flex items-center justify-center mb-4">
                    <i data-lucide="calendar-off" class="h-8 w-8 text-gray-400"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">No attendance records</h3>
                <p class="mt-1 text-sm text-gray-500">No one has checked in for this date yet.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time In</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time Out</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($attendances as $record)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-9 w-9 flex-shrink-0">
                                            <div class="h-9 w-9 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs border border-indigo-100">
                                                {{ substr($record->user->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $record->user->name }}</div>
                                            <div class="text-xs text-gray-500 flex gap-1">
                                                {{ $record->user->position->title ?? 'Employee' }}
                                                @if(Auth::user()->isAdmin())
                                                    <span class="text-gray-300">|</span>
                                                    <span class="text-brand-600">
                                                        {{ $record->user->company?->name ?? 'Global' }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5 text-sm text-gray-700">
                                        <i data-lucide="log-in" class="w-4 mr-2 h-4 text-emerald-500"></i>
                                        {{ $record->check_in->format('H:i') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($record->check_out)
                                        <div class="flex items-center gap-1.5 text-sm text-gray-700">
                                            <i data-lucide="log-out" class="w-4 mr-2 h-4 text-rose-500"></i>
                                            {{ $record->check_out->format('H:i') }}
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">-- : --</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $record->getFormattedDuration() ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @if(!$record->check_out)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                            <span class="relative flex h-2 w-2">
                                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                              <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                            </span>
                                            Working
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                            Completed
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $attendances->appends(['date' => $date])->links() }}
            </div>
        @endif
    </div>

@endsection