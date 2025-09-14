<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AduanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'status' => $this->status,
            'nama_pelapor' => $this->when(!$this->is_anonim, $this->nama_pelapor),
            'nim_pelapor' => $this->when(!$this->is_anonim, $this->nim_pelapor),
            'keluhan' => $this->when(!$this->is_private, $this->keluhan),
            'saran' => $this->when(!$this->is_private, $this->saran),
            'detail_solusi' => $this->detail_solusi,
            'metode_lapor' => $this->metode_lapor,
            'channel_lapor' => $this->channel_lapor,
            'tanggal_mulai' => $this->tanggal_mulai,
            'tanggal_selesai' => $this->tanggal_selesai,
            'ditangani_oleh' => $this->whenLoaded('ditanganiOleh', function () {
                return [
                    'id' => $this->ditanganiOleh->id,
                    'name' => $this->ditanganiOleh->name,
                ];
            }),
            'media' => $this->whenLoaded('media', function () {
                return $this->media->map(function ($media) {
                    return [
                        'id' => $media->id,
                        'file' => $media->media,
                        'url' => asset('storage/' . $media->media)
                    ];
                });
            }),
            'is_anonim' => $this->is_anonim,
            'is_private' => $this->is_private,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
