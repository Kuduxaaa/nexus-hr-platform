@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="flex min-h-screen w-full font-sans">
    
    <div class="hidden lg:flex lg:w-1/2 bg-[#1e1e2d] flex-col justify-between px-16 py-12 relative overflow-hidden text-white">
        
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-brand-500 rounded-full blur-[120px] opacity-10"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-brand-600 rounded-full blur-[100px] opacity-10"></div>

        <div class="relative z-10 flex items-center gap-3">
            <div class="h-10 w-10 rounded-lg bg-brand-500 flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-brand-500/20">
                N
            </div>
            <span class="text-xl font-bold tracking-wide">NEXUS</span>
        </div>

        <div class="relative z-10 max-w-lg">
            <h1 class="text-5xl font-bold leading-tight mb-6">
                Manage Business, <br>
                <span class="text-brand-500">Not Paperwork.</span>
            </h1>
            
            <div class="space-y-8 mt-12">
                <div class="flex items-start gap-5 group">
                    <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-brand-400 group-hover:bg-brand-500 group-hover:text-white transition-all duration-300">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-white">100% Compliance</h3>
                        <p class="text-gray-400 text-sm mt-1 leading-relaxed">Automated adherence to labor laws and regulations.</p>
                    </div>
                </div>

                <div class="flex items-start gap-5 group">
                    <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-brand-400 group-hover:bg-brand-500 group-hover:text-white transition-all duration-300">
                        <i data-lucide="zap" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-white">Zero Errors</h3>
                        <p class="text-gray-400 text-sm mt-1 leading-relaxed">Smart system that prevents manual mistakes and fines.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 text-sm text-gray-500">
            &copy; {{ date('Y') }} Nexus HR Platform. All rights reserved.
        </div>
    </div>

    <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:px-20 xl:px-24 bg-white">
        <div class="mx-auto w-full max-w-sm lg:w-96">
            
            <div class="lg:hidden flex items-center gap-2 mb-10">
                <div class="h-10 w-10 rounded-lg bg-brand-500 flex items-center justify-center text-white font-bold text-lg">N</div>
                <span class="text-2xl font-bold text-gray-900">NEXUS</span>
            </div>

            <div>
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">Welcome Back</h2>
                <p class="mt-2 text-sm text-gray-500">
                    Please enter your details to sign in.
                </p>
            </div>

            <div class="mt-10">
                <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="email" class="block text-sm font-semibold leading-6 text-gray-900 mb-1.5">Email Address</label>
                        <div class="relative">
                            <input id="email" name="email" type="email" autocomplete="email" required 
                                value="admin@itconnect.com"
                                class="peer block w-full rounded-xl border-0 py-3.5 pl-4 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/50 focus:bg-white transition-all">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 peer-focus:text-brand-500 transition-colors">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                        </div>
                        @error('email') <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-semibold leading-6 text-gray-900">Password</label>
                        </div>
                        <div class="relative">
                            <input id="password" name="password" type="password" autocomplete="current-password" required 
                                value="password"
                                class="peer block w-full rounded-xl border-0 py-3.5 pl-4 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-brand-500 sm:text-sm sm:leading-6 bg-gray-50/50 focus:bg-white transition-all">
                            
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 peer-focus:text-brand-500 transition-colors">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="flex w-full justify-center items-center gap-2 rounded-xl bg-brand-500 px-3 py-3.5 text-sm font-bold leading-6 text-white shadow-lg shadow-brand-500/25 hover:bg-brand-600 hover:shadow-brand-500/40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0">
                        Sign In
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection