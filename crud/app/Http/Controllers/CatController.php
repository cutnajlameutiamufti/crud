<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cat;

class CatController extends Controller
{
    public function index()
    {
        $cats = Cat::latest()->get();
        return view('cats.index', compact('cats'));
    }

    public function create()
    {
        return view('cats.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0',
            'description' => 'nullable|string'
        ]);

        Cat::create($request->all());

        return redirect()->route('cats.index')->with('success', 'Kucing berhasil ditambahkan!');
    }

    public function show(Cat $cat)
    {
        return view('cats.show', compact('cat'));
    }

    public function edit(Cat $cat)
    {
        return view('cats.edit', compact('cat'));
    }

    public function update(Request $request, Cat $cat)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0',
            'description' => 'nullable|string'
        ]);

        $cat->update($request->all());

        return redirect()->route('cats.index')->with('success', 'Data kucing berhasil diperbarui!');
    }

    public function destroy(Cat $cat)
    {
        $cat->delete();
        return redirect()->route('cats.index')->with('success', 'Kucing berhasil dihapus!');
    }
}
