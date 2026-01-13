@extends('layouts.app')

@section('title', 'Edit Employee')
@section('header')
    <div class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-full bg-brand-500 flex items-center justify-center text-white font-bold text-lg shadow-md shadow-brand-500/20">
            {{ substr($employee->name, 0, 1) }}
        </div>
        <span>Edit Profile: {{ $employee->name }}</span>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto py-6">
    
    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="md:grid md:grid-cols-3 md:gap-6">
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-semibold leading-6 text-gray-900">Personal Information</h3>
                    <p class="mt-1 text-sm text-gray-500">Update the employee's basic contact details.</p>
                </div>
            </div>

            <div class="mt-5 md:col-span-2 md:mt-0">
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-900/5 p-6 sm:p-8">
                    <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                        
                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Full Name</label>
                            <div class="mt-2 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i data-lucide="user" class="w-5 h-5"></i>
                                </div>
                                <input type="text" name="name" required value="{{ old('name', $employee->name) }}" class="block w-full rounded-xl border-0 py-3 pl-10 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-brand-500 sm:text-sm bg-gray-50/50 focus:bg-white transition-all">
                            </div>
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Email Address</label>
                            <div class="mt-2 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i data-lucide="mail" class="w-5 h-5"></i>
                                </div>
                                <input type="email" name="email" required value="{{ old('email', $employee->email) }}" class="block w-full rounded-xl border-0 py-3 pl-10 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-brand-500 sm:text-sm bg-gray-50/50 focus:bg-white transition-all">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="hidden sm:block" aria-hidden="true"><div class="py-8"><div class="border-t border-gray-100"></div></div></div>

        <div class="md:grid md:grid-cols-3 md:gap-6">
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-semibold leading-6 text-gray-900">System Role & Hierarchy</h3>
                    <p class="mt-1 text-sm text-gray-500">Manage permissions and reporting lines.</p>
                </div>
            </div>

            <div class="mt-5 md:col-span-2 md:mt-0">
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-900/5 p-6 sm:p-8">
                    <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                        
                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium leading-6 text-gray-900">System Role</label>
                            <select name="role" class="mt-2 block w-full rounded-xl border-0 py-3 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-brand-500 sm:text-sm bg-gray-50/50 focus:bg-white transition-all">
                                <option value="employee" {{ $employee->role == 'employee' ? 'selected' : '' }}>Employee</option>
                                <option value="hr" {{ $employee->role == 'hr' ? 'selected' : '' }}>HR Manager</option>
                                <option value="company_admin" {{ $employee->role == 'company_admin' ? 'selected' : '' }}>Company Admin</option>
                            </select>
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Job Position</label>
                            <div class="mt-2 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i data-lucide="briefcase" class="w-5 h-5"></i>
                                </div>
                                <input 
                                    type="text" 
                                    name="position_title" 
                                    required 
                                    value="{{ old('position_title', $employee->position?->title) }}" 
                                    list="position-suggestions"
                                    class="block w-full rounded-xl border-0 py-3 pl-10 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-brand-500 sm:text-sm bg-gray-50/50 focus:bg-white transition-all"
                                >
                                <datalist id="position-suggestions">
                                    @foreach($positions as $position)
                                        <option value="{{ $position->title }}">
                                    @endforeach
                                </datalist>
                            </div>
                        </div>

                        <div class="sm:col-span-6">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Direct Manager</label>
                            <select name="manager_id" class="mt-2 block w-full rounded-xl border-0 py-3 pl-3 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-brand-500 sm:text-sm bg-gray-50/50 focus:bg-white transition-all">
                                <option value="">No Manager (Top Level)</option>
                                @foreach($managers as $manager)
                                    <option value="{{ $manager->id }}" {{ $employee->manager_id == $manager->id ? 'selected' : '' }}>
                                        {{ $manager->name }} - {{ $manager->position_label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-x-4 border-t border-gray-200 pt-6">
            <a href="{{ route('employees.index') }}" class="text-sm font-semibold leading-6 text-gray-700 hover:text-gray-900">Cancel</a>
            <button type="submit" class="flex items-center gap-2 rounded-xl bg-brand-500 px-8 py-3 text-sm font-bold text-white shadow-lg shadow-brand-500/20 hover:bg-brand-600 hover:-translate-y-0.5 transition-all duration-200">
                <i data-lucide="save" class="w-4 h-4"></i>
                Save Changes
            </button>
        </div>

    </form>
</div>
@endsection