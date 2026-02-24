<?php

namespace App\Http\Controllers;

use App\Models\Ducky;
use Illuminate\Http\Request;

class DuckyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $duckies = Ducky::latest()->get();

        return view('duckies.index', compact('duckies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('duckies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'difficulty' => 'nullable|in:Low,Medium,High',
            'time_spent_minutes' => 'nullable|integer',
        ]);

        Ducky::create($validated);

        return redirect()->route('duckies.index')
            ->with('success', 'Ducky logged successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ducky $ducky)
    {
        return view('duckies.show', compact('ducky'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ducky $ducky)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ducky $ducky)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ducky $ducky)
    {
        //
    }
}
