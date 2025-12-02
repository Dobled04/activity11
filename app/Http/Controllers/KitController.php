<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KitController extends Controller
{
    public function index()
    {
        $kits = [
            ['id' => 1, 'name' => 'Kit Arduino Starter', 'price' => '$89.99'],
            ['id' => 2, 'name' => 'Raspberry Pi 4 Kit', 'price' => '$120.00'],
            ['id' => 3, 'name' => 'IoT Development Kit', 'price' => '$150.00'],
        ];
        
        return view('kits.index', compact('kits'));
    }
    
    public function create()
    {
        return view('kits.create');
    }
    
    public function show($id)
    {
        $kit = [
            'id' => $id,
            'name' => 'Kit de Robótica Avanzado',
            'description' => 'Kit completo para proyectos avanzados.',
            'components' => ['Placa principal', 'Sensores', 'Motores', 'Cables'],
            'price' => '$199.99'
        ];
        
        return view('kits.show', compact('kit'));
    }
}