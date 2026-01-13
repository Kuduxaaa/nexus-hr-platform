@extends('layouts.app')

@section('title', 'Companies')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
        <div class="flex items-center gap-x-3">
            <div class="h-10 w-10 rounded-xl bg-white shadow-sm ring-1 ring-gray-200 flex items-center justify-center text-brand-600">
                <i data-lucide="building-2" class="h-5 w-5"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900 leading-tight">Companies</h2>
                <p class="text-xs text-gray-500">Manage tenants and subscriptions</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="relative hidden sm:block">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" placeholder="Search companies..." class="pl-9 pr-4 py-2 rounded-lg border-0 bg-white ring-1 ring-gray-200 text-sm focus:ring-2 focus:ring-brand-500 shadow-sm transition-all w-64">
            </div>

            <a href="{{ route('companies.create') }}" class="flex items-center gap-2 bg-gray-900 hover:bg-black text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-gray-900/20 transition-all transform hover:-translate-y-0.5">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Add Company</span>
                <span class="sm:hidden">Add</span>
            </a>
        </div>
    </div>
@endsection

@section('content')
    
    @if($companies->isEmpty())
        <div class="rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-slate-900/5">
            <div class="mx-auto h-24 w-24 rounded-full bg-brand-50 flex items-center justify-center mb-6">
                <i data-lucide="building" class="h-10 w-10 text-brand-500"></i>
            </div>
            <h3 class="mt-2 text-lg font-semibold text-gray-900">No companies yet</h3>
            <p class="mt-1 text-sm text-gray-500 max-w-sm mx-auto">Get started by creating a new tenant company. They will get their own isolated workspace.</p>
            <div class="mt-6">
                <a href="{{ route('companies.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Create First Company
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($companies as $company)
                <div class="group relative flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition-all hover:-translate-y-1 hover:shadow-lg hover:ring-brand-200">
                    
                    <div class="relative p-6 pb-4">
                        <div class="absolute top-4 right-4 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('companies.edit', $company->id) }}" class="p-1.5 rounded-lg bg-white text-gray-400 hover:text-brand-600 hover:bg-brand-50 shadow-sm ring-1 ring-gray-100 transition-colors" title="Settings">
                                <i data-lucide="settings-2" class="w-4 h-4"></i>
                            </a>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="shrink-0 relative">
                                @if($company->logo)
                                    <img src="{{ asset('storage/'.$company->logo) }}" alt="" class="h-14 w-14 rounded-xl object-cover bg-gray-50 ring-1 ring-gray-100">
                                @else
                                    <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-brand-500 to-brand-600 text-white flex items-center justify-center font-bold text-2xl shadow-md">
                                        {{ substr($company->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-gray-900 truncate pr-6">{{ $company->name }}</h3>
                                <a href="#" class="mt-1 inline-flex items-center gap-1 rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10 hover:bg-gray-100 transition-colors" title="Visit Portal">
                                    {{ $company->subdomain }}.{{ request()->host() }}
                                    <i data-lucide="external-link" class="w-3 h-3 text-gray-400"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 border-t border-gray-100 bg-gray-50/50 divide-x divide-gray-100">
                        <div class="p-4 text-center">
                            <dt class="text-xs font-medium text-gray-500">Total Users</dt>
                            <dd class="mt-1 text-xl font-bold text-gray-900">{{ $company->users_count }}</dd>
                        </div>
                        <div class="p-4 text-center">
                            <dt class="text-xs font-medium text-gray-500">Active Now</dt>
                            <dd class="mt-1 text-xl font-bold text-emerald-600 flex items-center justify-center gap-1">
                                {{ $company->active_users_count }}
                                <i data-lucide="activity" class="w-3 h-3 text-emerald-400"></i>
                            </dd>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 p-4 bg-white">
                        <div class="text-xs text-gray-400 flex items-center gap-1">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            Joined {{ $company->created_at->format('M Y') }}
                        </div>
                        
                        <div class="flex gap-3">
                            <form action="{{ route('companies.destroy', $company->id) }}" method="POST" onsubmit="return confirm('Delete {{ $company->name }}? This will delete all users and data!');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-500 hover:text-red-700 flex items-center gap-1 transition-colors group/delete">
                                    <i data-lucide="trash-2" class="w-3 h-3 group-hover/delete:scale-110 transition-transform"></i>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $companies->links() }}
        </div>
    @endif

@endsection