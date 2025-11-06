<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cast;

class CastController extends Controller
{
    public function index()
    {
        $casts = Cast::all();
        return view('cast', [
            'title' => 'Cast Page',
            'header' => 'Halaman Cast',
            'casts' => $casts,
        ]);
    }

    public function create()
    {
        return view('create-cast', [
            'title' => 'Create Cast Page',
            'header' => 'Halaman Create Cast',
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:45',
            'umur' => 'required|integer',
            'bio' => 'required|string|min:50',
        ]);

        Cast::create($validatedData);

        return redirect()->route('cast.index')->with('success', 'Cast created successfully!');
    }

    public function show($id)
    {
        $cast = Cast::findOrFail($id);
        return view('show-cast', [
            'title' => 'Show Cast Page',
            'header' => 'Halaman Show Cast',
            'cast' => $cast,
        ]);
    }

    public function edit($id)
    {
        $cast = Cast::findOrFail($id);
        return view('edit-cast', [
            'title' => 'Edit Cast Page',
            'header' => 'Halaman Edit Cast',
            'cast' => $cast,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:45',
            'umur' => 'required|integer',
            'bio' => 'required|string|min:50',
        ]);

        $cast = Cast::findOrFail($id);
        $cast->update($validatedData);

        return redirect()->route('cast.show', $id)->with('success', 'Cast updated successfully!');
    }

    public function destroy($id)
    {
        $cast = Cast::findOrFail($id);
        $cast->delete();

        return redirect()->route('cast.index')->with('success', 'Cast deleted successfully!');
    }

}
