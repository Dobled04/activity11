@extends('layouts.app')

@section('title', 'Kits de Robótica - Activity 11')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <h1 class="display-5 fw-bold text-primary">
            <i class="fas fa-robot me-2"></i>
            Kits de Robótica
        </h1>
        <p class="lead">Explora nuestra colección de kits para proyectos de robótica.</p>
    </div>
</div>

<x-alert-message type="success" class="mb-4" dismissible="true">
    <strong>¡Oferta especial!</strong> 15% de descuento en todos los kits este mes.
</x-alert-message>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="h4">Catálogo de Kits</h3>
            <x-primary-button icon="fas fa-plus" href="{{ route('kits.create') }}">
                Nuevo Kit
            </x-primary-button>
        </div>
    </div>
</div>

<div class="row">
    @foreach($kits as $kit)
    <div class="col-md-4 mb-4">
        <x-custom-card 
            title="{{ $kit['name'] }}" 
            subtitle="{{ $kit['price'] }}"
            icon="fas fa-robot"
            color="success"
        >
            <p class="card-text">Kit completo para proyectos de robótica con todos los componentes necesarios.</p>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <x-status-badge status="in_stock" />
                <div>
                    <x-primary-button 
                        icon="fas fa-eye" 
                        size="sm" 
                        outline="true"
                        href="{{ route('kits.show', $kit['id']) }}"
                    >
                        Ver Detalles
                    </x-primary-button>
                    <x-primary-button 
                        icon="fas fa-shopping-cart" 
                        size="sm" 
                        class="ms-2"
                    >
                        Comprar
                    </x-primary-button>
                </div>
            </div>
        </x-custom-card>
    </div>
    @endforeach
</div>

<div class="row mt-5">
    <div class="col-12">
        <x-info-panel title="Características de Nuestros Kits" icon="fas fa-cogs">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="fw-bold">Componentes Incluidos</h6>
                    <ul>
                        <li>Placas programables (Arduino/Raspberry Pi)</li>
                        <li>Sensores y actuadores</li>
                        <li>Cables y conectores</li>
                        <li>Manual de instrucciones detallado</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold">Ventajas</h6>
                    <ul>
                        <li>Material educativo incluido</li>
                        <li>Soporte técnico especializado</li>
                        <li>Acceso a comunidad online</li>
                        <li>Garantía de 1 año</li>
                    </ul>
                </div>
            </div>
        </x-info-panel>
    </div>
</div>
@endsection