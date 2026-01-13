@extends('layouts.app')

@section('title', 'Record Absence')
@section('header', 'Record Absence')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    
    <form action="{{ route('absences.store') }}" method="POST">
        @csrf

        <div class="md:grid md:grid-cols-3 md:gap-6">
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-semibold leading-6 text-gray-900">Absence Details</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Log an unplanned absence for an employee.
                    </p>
                </div>
            </div>

            <div class="mt-5 md:col-span-2 md:mt-0">
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-900/5 p-6 sm:p-8">
                    <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                        
                        <div class="sm:col-span-4">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Employee</label>
                            <div class="mt-2 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i data-lucide="user" class="w-5 h-5"></i>
                                </div>
                                <select name="user_id" required class="block w-full rounded-xl border-0 py-3 pl-10 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/50 focus:bg-white transition-all">
                                    <option value="" disabled selected>Select Employee</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('user_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Date</label>
                            <input type="date" name="date" required value="{{ old('date', date('Y-m-d')) }}" class="mt-2 block w-full rounded-xl border-0 py-3 pl-3 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/50 focus:bg-white transition-all">
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                            <select name="type" required class="mt-2 block w-full rounded-xl border-0 py-3 pl-3 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/50 focus:bg-white transition-all">
                                <option value="sick">Sick Leave</option>
                                <option value="unpaid">Unpaid / No Show</option>
                                <option value="emergency">Family Emergency</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="sm:col-span-6">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Notes / Reason</label>
                            <div class="mt-2">
                                <textarea name="notes" rows="3" class="block w-full rounded-xl border-0 py-3 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/50 focus:bg-white transition-all">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-x-4 border-t border-gray-200 pt-6">
            <a href="{{ route('absences.index') }}" class="text-sm font-semibold leading-6 text-gray-700 hover:text-gray-900">Cancel</a>
            <button type="submit" class="flex items-center gap-2 rounded-xl bg-brand-500 px-8 py-3 text-sm font-bold text-white shadow-lg shadow-brand-500/20 hover:bg-brand-600 hover:-translate-y-0.5 transition-all duration-200">
                <i data-lucide="check" class="w-4 h-4"></i>
                Save Record
            </button>
        </div>

    </form>
</div>
@endsection