@props(['employee', 'level' => 0])

<div class="relative pl-6 {{ $level > 0 ? 'border-l-2 border-gray-200 ml-4' : '' }}">
    
    @if($level > 0)
        <div class="absolute -left-[2px] top-6 w-4 h-0.5 bg-gray-200"></div>
    @endif

    <a href="{{ route('profile.show', $employee->id) }}" class="group relative flex items-center gap-4 p-4 mb-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-brand-200 transition-all duration-200">
        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-gray-600 font-bold border-2 border-white shadow-sm">
            {{ substr($employee->name, 0, 1) }}
        </div>

        <div class="flex-1">
            <h4 class="text-sm font-bold text-gray-900">{{ $employee->name }}</h4>
            <p class="text-xs text-gray-500 flex items-center gap-1">
                <span class="font-medium text-brand-600">{{ $employee->position_label }}</span>
                &bull;
                <span class="text-gray-400">{{ ucfirst($employee->role) }}</span>
            </p>
        </div>

        <a href="{{ route('employees.edit', $employee->id) }}" class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-brand-600 transition-opacity">
            <i data-lucide="pencil" class="w-4 h-4"></i>
        </a>
    </a>

    @if($employee->children->isNotEmpty())
        <div class="mt-2">
            @foreach($employee->children as $child)
                <x-org-node :employee="$child" :level="$level + 1" />
            @endforeach
        </div>
    @endif
</div>