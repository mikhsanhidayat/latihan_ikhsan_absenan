<?php

namespace App\Http\Controllers;

use App\Models\angkatan;
use Illuminate\Http\Request;

class AngkatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allangkatan = angkatan::all();
        return view('angkatan.index', compact('allangkatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(angkatan $angkatan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(angkatan $angkatan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, angkatan $angkatan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(angkatan $angkatan)
    {
        //
    }
}
