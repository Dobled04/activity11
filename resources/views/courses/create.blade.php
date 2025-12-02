@extends('layouts.app')

@section('title', 'Crear Curso - Activity 11')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <h1 class="display-5 fw-bold text-primary">
            <i class="fas fa-plus-circle me-2"></i>
            Crear Nuevo Curso
        </h1>
        <p class="lead">Completa el formulario para agregar un nuevo curso.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <x-custom-card title="Formulario de Curso" icon="fas fa-edit" color="primary">
            <form action="#" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nombre del Curso *</label>
                    <input type="text" class="form-control" id="name" name="name" required 
                           placeholder="Ej: Laravel para Principiantes">
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea class="form-control" id="description" name="description" 
                              rows="4" placeholder="Describe el contenido del curso..."></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="duration" class="form-label">Duración (horas)</label>
                            <input type="number" class="form-control" id="duration" name="duration" 
                                   min="1" value="20">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="level" class="form-label">Nivel</label>
                            <select class="form-select" id="level" name="level">
                                <option value="beginner">Principiante</option>
                                <option value="intermediate" selected>Intermedio</option>
                                <option value="advanced">Avanzado</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="instructor" class="form-label">Instructor</label>
                    <input type="text" class="form-control" id="instructor" name="instructor" 
                           placeholder="Nombre del instructor">
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <x-primary-button icon="fas fa-arrow-left" outline="true" 
                                      onclick="window.history.back()">
                        Cancelar
                    </x-primary-button>
                    
                    <x-primary-button icon="fas fa-save" type="submit">
                        Guardar Curso
                    </x-primary-button>
                </div>
            </form>
        </x-custom-card>
    </div>
    
    <div class="col-md-4">
        <x-custom-card title="Requisitos" icon="fas fa-lightbulb" color="info">
            <p class="small">Al crear un nuevo curso, asegúrate de:</p>
            <ul class="small">
                <li>Proporcionar un título claro y descriptivo</li>
                <li>Incluir una descripción detallada</li>
                <li>Establecer una duración realista</li>
                <li>Seleccionar el nivel apropiado</li>
            </ul>
            
            <x-alert-message type="warning" class="mt-3">
                <small>Todos los cursos deben pasar por revisión antes de publicarse.</small>
            </x-alert-message>
        </x-custom-card>
    </div>
</div>
@endsection