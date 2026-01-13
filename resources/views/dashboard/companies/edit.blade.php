@extends('layouts.app')

@section('title', 'Company Settings')
@section('header', 'Company Settings')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 sm:p-8">
        <form action="{{ route('companies.update', $company->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-8">
                <div class="flex items-center gap-6">
                    <div class="shrink-0">
                        @if($company->logo)
                            <img src="{{ asset('storage/'.$company->logo) }}" class="h-24 w-24 object-cover rounded-xl border border-gray-200" id="preview">
                        @else
                            <div class="h-24 w-24 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400" id="placeholder">
                                <i data-lucide="image" class="w-8 h-8"></i>
                            </div>
                            <img src="" class="hidden h-24 w-24 object-cover rounded-xl border border-gray-200" id="preview">
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium leading-6 text-gray-900">Company Logo</label>
                        <div class="mt-2 flex items-center gap-x-3">
                            <input type="file" name="logo" id="logo" class="hidden" accept="image/*" onchange="previewImage(event)">
                            <label for="logo" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 cursor-pointer">
                                Change
                            </label>
                            <p class="text-xs text-gray-500">JPG, GIF or PNG. Max 2MB.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium leading-6 text-gray-900">Company Name</label>
                        <input type="text" name="name" value="{{ old('name', $company->name) }}" class="mt-2 block w-full rounded-xl border-0 py-2.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-brand-500 sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium leading-6 text-gray-900">Subdomain</label>
                        <input type="text" disabled value="{{ $company->subdomain }}" class="mt-2 block w-full rounded-xl border-0 py-2.5 text-gray-500 bg-gray-100 ring-1 ring-inset ring-gray-200 sm:text-sm cursor-not-allowed">
                        <p class="mt-1 text-xs text-gray-500">Contact us to change subdomain.</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end border-t border-gray-100 pt-6">
                <button type="submit" class="rounded-xl bg-brand-500 px-6 py-2.5 text-sm font-bold text-white shadow-lg hover:bg-brand-600 transition-all">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('placeholder');
            preview.src = reader.result;
            preview.classList.remove('hidden');
            if(placeholder) placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection