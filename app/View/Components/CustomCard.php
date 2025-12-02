echo @component << 'EOF' > resources\views\components\custom-card.blade.php
@props(['title' => null, 'subtitle' => null, 'icon' => null, 'color' => 'primary'])

@php
    $colorClasses = [
        'primary' => 'border-start-primary',
        'success' => 'border-start-success',
        'warning' => 'border-start-warning',
        'danger' => 'border-start-danger',
        'info' => 'border-start-info',
        'dark' => 'border-start-dark',
    ];
    
    $colorClass = $colorClasses[$color] ?? $colorClasses['primary'];
@endphp

<div {{ $attributes->merge(['class' => "card card-custom border-0 border-start-4 {$colorClass}"]) }}>
    <div class="card-body">
        @if($title || $icon)
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    @if($icon)
                        <i class="{{ $icon }} fa-lg me-2 text-{{ $color }}"></i>
                    @endif
                    @if($title)
                        <h5 class="card-title mb-0 fw-bold text-{{ $color }}">{{ $title }}</h5>
                    @endif
                </div>
                @if(isset($header))
                    <div>{{ $header }}</div>
                @endif
            </div>
        @endif
        
        @if($subtitle)
            <h6 class="card-subtitle mb-3 text-muted">{{ $subtitle }}</h6>
        @endif
        
        <div class="card-text">
            {{ $slot }}
        </div>
        
        @if(isset($footer))
            <div class="mt-3 pt-3 border-top">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
EOF