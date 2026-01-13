@extends('layouts.app')

@section('title', 'Edit Absence')
@section('header', 'Edit Absence Record')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    
    <form action="{{ route('absences.update', $absence->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="md:grid md:grid-cols-3 md:gap-6">
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-semibold leading-6 text-gray-900">Edit Details</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Update the details for {{ $absence->user->name }}'s absence.
                    </p>
                </div>
            </div>

            <div class="mt-5 md:col-span-2 md:mt-0">
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-900/5 p-6 sm:p-8">
                    <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                        
                        <div class="sm:col-span-4">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Employee</label>
                            <input type="text" disabled value="{{ $absence->user->name }}" class="mt-2 block w-full rounded-xl border-0 py-3 pl-3 text-gray-500 ring-1 ring-inset ring-gray-200 bg-gray-100 sm:text-sm sm:leading-6 cursor-not-allowed">
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Date</label>
                            <input type="date" name="date" required value="{{ old('date', $absence->date->format('Y-m-d')) }}" class="mt-2 block w-full rounded-xl border-0 py-3 pl-3 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/50 focus:bg-white transition-all">
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                            <select name="type" required class="mt-2 block w-full rounded-xl border-0 py-3 pl-3 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/50 focus:bg-white transition-all">
                                <option value="sick" {{ $absence->type == 'sick' ? 'selected' : '' }}>Sick Leave</option>
                                <option value="unpaid" {{ $absence->type == 'unpaid' ? 'selected' : '' }}>Unpaid / No Show</option>
                                <option value="emergency" {{ $absence->type == 'emergency' ? 'selected' : '' }}>Family Emergency</option>
                                <option value="other" {{ $absence->type == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="sm:col-span-6">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Notes / Reason</label>
                            <div class="mt-2">
                                <textarea name="notes" rows="3" class="block w-full rounded-xl border-0 py-3 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/50 focus:bg-white transition-all">{{ old('notes', $absence->notes) }}</textarea>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-x-4 border-t border-gray-200 pt-6">
            <a href="{{ route('absences.index') }}" class="text-sm font-semibold leading-6 text-gray-700 hover:text-gray-900">Cancel</a>
            <button type="submit" class="flex items-center gap-2 rounded-xl bg-brand-500 px-8 py-3 text-sm font-bold text-white shadow-lg shadow-brand-500/20 hover:bg-brand-600 hover:-translate-y-0.5 transition-all duration-200">
                <i data-lucide="save" class="w-4 h-4"></i>
                Update Record
            </button>
        </div>

    </form>
</div>
@endsection