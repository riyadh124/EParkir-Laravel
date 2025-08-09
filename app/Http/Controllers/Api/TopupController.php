<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BalanceTopup;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TopupController extends Controller
{
    public function requestTopup(Request $request)
    {
        try {
            // Validasi dengan custom message
            $validated = $request->validate([
                'amount' => 'required|integer|min:1000',
                'proof'  => 'required|image|max:2048',
            ], [
                'amount.required' => 'Jumlah topup wajib diisi.',
                'amount.integer'  => 'Jumlah harus berupa angka.',
                'amount.min'      => 'Jumlah minimal Rp 1.000.',
                'proof.required'  => 'Bukti transfer wajib diunggah.',
                'proof.image'     => 'File harus berupa gambar.',
                'proof.mimes'     => 'Gambar harus bertipe: jpeg, jpg, atau png.',
                'proof.max'       => 'Ukuran gambar maksimal 2MB.',
            ]);
    
            $user = $request->user();
    
            // Simpan file
            if (!$request->hasFile('proof')) {
                return response()->json([
                    'message' => 'File bukti tidak ditemukan.',
                ], 422);
            }
    
            $proofPath = $request->file('proof')->store('topup_proofs', 'public');
    
            // Simpan data topup
            $topup = BalanceTopup::create([
                'user_id' => $user->id,
                'amount' => $validated['amount'],
                'proof' => $proofPath,
                'status' => 'pending'
            ]);
    
            return response()->json([
                'message' => 'Permintaan topup berhasil dikirim, menunggu persetujuan admin.',
                'data' => $topup
            ], 201);
    
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $e->errors()
            ], 422);
    
        } catch (\Exception $e) {
    
            return response()->json([
                'message' => 'Terjadi kesalahan saat memproses topup.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
