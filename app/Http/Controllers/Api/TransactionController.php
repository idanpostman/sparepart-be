<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Menampilkan data Sparepart
     */
    public function index()
    {
        $transaction = Transaction::with('details.sparepart')->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Data Transaksi',
            'data'    => $transaction
        ], 200);
    }

    /**
     * Menambahkan data transaksi .
     */
   public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pemohon' => 'required|string|max:100',
            'details' => 'required|array',
            'details.*.id_sparepart' => 'required|exists:spareparts,id',
            'details.*.jumlah' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        DB::beginTransaction();
        try {
            $transaction = Transaction::create([
                'no_transaksi' => now()->timestamp,
                'nama_pemohon' => $request->nama_pemohon,
                'id_user' => Auth::id(), 
            ]);

            foreach ($request->details as $detail) {
                $sparepart = Sparepart::find($detail['id_sparepart']);

                if ($sparepart->stok < $detail['jumlah']) {
                    DB::rollBack(); 
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok untuk ' . $sparepart->nama_sparepart . ' tidak mencukupi.',
                    ], 400);
                }

                $transaction->details()->create([
                    'id_sparepart' => $detail['id_sparepart'],
                    'jumlah' => $detail['jumlah'],
                ]);

                $sparepart->decrement('stok', $detail['jumlah']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permintaan sparepart berhasil dibuat',
                'data' => $transaction->load('details.sparepart')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengambil detail transaksi
     */
    public function show(string $id)
    {
        $transaction->load('user', 'detail.sparepart');
        
        return response()->json([
            'success' => true,
            'message' => 'Detail Transaksi',
            'data' => $transaction
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
