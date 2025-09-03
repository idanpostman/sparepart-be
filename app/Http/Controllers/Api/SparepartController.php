<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SparepartController extends Controller
{
    /**
     * Menampilkan semua data sparepart.
     */
    public function index()
    {
        $spareparts = Sparepart::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar data sparepart',
            'data' => $spareparts
        ], 200);
    }

    /**
     * Menyimpan sparepart baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_sparepart' => 'required|string|max:100',
            'minimal_stok' => 'required|integer',
            'stok' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $sparepart = Sparepart::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Sparepart berhasil dibuat',
            'data' => $sparepart
        ], 201);
    }

    /**
     * Menampilkan detail satu sparepart.
     */
    public function show(Sparepart $sparepart)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail data sparepart',
            'data' => $sparepart
        ], 200);
    }

    /**
     * Mengupdate data sparepart.
     */
    public function update(Request $request, Sparepart $sparepart)
    {
        $validator = Validator::make($request->all(), [
            'nama_sparepart' => 'sometimes|required|string|max:100',
            'minimal_stok' => 'sometimes|required|integer',
            'stok' => 'sometimes|required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $sparepart->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Sparepart berhasil diupdate',
            'data' => $sparepart
        ], 200);
    }

    /**
     * Menghapus data sparepart.
     */
    public function destroy(Sparepart $sparepart)
    {
        $sparepart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sparepart berhasil dihapus',
        ], 200);
    }
}