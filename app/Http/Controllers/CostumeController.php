<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Costume;
use Illuminate\Http\Request;

class CostumeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Mengambil semua kategori untuk dropdown filter
        $categories = Category::orderBy('name')->get();

        // Memulai query kostum
        $query = Costume::query()->with('category');

        // Filter berdasarkan pencarian (nama atau deskripsi)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Mengambil hasil dengan paginasi dan mengurutkan dari yang terbaru
        $costumes = $query->latest()->paginate(12)->withQueryString();

        // Mengirim data ke view
        return view('costumes.index', compact('costumes', 'categories'));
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