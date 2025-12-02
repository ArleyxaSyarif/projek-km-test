<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $entries = \App\Models\Entry::all();
        
        return view('entry.index', compact('entries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('entry.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:entries',
            'pesan' => 'required|string',
        ]);
        \App\Models\Entry::create($validatedData);
        return redirect()->route('data.entry.index')->with('success', 'Data entry created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('entry.edit', [
            'entry' => \App\Models\Entry::findOrFail($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:entries,email,'.$id,
            'pesan' => 'required|string',
        ]);
        \App\Models\Entry::where('id', $id)->update($validatedData);
        return redirect()->route('data.entry.index')->with('success', 'Data entry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
        \App\Models\Entry::destroy($id);
        return redirect()->route('data.entry.index')->with('success', 'Data entry deleted successfully.');
    }
}
