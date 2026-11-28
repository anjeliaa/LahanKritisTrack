<?php

namespace App\Support;

use App\Models\DataLahan;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Mengimpor FeatureCollection GeoJSON (Polygon / MultiPolygon) ke tabel data_lahan.
 *
 * Atribut dikenali tanpa membedakan huruf besar/kecil:
 *   objectid                     -> data_lahan.objectid (ID poligon sumber; BOLEH kembar karena satu poligon sumber
 *                                   bisa terpotong batas kecamatan menjadi beberapa petak)
 *   id_lahan | id                -> hanya dipakai sebagai kunci cadangan bila berkas TIDAK memuat objectid.
 *                                   Nomor ini tidak dipercaya untuk berkas olahan baru, sebab urutannya bisa
 *                                   berbeda dari nomor petak yang sudah ada di database.
 *
 * Kunci upsert: pasangan (objectid, kecamatan). Pasangan ini unik pada hasil Intersection per kecamatan, jadi
 * impor ulang memperbarui petak yang sama dan tidak menggandakannya, tanpa menukar petak yang sudah punya kegiatan.
 *   kritis | kritis_class       -> tingkat kekritisan
 *   kecamatan | kec_slug        -> kecamatan_id
 *   luas | luas_ha              -> luas_ha (dihitung dari geometri bila tidak ada)
 *   bpdas, wilayah              -> opsional
 */
class LahanImporter
{
    /** Membaca dan memeriksa berkas FeatureCollection GeoJSON. */
    private static function decode(string $json): array
    {
        $data = json_decode($json, true);

        if (! is_array($data)) {
            throw new InvalidArgumentException('Berkas bukan JSON yang valid.');
        }

        if (($data['type'] ?? null) === 'Feature') {
            $data = ['type' => 'FeatureCollection', 'features' => [$data]];
        }

        if (($data['type'] ?? null) !== 'FeatureCollection' || ! is_array($data['features'] ?? null)) {
            throw new InvalidArgumentException('Berkas harus berupa GeoJSON FeatureCollection.');
        }

        return $data;
    }

    /** @return array{created:int,updated:int,skipped:int,errors:array<int,string>} */
    public static function fromJson(string $json): array
    {
        $data = self::decode($json);

        $r = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];

        foreach ($data['features'] as $i => $feature) {
            $no = $i + 1;

            try {
                [$key, $attrs] = self::parse($feature);
            } catch (InvalidArgumentException $e) {
                $r['skipped']++;
                $r['errors'][] = "Fitur #{$no}: ".$e->getMessage();

                continue;
            }

            if ($key !== null) {
                $model = DataLahan::updateOrCreate($key, $attrs);
                $model->wasRecentlyCreated ? $r['created']++ : $r['updated']++;
            } else {
                DataLahan::create($attrs);
                $r['created']++;
            }
        }

        return $r;
    }

    /**
     * Mencatat riwayat kekritisan satu tahun (tahun sebelum tahun data utama) ke tabel data_lahan_temporal.
     * Berkas dibaca dengan aturan yang sama seperti impor data lahan. Petak dicocokkan dengan data_lahan lewat
     * pasangan (objectid, kecamatan); petak yang belum ada di data_lahan dilewati. Geometri tidak disimpan.
     * Impor ulang pada tahun yang sama memperbarui kelas dan luas petak, bukan menggandakannya.
     *
     * @return array{saved:int,skipped:int,errors:array<int,string>}
     */
    public static function riwayatFromJson(string $json, int $tahun): array
    {
        $data = self::decode($json);
        $r = ['saved' => 0, 'skipped' => 0, 'errors' => []];
        $now = now();

        foreach ($data['features'] as $i => $feature) {
            $no = $i + 1;

            try {
                [$key, $attrs] = self::parse($feature);
            } catch (InvalidArgumentException $e) {
                $r['skipped']++;
                $r['errors'][] = "Fitur #{$no}: ".$e->getMessage();

                continue;
            }

            $lahan = $key !== null ? DataLahan::where($key)->first() : null;
            if ($lahan === null) {
                $r['skipped']++;
                $r['errors'][] = "Fitur #{$no}: petak tidak ditemukan pada data lahan.";

                continue;
            }

            DB::table('data_lahan_temporal')->upsert(
                [[
                    'id_lahan'   => $lahan->id_lahan,
                    'tahun'      => $tahun,
                    'kritis'     => $attrs['kritis'],
                    'luas_ha'    => $attrs['luas_ha'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]],
                ['id_lahan', 'tahun'],
                ['kritis', 'luas_ha', 'updated_at'],
            );
            $r['saved']++;
        }

        return $r;
    }

    /** @return array{0:?array<string,int>,1:array<string,mixed>} [kunci upsert atau null, atribut] */
    private static function parse(mixed $feature): array
    {
        if (! is_array($feature) || ($feature['type'] ?? null) !== 'Feature') {
            throw new InvalidArgumentException('bukan objek Feature.');
        }

        $geom = $feature['geometry'] ?? null;
        if (! is_array($geom) || ! in_array($geom['type'] ?? null, ['Polygon', 'MultiPolygon'], true) || ! is_array($geom['coordinates'] ?? null)) {
            throw new InvalidArgumentException('geometri harus Polygon atau MultiPolygon.');
        }
        self::assertCoordinates($geom['coordinates'], $geom['type'] === 'Polygon' ? 3 : 4);

        $p = array_change_key_case((array) ($feature['properties'] ?? []), CASE_LOWER);

        // kecamatan
        $kecId = self::kecamatanId($p);
        if ($kecId === null) {
            $nama = $p['kecamatan'] ?? $p['kec_slug'] ?? '(kosong)';
            throw new InvalidArgumentException("kecamatan \"{$nama}\" tidak dikenali.");
        }

        // tingkat kekritisan
        $kritis = self::kritisLabel($p['kritis'] ?? $p['kritis_class'] ?? null);
        if ($kritis === null) {
            throw new InvalidArgumentException('tingkat kekritisan tidak dikenali.');
        }

        // luas (Ha)
        $luas = $p['luas'] ?? $p['luas_ha'] ?? null;
        $luas = is_numeric($luas) ? round((float) $luas, 2) : round(self::areaHa($geom), 2);

        // Kunci upsert = (objectid, kecamatan_id): objectid saja bisa kembar (poligon terpotong batas kecamatan),
        // tetapi pasangannya dengan kecamatan unik. id_lahan hanya cadangan bila berkas tidak memuat objectid.
        $oid = is_numeric($p['objectid'] ?? null) ? (int) $p['objectid'] : null;
        $idl = $p['id_lahan'] ?? $p['id'] ?? null;

        $key = match (true) {
            $oid !== null     => ['objectid' => $oid, 'kecamatan_id' => $kecId],
            is_numeric($idl)  => ['id_lahan' => (int) $idl],
            default           => null,
        };

        return [
            $key,
            [
                ...($oid !== null ? ['objectid' => $oid] : []),
                'wilayah'      => ($p['wilayah'] ?? null) ?: 'Kota Bengkulu',
                'kecamatan_id' => $kecId,
                'kecamatan'    => config("lahan.kecamatan.{$kecId}.nama"),
                'bpdas'        => ($p['bpdas'] ?? null) ?: config('lahan.bpdas_default'),
                'kritis'       => $kritis,
                'luas_ha'      => $luas,
                'geometri'     => $geom,
            ],
        ];
    }

    /**
     * Menormalkan masukan geometri manual: JSON string / array berupa Geometry, Feature, atau FeatureCollection
     * (fitur pertama). Hanya Polygon / MultiPolygon WGS84 [bujur, lintang]. Cincin yang belum tertutup ditutup otomatis.
     *
     * @return array{type:string,coordinates:array}
     */
    public static function normalizeGeometry(mixed $input): array
    {
        $g = is_string($input) ? json_decode($input, true) : $input;

        if (! is_array($g)) {
            throw new InvalidArgumentException('Geometri bukan JSON yang valid.');
        }
        if (($g['type'] ?? null) === 'FeatureCollection') {
            $g = $g['features'][0] ?? null;
        }
        if (is_array($g) && ($g['type'] ?? null) === 'Feature') {
            $g = $g['geometry'] ?? null;
        }
        if (! is_array($g) || ! in_array($g['type'] ?? null, ['Polygon', 'MultiPolygon'], true) || ! is_array($g['coordinates'] ?? null)) {
            throw new InvalidArgumentException('Geometri harus berupa Polygon atau MultiPolygon.');
        }

        self::assertCoordinates($g['coordinates'], $g['type'] === 'Polygon' ? 3 : 4);

        // tutup cincin yang belum tertutup; minimal 3 titik berbeda
        $tutup = function (array $ring) {
            if (count($ring) < 3) {
                throw new InvalidArgumentException('Polygon minimal memiliki 3 titik.');
            }
            if ($ring[0] !== $ring[count($ring) - 1]) {
                $ring[] = $ring[0];
            }
            if (count($ring) < 4) {
                throw new InvalidArgumentException('Polygon minimal memiliki 3 titik.');
            }

            return $ring;
        };

        $coords = $g['type'] === 'Polygon'
            ? array_map($tutup, $g['coordinates'])
            : array_map(fn ($poly) => array_map($tutup, $poly), $g['coordinates']);

        return ['type' => $g['type'], 'coordinates' => $coords];
    }

    public static function kecamatanId(array $props): ?int
    {
        $norm = fn ($s) => str_replace('singaran', 'singgaran', strtolower(trim((string) $s)));
        $nama = $norm($props['kecamatan'] ?? '');
        $slug = $norm($props['kec_slug'] ?? '');

        foreach (config('lahan.kecamatan') as $id => $k) {
            if (($nama !== '' && $norm($k['nama']) === $nama) || ($slug !== '' && $k['slug'] === $slug)) {
                return $id;
            }
        }

        return null;
    }

    public static function kritisLabel(mixed $v): ?string
    {
        $v = strtolower(trim((string) $v));
        if ($v === '') {
            return null;
        }

        foreach (config('lahan.kritis') as $class => $label) {
            if ($v === $class || $v === strtolower($label)) {
                return $label;
            }
        }

        return null;
    }

    private static function assertCoordinates(array $c, int $depth): void
    {
        if ($depth === 1) {
            if (count($c) < 2 || ! is_numeric($c[0]) || ! is_numeric($c[1]) || abs($c[0]) > 180 || abs($c[1]) > 90) {
                throw new InvalidArgumentException('koordinat tidak valid (harus [bujur, lintang] dalam WGS84).');
            }

            return;
        }

        if ($c === []) {
            throw new InvalidArgumentException('koordinat kosong.');
        }

        foreach ($c as $child) {
            if (! is_array($child)) {
                throw new InvalidArgumentException('struktur koordinat tidak valid.');
            }
            self::assertCoordinates($child, $depth - 1);
        }
    }

    /** Luas geodesik (Ha) dari geometri WGS84 (rumus luas poligon bola). */
    public static function areaHa(array $geom): float
    {
        $polys = $geom['type'] === 'Polygon' ? [$geom['coordinates']] : $geom['coordinates'];
        $m2 = 0.0;

        foreach ($polys as $rings) {
            foreach ($rings as $idx => $ring) {
                $a = self::ringArea($ring);
                $m2 += $idx === 0 ? $a : -$a; // cincin pertama = luar, sisanya lubang
            }
        }

        return abs($m2) / 10000;
    }

    private static function ringArea(array $ring): float
    {
        $R = 6378137.0;
        $n = count($ring);
        if ($n < 4) {
            return 0.0;
        }

        $sum = 0.0;
        for ($i = 0; $i < $n - 1; $i++) {
            [$x1, $y1] = $ring[$i];
            [$x2, $y2] = $ring[$i + 1];
            $sum += deg2rad($x2 - $x1) * (2 + sin(deg2rad($y1)) + sin(deg2rad($y2)));
        }

        return abs($sum * $R * $R / 2);
    }
}
