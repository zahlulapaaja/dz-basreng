<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getPoConfig(): array
    {
        $defaults = [
            'period'         => '16 – 24 November',
            'period_start'   => now()->startOfMonth()->toDateString(),
            'ready'          => '10 Desember',
            'quota'          => 'Tersedia (Terbatas)',
            'note'           => 'Diproduksi fresh setelah PO ditutup agar kerenyahan tetap maksimal saat sampai di tanganmu.',
            'price_single'   => '35000',
            'price_bundle_3' => '100000',
            'wa_number'      => '628979846945',
            'bank_info'      => 'BSI 7579551540 a.n. ZAHLUL FUADI',
        ];

        $saved = static::pluck('value', 'key')->toArray();

        return array_merge($defaults, $saved);
    }

    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
