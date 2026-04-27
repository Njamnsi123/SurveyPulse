<div class="stat-card bg-gray-800 text-white p-4 rounded-lg shadow flex items-center gap-4">
    <div class="stat-icon w-12 h-12 flex items-center justify-center bg-indigo-600 rounded-full text-xl">
        @if(isset($icon))
            <i class="fas {{ $icon }}"></i>
        @else
            <i class="fas fa-info-circle"></i>
        @endif
    </div>
    <div class="stat-info">
        <h4 class="text-sm text-gray-400">{{ $title }}</h4>
        <h2 class="text-2xl font-bold">{{ $value }}</h2>
    </div>
</div>