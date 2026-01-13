@extends('layouts.app')

@section('title', 'New Company')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-x-3">
            <a href="{{ route('companies.index') }}" class="group flex h-10 w-10 items-center justify-center rounded-xl bg-white text-gray-400 shadow-sm ring-1 ring-gray-200 transition-all hover:text-brand-600 hover:ring-brand-200">
                <i data-lucide="arrow-left" class="h-5 w-5 transition-transform group-hover:-translate-x-0.5"></i>
            </a>
            <div>
                <h2 class="text-lg font-bold text-gray-900 leading-tight">Register New Company</h2>
                <p class="text-xs text-gray-500">Onboard a new tenant to the platform</p>
            </div>
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-5xl mx-auto">
    
    <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- მარცხენა სვეტი: ძირითადი ინფორმაცია --}}
            <div class="lg:col-span-2 space-y-6">
                
                {{-- ბარათი 1: General Info --}}
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6 border-b border-gray-100 pb-4">
                        <div class="h-8 w-8 rounded-full bg-brand-50 flex items-center justify-center text-brand-600">
                            <i data-lucide="building" class="h-4 w-4"></i>
                        </div>
                        <h3 class="text-base font-semibold leading-6 text-gray-900">General Information</h3>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Company Legal Name</label>
                            <div class="mt-2">
                                <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="e.g. Acme Corporation Ltd."
                                    class="block w-full rounded-xl border-0 py-3.5 pl-4 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/30 focus:bg-white transition-all">
                            </div>
                        </div>

                        <div>
                            <label for="subdomain" class="block text-sm font-medium leading-6 text-gray-900">Workspace URL (Subdomain)</label>
                            <div class="mt-2 flex rounded-xl shadow-sm ring-1 ring-inset ring-gray-200 focus-within:ring-2 focus-within:ring-inset focus-within:ring-brand-500 bg-white">
                                <span class="flex select-none items-center pl-4 text-gray-400 sm:text-sm">https://</span>
                                <input type="text" name="subdomain" id="subdomain" required value="{{ old('subdomain') }}" placeholder="company-name"
                                    class="block flex-1 border-0 bg-transparent py-3.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6">
                                <span class="flex select-none items-center pr-4 text-gray-400 sm:text-sm bg-gray-50/50 border-l border-gray-100 rounded-r-xl">.{{ request()->host() }}</span>
                            </div>
                            <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                                <i data-lucide="info" class="w-3 h-3"></i> 
                                This will be the unique URL for employees to access their portal.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 p-6 sm:p-8 opacity-60 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gray-50/50 z-10 flex items-center justify-center group-hover:opacity-90 transition-opacity">
                        <span class="text-xs font-bold uppercase tracking-widest text-gray-400 bg-white px-3 py-1 rounded-full shadow-sm">Coming Soon</span>
                    </div>
                    <div class="flex items-center gap-3 mb-6 border-b border-gray-100 pb-4 blur-[1px]">
                        <div class="h-8 w-8 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <i data-lucide="mail" class="h-4 w-4"></i>
                        </div>
                        <h3 class="text-base font-semibold leading-6 text-gray-900">Contact Details</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-4 blur-[1px]">
                        <div class="h-10 bg-gray-100 rounded-xl w-full"></div>
                        <div class="h-10 bg-gray-100 rounded-xl w-full"></div>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-1 space-y-6">
                
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 p-6">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Branding</h3>
                    
                    <div class="w-full">
                        <label class="block text-sm font-medium leading-6 text-gray-900 mb-2">Company Logo</label>
                        
                        <div class="mt-2 flex justify-center rounded-2xl border-2 border-dashed border-gray-300 px-6 py-10 hover:border-brand-400 hover:bg-brand-50/30 transition-all cursor-pointer relative group" id="drop-zone">
                            
                            <div class="text-center" id="upload-prompt">
                                <div class="mx-auto h-16 w-16 rounded-full bg-brand-50 flex items-center justify-center text-brand-600 mb-4 group-hover:scale-110 transition-transform">
                                    <i data-lucide="image-plus" class="h-8 w-8"></i>
                                </div>
                                <div class="mt-4 flex text-sm leading-6 text-gray-600 justify-center">
                                    <label for="logo" class="relative cursor-pointer rounded-md font-semibold text-brand-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-brand-600 focus-within:ring-offset-2 hover:text-brand-500">
                                        <span>Upload a file</span>
                                        <input id="logo" name="logo" type="file" class="sr-only" accept="image/*" onchange="previewImage(event)">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs leading-5 text-gray-500">PNG, JPG, GIF up to 2MB</p>
                            </div>

                            <div id="preview-container" class="hidden absolute inset-0 bg-white rounded-2xl flex-col items-center justify-center z-10">
                                <img id="preview-img" src="" alt="Preview" class="h-32 w-32 object-contain mb-3">
                                <button type="button" onclick="removeImage()" class="text-xs font-bold text-red-500 hover:text-red-700 bg-red-50 px-3 py-1 rounded-full flex items-center gap-1 transition-colors">
                                    <i data-lucide="x" class="w-3 h-3"></i> Remove
                                </button>
                            </div>

                        </div>
                    </div>

                    <div class="mt-6 bg-blue-50/50 rounded-xl p-4 border border-blue-100">
                        <div class="flex gap-3">
                            <i data-lucide="lightbulb" class="w-5 h-5 text-blue-500 shrink-0"></i>
                            <div class="text-xs text-blue-700 leading-relaxed">
                                <strong>Pro Tip:</strong> Use a transparent PNG for the best look on both light and dark dashboards.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sticky top-24">
                    <button type="submit" class="w-full flex justify-center items-center gap-2 rounded-xl bg-gray-900 px-3 py-4 text-sm font-bold leading-6 text-white shadow-lg shadow-gray-900/20 hover:bg-black hover:-translate-y-1 transition-all duration-300">
                        Create Company
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                    <a href="{{ route('companies.index') }}" class="mt-3 w-full flex justify-center items-center text-sm font-semibold text-gray-500 hover:text-gray-900 transition-colors">
                        Cancel
                    </a>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-img').src = e.target.result;
                document.getElementById('upload-prompt').classList.add('hidden'); // ორიგინალს ვმალავთ
                document.getElementById('preview-container').classList.remove('hidden'); // პრევიუს ვაჩენთ
                document.getElementById('preview-container').classList.add('flex');
            }
            reader.readAsDataURL(file);
        }
    }

    function removeImage() {
        document.getElementById('logo').value = "";
        document.getElementById('preview-img').src = "";
        document.getElementById('preview-container').classList.add('hidden');
        document.getElementById('preview-container').classList.remove('flex');
        document.getElementById('upload-prompt').classList.remove('hidden');
    }
</script>
@endsection