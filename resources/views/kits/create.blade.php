@extends('layouts.app')

@section('title', 'Crear Kit - Activity 11')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <h1 class="display-5 fw-bold text-primary">
            <i class="fas fa-plus-circle me-2"></i>
            Crear Nuevo Kit
        </h1>
        <p class="lead">Agrega un nuevo kit de robótica al catálogo.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <x-custom-card title="Formulario de Kit" icon="fas fa-robot" color="success">
            <form action="#" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nombre del Kit *</label>
                    <input type="text" class="form-control" id="name" name="name" required 
                           placeholder="Ej: Kit Arduino Starter">
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea class="form-control" id="description" name="description" 
                              rows="4" placeholder="Describe los componentes y usos del kit..."></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="price" class="form-label">Precio ($)</label>
                            <input type="number" step="0.01" class="form-control" id="price" 
                                   name="price" min="0" value="99.99">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stock Disponible</label>
                            <input type="number" class="form-control" id="stock" 
                                   name="stock" min="0" value="10">
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="category" class="form-label">Categoría</label>
                    <select class="form-select" id="category" name="category">
                        <option value="beginner">Principiante</option>
                        <option value="intermediate" selected>Intermedio</option>
                        <option value="advanced">Avanzado</option>
                    </select>
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <x-primary-button icon="fas fa-arrow-left" outline="true" 
                                      onclick="window.history.back()">
                        Cancelar
                    </x-primary-button>
                    
                    <x-primary-button icon="fas fa-save" type="submit">
                        Guardar Kit
                    </x-primary-button>
                </div>
            </form>
        </x-custom-card>
    </div>
    
    <div class="col-md-4">
        <x-custom-card title="Recomendaciones" icon="fas fa-lightbulb" color="info">
            <p class="small">Al crear un nuevo kit, considera:</p>
            <ul class="small">
                <li>Incluir componentes de calidad</li>
                <li>Proporcionar documentación clara</li>
                <li>Establecer un precio competitivo</li>
                <li>Verificar disponibilidad de componentes</li>
            </ul>
            
            <x-alert-message type="warning" class="mt-3">
                <small>Los kits deben incluir manual de instrucciones y ejemplos de proyectos.</small>
            </x-alert-message>
        </x-custom-card>
    </div>
</div>
@endsection