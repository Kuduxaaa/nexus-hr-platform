@extends('layouts.app')

@section('title', 'Vacancies')

@section('header')
    <div class="flex items-center gap-x-3">
        <i data-lucide="briefcase" class="h-8 w-8 text-brand-500"></i>
        <span>Vacancies</span>
    </div>
@endsection

{{-- ყურადღება: ეს სექცია განსაზღვრავს სად დაჯდეს ღილაკი --}}
@section('actions')
    <a href="{{ route('vacancies.create') }}" class="flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-bold transition-all shadow-lg shadow-brand-500/30 transform hover:-translate-y-0.5">
        <i data-lucide="plus" class="w-4 h-4"></i>
        New Vacancy
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type / Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Published</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($vacancies as $vacancy)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-900">{{ $vacancy->title }}</div>
                                <div class="text-xs text-gray-500 truncate max-w-xs">{{ Str::limit($vacancy->description, 50) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center gap-1 text-xs text-gray-600">
                                        <i data-lucide="clock" class="w-3 h-3"></i> {{ $vacancy->getEmploymentTypeLabel() }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                                        <i data-lucide="map-pin" class="w-3 h-3"></i> {{ $vacancy->location }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($vacancy->isPublished())
                                    <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Published
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $vacancy->published_at ? $vacancy->published_at->format('M d, Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('vacancies.edit', $vacancy->id) }}" class="text-brand-600 hover:text-brand-900 p-1 hover:bg-brand-50 rounded transition-colors">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('vacancies.destroy', $vacancy->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 p-1 hover:bg-red-50 rounded transition-colors">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i data-lucide="folder-open" class="w-10 h-10 text-gray-300 mb-3"></i>
                                    <p>No vacancies found. Create one to get started!</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $vacancies->links() }}
        </div>
    </div>
@endsection