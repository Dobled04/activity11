<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = [
            ['id' => 1, 'name' => 'Laravel Avanzado', 'duration' => '40h', 'level' => 'Intermedio'],
            ['id' => 2, 'name' => 'Vue.js 3', 'duration' => '30h', 'level' => 'Principiante'],
            ['id' => 3, 'name' => 'JavaScript ES6+', 'duration' => '25h', 'level' => 'Intermedio'],
        ];
        
        return view('courses.index', compact('courses'));
    }
    
    public function create()
    {
        return view('courses.create');
    }
    
    public function show($id)
    {
        $course = [
            'id' => $id,
            'name' => 'Curso de Ejemplo',
            'description' => 'Descripción detallada del curso.',
            'duration' => '40 horas',
            'instructor' => 'Profesor Ejemplo'
        ];
        
        return view('courses.show', compact('course'));
    }
}