@extends('layouts.app')

@section('title', $kit['name'] . ' - Activity 11')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="display-5 fw-bold text-primary">
                    <i class="fas fa-robot me-2"></i>
                    {{ $kit['name'] }}
                </h1>
                <p class="lead">{{ $kit['description'] }}</p>
            </div>
            <x-status-badge status="in_stock" class="fs-6">EN STOCK</x-status-badge>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <x-custom-card title="Detalles del Kit" icon="fas fa-cogs" color="success">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold">Información General</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-tag text-success me-2"></i>
                            <strong>Precio:</strong> {{ $kit['price'] }}
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-box text-success me-2"></i>
                            <strong>Stock:</strong> 15 unidades
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-shipping-fast text-success me-2"></i>
                            <strong>Envío:</strong> 2-3 días hábiles
                        </li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold">Componentes Incluidos</h5>
                    <ul>
                        @foreach($kit['components'] as $component)
                            <li>{{ $component }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            
            <div class="mt-4">
                <h5 class="fw-bold">Descripción Detallada</h5>
                <p>Este kit incluye todo lo necesario para comenzar con proyectos de robótica. Ideal para estudiantes, educadores y entusiastas que desean aprender robótica de manera práctica.</p>
            </div>
            
            <div class="d-flex gap-3 mt-4">
                <x-primary-button icon="fas fa-shopping-cart" class="btn-success">
                    Comprar Ahora
                </x-primary-button>
                <x-primary-button icon="fas fa-download">
                    Descargar Manual
                </x-primary-button>
                <x-primary-button icon="fas fa-arrow-left" outline="true" 
                                  href="{{ route('kits.index') }}">
                    Volver a Kits
                </x-primary-button>
            </div>
        </x-custom-card>
    </div>
    
    <div class="col-md-4">
        <x-custom-card title="Especificaciones" icon="fas fa-clipboard-list" color="warning">
            <ul class="list-unstyled">
                <li class="mb-2">
                    <i class="fas fa-microchip me-2"></i>
                    <strong>Procesador:</strong> 16MHz
                </li>
                <li class="mb-2">
                    <i class="fas fa-memory me-2"></i>
                    <strong>Memoria:</strong> 32KB Flash
                </li>
                <li class="mb-2">
                    <i class="fas fa-bolt me-2"></i>
                    <strong>Voltaje:</strong> 5V DC
                </li>
                <li class="mb-2">
                    <i class="fas fa-weight me-2"></i>
                    <strong>Peso:</strong> 350g
                </li>
            </ul>
        </x-custom-card>
        
        <x-custom-card title="Opiniones" icon="fas fa-star" color="info" class="mt-4">
            <div class="text-center">
                <div class="display-4 fw-bold text-warning">4.8</div>
                <div class="mb-2">
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star-half-alt text-warning"></i>
                </div>
                <p class="text-muted small">Basado en 124 opiniones</p>
            </div>
        </x-custom-card>
    </div>
</div>
@endsection