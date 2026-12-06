<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\UserKhp;
use App\Models\Dokter;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $passwordDefault = Hash::make('user123');

        // Helper otomatis menyesuaikan kolom yang benar-benar ada di database
        $insertSmart = function (string $table, array $data, bool $getId = false) {
            $columns = Schema::getColumnListing($table);
            $filtered = array_intersect_key($data, array_flip($columns));
            return $getId
                ? DB::table($table)->insertGetId($filtered)
                : DB::table($table)->insert($filtered);
        };

        // 1. Akun Admin & User Default
        UserKhp::firstOrCreate(
            ['username' => 'admin'],
            [
                'password'     => Hash::make('admin123'),
                'nama_lengkap' => 'Administrator KHP Vet',
                'no_hp'        => '081234567890',
                'level'        => 'admin',
            ]
        );

        $maharani = UserKhp::firstOrCreate(
            ['username' => 'maharani'],
            [
                'password'     => $passwordDefault,
                'nama_lengkap' => 'Maharani Putri',
                'no_hp'        => '081298765432',
                'level'        => 'user',
            ]
        );

        // 2. Generate 25 Pemilik Hewan (User) dengan Faker id_ID
        $userIds = [$maharani->user_id];
        for ($i = 1; $i <= 25; $i++) {
            $user = UserKhp::create([
                'username'     => $faker->unique()->userName() . rand(100, 999),
                'password'     => $passwordDefault,
                'nama_lengkap' => $faker->name(),
                'no_hp'        => '08' . $faker->numerify('##########'),
                'level'        => 'user',
            ]);
            $userIds[] = $user->user_id;
        }

        // 3. Data Dokter Default + 8 Dokter Faker (Total 10 Dokter)
        $dokterDefault = [
            ['nama_dokter' => 'drh. Andi Pratama', 'spesialis' => 'Bedah & Penyakit Dalam Hewan Kecil', 'status_dokter' => 'Ada'],
            ['nama_dokter' => 'drh. Sinta Dewi', 'spesialis' => 'Vaksinasi & Grooming Medis', 'status_dokter' => 'Ada'],
        ];

        $dokterIds = [];
        foreach ($dokterDefault as $dok) {
            $d = Dokter::firstOrCreate(['nama_dokter' => $dok['nama_dokter']], $dok);
            $dokterIds[] = $d->dokter_id;
        }

        $spesialisList = [
            'Bedah & Ortopedi Hewan',
            'Dermatologi & Alergi Hewan',
            'Hewan Eksotik & Mamalia Kecil',
            'Penyakit Dalam & Nutrisi',
            'Kardiologi & USG Veteriner',
            'Vaksinasi & Sterilisasi',
        ];

        for ($i = 1; $i <= 8; $i++) {
            $d = Dokter::create([
                'nama_dokter'   => 'drh. ' . $faker->firstName() . ' ' . $faker->lastName(),
                'spesialis'     => $faker->randomElement($spesialisList),
                'status_dokter' => $faker->randomElement(['Ada', 'Ada', 'Ada', 'Tidak Ada']),
            ]);
            $dokterIds[] = $d->dokter_id;
        }

        // 4. Generate 40 Pasien Hewan (otomatis cocok dengan ras_hewan / umur / jenis_kelamin jika ada)
        $daftarHewan = [
            'Kucing'  => ['Persia', 'Anggora', 'British Shorthair', 'Domestik', 'Scottish Fold', 'Maine Coon'],
            'Anjing'  => ['Golden Retriever', 'Pomeranian', 'Poodle', 'Shih Tzu', 'Husky', 'Beagle'],
            'Kelinci' => ['Holland Lop', 'Netherland Dwarf', 'Rex', 'Flemish Giant'],
            'Marmut'  => ['American', 'Abyssinian', 'Peruvian'],
            'Hamster' => ['Syrian', 'Campbell', 'Winter White'],
        ];
        $namaPanggilan = [
            'Milo',
            'Cimeng',
            'Mochi',
            'Oreo',
            'Luna',
            'Simba',
            'Boba',
            'Coco',
            'Kiko',
            'Bella',
            'Max',
            'Chiko',
            'Nala',
            'Piko',
            'Toby',
            'Snowy',
            'Miko',
            'Kuro',
            'Brownie',
            'Ciko',
            'Pochi',
            'Gembul',
            'Bubu',
            'Lulu'
        ];

        $hewanList = [];
        for ($i = 1; $i <= 40; $i++) {
            $jenis = $faker->randomElement(array_keys($daftarHewan));
            $ras   = $faker->randomElement($daftarHewan[$jenis]);
            $nama  = trim($faker->randomElement($namaPanggilan) . ' ' . $faker->randomElement(['Jr', 'II', 'Mini', 'Cute', '']));
            $owner = $faker->randomElement($userIds);
            $umur  = $faker->numberBetween(1, 8) . ' Tahun ' . $faker->numberBetween(0, 11) . ' Bulan';

            $hewanId = $insertSmart('hewan', [
                'user_id'       => $owner,
                'nama_hewan'    => $nama,
                'jenis_hewan'   => $jenis,
                'ras_hewan'     => $ras,
                'ras'           => $ras,
                'jenis_kelamin' => $faker->randomElement(['Jantan', 'Betina']),
                'umur'          => $umur,
                'umur_hewan'    => $umur,
                'created_at'    => now(),
                'updated_at'    => now(),
            ], true);

            $hewanList[] = [
                'hewan_id'    => $hewanId,
                'user_id'     => $owner,
                'nama_hewan'  => $nama,
                'jenis_hewan' => $jenis,
            ];
        }

        // 5. Generate 100 Data Booking + Pembayaran DP + Rekam Medis
        $keluhanList = [
            'Nafsu makan menurun drastis sejak 2 hari lalu dan lemas',
            'Muntah-muntah setelah makan dan mencret ringan',
            'Vaksinasi tahunan lengkap dan pemeriksaan kesehatan rutin',
            'Gatal-gatal pada kulit, bulu rontok di area telinga dan leher',
            'Mata berair dan bersin-bersin terus sejak kemarin',
            'Kaki belakang pincang setelah melompat dari tempat tinggi',
            'Konsultasi rencana sterilisasi dan cek darah pra-operasi',
            'Telinga berbau tidak sedap dan sering digaruk (indikasi ear mites)',
            'Demam tinggi dan hidung kering',
            'Scaling karang gigi dan pemeriksaan mulut',
        ];

        $diagnosaList = [
            'Infeksi saluran pernapasan atas (ISPA) ringan / Flu kucing',
            'Gastroenteritis akut akibat perubahan pakan mendadak',
            'Scabies & infestasi tungau telinga (Otodectes cynotis)',
            'Dermatitis alergi disertai infeksi jamur ringan',
            'Kondisi tubuh sehat, layak diberikan vaksinasi tahunan',
            'Sprain / keseleo ringan pada otot kaki belakang',
            'Konjungtivitis bakteri ringan pada mata kanan',
            'Gingivitis dan penumpukan kalkulus gigi',
        ];

        $obatList = [
            'Amoxicillin 50mg (2x1 hari), Vitamin B-Complex, serta pakan basah recovery',
            'Pemberian obat tetes telinga antiparasit, pembersihan saluran telinga, dan salep anti-jamur',
            'Injeksi anti-inflamasi, suplemen sendi, dan pembatasan aktivitas fisik selama 5 hari',
            'Vaksinasi Tricat/Rabies dosis tahunan dan obat cacing spektrum luas',
            'Salep mata antibiotik Gentamicin (3x sehari) dan multivitamin peningkat imun',
            'Probiotik pencernaan, Kaolin-Pectin suspensi, dan diet gastrointestinal selama 7 hari',
        ];

        for ($i = 1; $i <= 100; $i++) {
            $hewan = $faker->randomElement($hewanList);
            $dokterId = $faker->randomElement($dokterIds);
            $tanggalBooking = $faker->dateTimeBetween('-3 months', '+2 weeks')->format('Y-m-d');

            if ($i <= 55) {
                $statusBooking  = 'Selesai';
                $statusDp       = 'Terverifikasi';
                $tanggalBooking = $faker->dateTimeBetween('2026-09-01', '2026-12-06')->format('Y-m-d');
            } elseif ($i <= 75) {
                $statusBooking  = 'Disetujui';
                $statusDp       = 'Terverifikasi';
                $tanggalBooking = $faker->dateTimeBetween('2026-12-08', '2027-02-28')->format('Y-m-d');
            } elseif ($i <= 90) {
                $statusBooking  = 'Pending';
                $statusDp       = 'Menunggu Verifikasi';
                $tanggalBooking = $faker->dateTimeBetween('2026-12-08', '2027-02-28')->format('Y-m-d');
            } else {
                $statusBooking  = 'Ditolak';
                $statusDp       = 'Ditolak';
                $tanggalBooking = $faker->dateTimeBetween('2026-12-08', '2027-02-28')->format('Y-m-d');
            }

            $bookingId = $insertSmart('booking', [
                'user_id'         => $hewan['user_id'],
                'hewan_id'        => $hewan['hewan_id'],
                'dokter_id'       => $dokterId,
                'tanggal_booking' => $tanggalBooking,
                'keluhan'         => $faker->randomElement($keluhanList),
                'no_antrean'      => ($i % 15) + 1,
                'status_booking'  => $statusBooking,
                'nama_hewan'      => $hewan['nama_hewan'],
                'jenis_hewan'     => $hewan['jenis_hewan'],
                'created_at'      => now(),
                'updated_at'      => now(),
            ], true);

            $insertSmart('pembayaran_dp', [
                'booking_id'         => $bookingId,
                'jumlah_dp'          => $faker->randomElement([20000]),
                'bukti_transfer'     => 'bukti_dp/dummy_transfer_' . (($i % 5) + 1) . '.jpg',
                'status_verifikasi'  => $statusDp,
                'tanggal_pembayaran' => $tanggalBooking . ' ' . $faker->time('H:i:s'),
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);

            if ($statusBooking === 'Selesai') {
                $terapi = $faker->randomElement($obatList);
                $insertSmart('rekam_medis', [
                    'hewan_id'        => $hewan['hewan_id'],
                    'booking_id'      => $bookingId,
                    'dokter_id'       => $dokterId,
                    'tanggal_periksa' => $tanggalBooking,
                    'diagnosa'        => $faker->randomElement($diagnosaList),
                    'terapi_obat'     => $terapi,
                    'obat'            => $terapi,
                    'tindakan'        => 'Pemeriksaan fisik lengkap dan pemberian terapi medis',
                    'catatan'         => 'Kontrol ulang dalam 7 hari apabila gejala belum membaik',
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }
        }
    }
}
