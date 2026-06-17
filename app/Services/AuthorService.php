<?php

namespace App\Services;

use App\Models\Author;

class AuthorService
{
    public function sync($model, $authorsData)
    {
        $syncData = [];

        foreach ($authorsData as $i => $data) {

            $author = Author::firstOrCreate([
                'nama' => $data['nama'],
                'fakultas' => $data['fakultas'],
                'prodi' => $data['prodi'],
            ]);

            $syncData[$author->id] = [
                'alamat' => $data['alamat'] ?? null,
                'nik' => $data['nik'] ?? null,
                'no_hp' => $data['no_hp'] ?? null,
                'is_utama' => $i === 0
            ];
        }

        $model->authors()->sync($syncData);
    }
}