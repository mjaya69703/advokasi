<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateAduanRequest;
use App\Http\Resources\AduanResource;
use App\Models\Aduan;
use App\Models\AduanMedia;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AduanApiController extends Controller
{
    /**
     * Create a new aduan (complaint)
     */
    public function create(CreateAduanRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            // Generate unique code
            $code = 'ADU-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Ensure code is unique
            while (Aduan::where('code', $code)->exists()) {
                $code = 'ADU-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            }

            // Create aduan
            $aduan = Aduan::create([
                'code' => $code,
                'nama_pelapor' => $request->nama_pelapor,
                'nim_pelapor' => $request->nim_pelapor,
                'keluhan' => $request->keluhan,
                'saran' => $request->saran,
                'metode_lapor' => 'Online', // Always Online for API
                'channel_lapor' => 'Website', // Always Website for API
                'status' => 'Pending',
                'is_anonim' => $request->is_anonim ?? true,
                'is_private' => $request->is_private ?? true,
            ]);

            // Handle media uploads if present
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    $path = $file->store('aduan-media', 'public');
                    
                    AduanMedia::create([
                        'aduan_id' => $aduan->id,
                        'media' => $path,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Aduan berhasil dibuat',
                'data' => [
                    'code' => $aduan->code,
                    'status' => $aduan->status,
                    'created_at' => $aduan->created_at,
                    'tracking_info' => 'Gunakan kode: ' . $aduan->code . ' untuk melacak status aduan Anda'
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat aduan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Track aduan status by code
     */
    public function track(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Kode aduan diperlukan',
                'errors' => $validator->errors()
            ], 422);
        }

        $aduan = Aduan::with(['media', 'ditanganiOleh'])
            ->where('code', $request->code)
            ->first();

        if (!$aduan) {
            return response()->json([
                'success' => false,
                'message' => 'Aduan dengan kode tersebut tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data aduan ditemukan',
            'data' => new AduanResource($aduan)
        ]);
    }

    /**
     * Get aduan status info
     */
    public function status(): JsonResponse
    {
        $statusInfo = [
            'Pending' => 'Aduan baru masuk, menunggu untuk diproses',
            'Dalam Proses' => 'Aduan sedang ditangani oleh tim terkait',
            'Selesai' => 'Aduan telah selesai ditangani',
            'Tertunda' => 'Aduan ditunda karena memerlukan informasi tambahan',
            'Eskalasi Kampus' => 'Aduan dieskalasi ke tingkat kampus'
        ];

        return response()->json([
            'success' => true,
            'data' => $statusInfo
        ]);
    }
}
