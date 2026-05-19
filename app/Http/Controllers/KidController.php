<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kid;

class KidController extends Controller
{
    // ─── LIST ANAK ───────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $kids = Kid::where('parent_id', $request->user()->id)->get();

        return response()->json([
            'success' => true,
            'data'    => $kids,
        ]);
    }

    // ─── TAMBAH ANAK ─────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'age'  => 'required|integer|min:1|max:12',
        ]);

        $kid = Kid::create([
            'name'      => $request->name,
            'age'       => $request->age,
            'parent_id' => $request->user()->id,
            'avatar'    => $request->avatar,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profil anak berhasil ditambahkan',
            'data'    => $kid,
        ], 201);
    }

    // ─── UPDATE ANAK ─────────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $kid = Kid::where('id', $id)
                  ->where('parent_id', $request->user()->id)
                  ->firstOrFail();

        $kid->update($request->only(['name', 'age', 'avatar']));

        return response()->json([
            'success' => true,
            'message' => 'Profil anak berhasil diupdate',
            'data'    => $kid,
        ]);
    }

    // ─── HAPUS ANAK ──────────────────────────────────────────────────────
    public function destroy(Request $request, $id)
    {
        $kid = Kid::where('id', $id)
                  ->where('parent_id', $request->user()->id)
                  ->firstOrFail();

        $kid->delete();

        return response()->json([
            'success' => true,
            'message' => 'Profil anak berhasil dihapus',
        ]);
    }
}