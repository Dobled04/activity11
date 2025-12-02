<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComponentController extends Controller
{
    public function index()
    {
        $components = [
            ['name' => 'CustomCard', 'description' => 'Tarjeta personalizable con múltiples opciones'],
            ['name' => 'PrimaryButton', 'description' => 'Botón con gradientes y efectos hover'],
            ['name' => 'AlertMessage', 'description' => 'Sistema de alertas con iconos'],
            ['name' => 'StatusBadge', 'description' => 'Badges de estado personalizables'],
            ['name' => 'InfoPanel', 'description' => 'Paneles informativos destacados'],
        ];
        
        return view('components.index', compact('components'));
    }
}