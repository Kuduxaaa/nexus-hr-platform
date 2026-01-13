@props(['title', 'count', 'color' => 'primary'])

<div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-900/5 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
    <div class="flex items-center justify-between">
        <div>
            <p class="truncate text-sm font-medium text-slate-500">{{ $title }}</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $count }}</p>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-{{ $color }}-50 text-{{ $color }}-600">
            {{ $slot }}
        </div>
    </div>
</div>