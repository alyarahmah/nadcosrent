<?php

namespace App\Http\Controllers;

use App\Models\Costume;
use Illuminate\Http\Request;

class CostumeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data kostum dengan relasi kategori
        // Menggunakan paginate untuk membatasi data per halaman
        $costumes = Costume::with('category')->latest()->paginate(12);

        // Mengirim data ke view
        return view('costumes.index', compact('costumes'));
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
    public function show(Costume $costume)
    {
        // Laravel secara otomatis akan mencari kostum berdasarkan slug atau id
        // Kita bisa langsung mengirimnya ke view
        $costume->load('category'); // Memastikan relasi category di-load
        return view('costumes.show', compact('costume'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Costume $costume)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Costume $costume)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Costume $costume)
    {
        //
    }
}