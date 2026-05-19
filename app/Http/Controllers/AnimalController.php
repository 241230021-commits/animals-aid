<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index()
    {
        $animals = [
            [
                'name' => 'Milo',
                'type' => 'Anjing',
                'location' => 'Pontianak',
                'image' => 'https://images.unsplash.com/photo-1517849845537-4d257902454a?q=80&w=1200'
            ],
            [
                'name' => 'Luna',
                'type' => 'Kucing',
                'location' => 'Jakarta',
                'image' => 'https://images.unsplash.com/photo-1519052537078-e6302a4968d4?q=80&w=1200'
            ],
            [
                'name' => 'Brownie',
                'type' => 'Anjing',
                'location' => 'Bandung',
                'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?q=80&w=1200'
            ],
        ];

        return view('animals.index', compact('animals'));
    }

    public function create()
    {
        return view('animals.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('animals.index');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}