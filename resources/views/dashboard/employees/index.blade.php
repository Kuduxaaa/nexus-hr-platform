@extends('layouts.app')

@section('title', 'Employees')

@section('header')
    <div class="flex items-center gap-x-3">
        <div class="h-10 w-10 rounded-xl bg-brand-50 flex items-center justify-center text-brand-600 shadow-sm">
            <i data-lucide="users" class="h-5 w-5"></i>
        </div>
        <div>
            <h2 class="text-lg font-bold text-gray-900 leading-tight">Team Members</h2>
            <p class="text-xs text-gray-500">Manage your organization structure</p>
        </div>
    </div>
@endsection

@section('actions')
    <a href="{{ route('employees.create') }}" class="flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition-all shadow-lg shadow-brand-500/20 transform hover:-translate-y-0.5">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        Add Employee
    </a>
@endsection

@section('content')
<div x-data="{ viewMode: 'list' }" class="space-y-6">

    {{-- View Switcher --}}
    <div class="flex items-center justify-between">
        <div class="bg-gray-100/80 p-1 rounded-xl inline-flex shadow-inner ring-1 ring-gray-200">
            <button @click="viewMode = 'list'" 
                :class="viewMode === 'list' ? 'bg-white text-brand-600 shadow-sm ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700'"
                class="px-4 py-1.5 rounded-lg text-sm font-semibold transition-all flex items-center gap-2">
                <i data-lucide="list" class="w-4 h-4"></i> List
            </button>
            <button @click="viewMode = 'tree'" 
                :class="viewMode === 'tree' ? 'bg-white text-brand-600 shadow-sm ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700'"
                class="px-4 py-1.5 rounded-lg text-sm font-semibold transition-all flex items-center gap-2">
                <i data-lucide="git-fork" class="w-4 h-4"></i> Org Chart
            </button>
        </div>
    </div>

    {{-- LIST VIEW --}}
    <div x-show="viewMode === 'list'" x-transition.opacity class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Role & Position</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Reports To</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($employees as $employee)
                        <tr class="group hover:bg-gray-50/80 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('profile.show', $employee->id) }}" class="flex items-center gap-4 group/profile">
                                    <div class="relative h-10 w-10 flex-shrink-0">
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-brand-50 to-indigo-50 text-brand-600 flex items-center justify-center font-bold text-sm border border-brand-100 group-hover/profile:scale-105 transition-transform duration-200 shadow-sm">
                                            {{ substr($employee->name, 0, 1) }}
                                        </div>
                                        @if($employee->is_active)
                                            <span class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2 ring-white" title="Active"></span>
                                        @else
                                            <span class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-gray-400 ring-2 ring-white" title="Inactive"></span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900 group-hover/profile:text-brand-600 transition-colors">{{ $employee->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $employee->email }}</div>
                                    </div>
                                </a>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-col gap-1">
                                    <span class="text-sm text-gray-900 font-medium">{{ $employee->position->title ?? 'No Position' }}</span>
                                    <span class="inline-flex w-fit items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider
                                        {{ $employee->role === 'hr' ? 'bg-purple-50 text-purple-700 ring-1 ring-inset ring-purple-600/20' : 
                                           ($employee->role === 'company_admin' ? 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-600/20' : 'bg-gray-50 text-gray-600 ring-1 ring-inset ring-gray-500/10') }}">
                                        {{ str_replace('_', ' ', $employee->role) }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($employee->manager)
                                    <a href="{{ route('profile.show', $employee->manager->id) }}" class="flex items-center gap-2 group/manager hover:bg-white hover:shadow-sm hover:ring-1 hover:ring-gray-200 p-1.5 -ml-1.5 rounded-lg transition-all w-fit">
                                        <div class="h-6 w-6 rounded-full bg-gray-100 flex items-center justify-center text-[10px] font-bold text-gray-500">
                                            {{ substr($employee->manager->name, 0, 1) }}
                                        </div>
                                        <span class="group-hover/manager:text-gray-900 transition-colors">{{ $employee->manager->name }}</span>
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-amber-50 text-amber-700 text-xs font-medium border border-amber-100">
                                        <i data-lucide="crown" class="w-3 h-3"></i> Top Level
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $employee->created_at->format('M d, Y') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    <a href="{{ route('employees.edit', $employee->id) }}" class="p-2 rounded-lg text-gray-400 hover:text-brand-600 hover:bg-brand-50 transition-colors" title="Edit">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    
                                    @if(Auth::id() !== $employee->id)
                                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Remove this employee?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="bg-gray-50 rounded-full p-4 mb-3">
                                        <i data-lucide="users" class="w-8 h-8 text-gray-400"></i>
                                    </div>
                                    <h3 class="text-sm font-medium text-gray-900">No employees found</h3>
                                    <p class="text-xs text-gray-500 mt-1">Start building your team by adding a new employee.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($employees->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $employees->links() }}
            </div>
        @endif
    </div>

    <div x-show="viewMode === 'tree'" x-cloak x-transition.opacity class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 p-8 min-h-[400px]">
        @if($orgChart->isEmpty())
            <div class="text-center py-16">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                    <i data-lucide="git-merge" class="w-8 h-8 text-gray-400"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Structure not defined</h3>
                <p class="text-gray-500 mt-1">Assign managers to employees to see the hierarchy here.</p>
            </div>
        @else
            <div class="max-w-4xl mx-auto">
                <div class="flex items-center gap-2 mb-8 pb-4 border-b border-gray-100">
                    <i data-lucide="git-fork" class="w-5 h-5 text-gray-400"></i>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Organization Structure</h3>
                </div>
                
                @foreach($orgChart as $rootEmployee)
                    <x-org-node :employee="$rootEmployee" />
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection