<?php

namespace Database\Seeders;

use App\Models\Court;
use App\Models\Venue;
use App\Models\VenueReview;
use Illuminate\Database\Seeder;

/**
 * Data awal katalog venue (jadwal/ketersediaan TIDAK diseed: dihitung dari tabel bookings).
 * Aman dijalankan berulang (updateOrCreate berdasarkan slug).
 */
class VenueSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->venues() as $data) {
            $courts = $data['courts'];
            unset($data['courts']);

            $data['rules'] = $this->rulesFor($data['sport']);

            $venue = Venue::updateOrCreate(['slug' => $data['slug']], $data);

            $this->seedPhotos($venue);
            $this->seedDemoReviews($venue);

            foreach ($courts as $court) {
                Court::updateOrCreate(
                    ['venue_id' => $venue->id, 'name' => $court['name']],
                    $court,
                );
            }
        }
    }

    /**
     * Aturan venue (contoh isi awal; pengelola dapat mengubahnya nanti).
     *
     * @return array<int, string>
     */
    private function rulesFor(string $sport): array
    {
        $specific = match ($sport) {
            'futsal', 'mini-soccer' => 'Gunakan sepatu futsal atau sepatu non-marking; sepatu sepak bola berpaku dilarang.',
            'badminton' => 'Gunakan sepatu indoor non-marking; raket dan shuttlecock dibawa sendiri.',
            'basket' => 'Gunakan sepatu basket indoor yang bersih dan non-marking.',
            default => 'Gunakan perlengkapan olahraga yang sesuai.',
        };

        return [
            $specific,
            'Datang 10 menit sebelum jadwal; keterlambatan tidak memperpanjang waktu sewa.',
            'Dilarang merokok dan membawa minuman beralkohol ke area lapangan.',
            'Pembatalan sebelum pembayaran gratis. Setelah dibayar, hubungi pengelola venue.',
            'Kerusakan fasilitas akibat kelalaian pemain menjadi tanggung jawab penyewa.',
        ];
    }

    /** Galeri: foto utama venue + foto kompleks. Pengelola dapat menambah foto lain nanti. */
    private function seedPhotos(Venue $venue): void
    {
        $venue->photos()->updateOrCreate(['path' => $venue->image], ['caption' => 'Lapangan utama', 'sort' => 0]);
        $venue->photos()->updateOrCreate(['path' => 'images/hero-arena.jpg'], ['caption' => 'Kompleks venue', 'sort' => 1]);
    }

    /** Ulasan CONTOH untuk pratinjau (hanya lokal/testing atau saat VENYOU_DEMO_DATA=true; tidak pernah di produksi). */
    private function seedDemoReviews(Venue $venue): void
    {
        if (! (app()->environment(['local', 'testing']) || config('venyou.demo_data'))) {
            return;
        }

        $samples = [
            ['Rizky A.', 5, 'Lapangan bersih, lantainya nyaman dan pencahayaan terang. Booking lewat web gampang, jadwalnya jelas.'],
            ['Nadia P.', 5, 'Pelayanan ramah dan fasilitasnya lengkap. Parkir luas, cocok untuk main rombongan.'],
            ['Fajar R.', 4, 'Kualitas lapangan bagus. Jam malam cepat penuh, jadi sebaiknya pesan jauh hari.'],
            ['Dewi S.', 4, 'Lokasi mudah dijangkau dan harganya sepadan. Toilet dan ruang ganti bersih.'],
        ];

        foreach ($samples as $i => [$name, $rating, $comment]) {
            VenueReview::updateOrCreate(
                ['venue_id' => $venue->id, 'reviewer_name' => $name],
                ['rating' => $rating, 'comment' => $comment, 'created_at' => now()->subDays(3 + $i * 5)],
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function venues(): array
    {
        return [
            [
                'slug' => 'arena-futsal-pro-surabaya', 'name' => 'Arena Futsal Pro Surabaya', 'sport' => 'futsal',
                'city' => 'Surabaya', 'area' => 'Surabaya Barat',
                'address' => 'Jl. Mayjen Sungkono No. 88, Dukuh Pakis, Kota Surabaya, Jawa Timur',
                'latitude' => -7.2912450, 'longitude' => 112.7115800,
                'description' => 'Venue futsal standar nasional dengan lantai interlock berperedam getaran dan pencahayaan LED turnamen. Lokasi strategis di pusat kota dengan fasilitas lengkap dan ruang ganti ber-AC.',
                'image' => 'images/venue-futsal.jpg', 'badge' => 'Populer', 'open_hour' => 7, 'close_hour' => 23,
                'rating' => 4.9, 'reviews_count' => 148,
                'facilities' => ['Parkir Luas', 'Loker Pribadi', 'Kantin', 'Toilet Bersih', 'WiFi Cepat', 'Musholla'],
                'courts' => [
                    ['name' => 'Lapangan 1 (Interlock Pro)', 'surface' => 'Interlock Vinyl 8mm (Standar BFA)', 'size' => '25 x 15 Meter', 'price_per_hour' => 120000],
                    ['name' => 'Lapangan 2 (Rumput Sintetis)', 'surface' => 'Rumput Sintetis Monofilament 5cm', 'size' => '26 x 16 Meter', 'price_per_hour' => 140000],
                ],
            ],
            [
                'slug' => 'gor-badminton-jaya-sidoarjo', 'name' => 'GOR Badminton Jaya Utama', 'sport' => 'badminton',
                'city' => 'Sidoarjo', 'area' => 'Waru',
                'address' => 'Jl. Brigjend Katamso No. 42, Waru, Kabupaten Sidoarjo, Jawa Timur',
                'latitude' => -7.3568100, 'longitude' => 112.7429500,
                'description' => 'GOR Badminton dengan 6 lapangan karpet Taraflex kelas dunia. Bebas hembusan angin, pencahayaan vertikal tanpa silau, dan tribun penonton nyaman untuk latihan maupun sparring.',
                'image' => 'images/venue-badminton.jpg', 'badge' => 'Pilihan Komunitas', 'open_hour' => 6, 'close_hour' => 23,
                'rating' => 4.8, 'reviews_count' => 96,
                'facilities' => ['Karpet Standar BWF', 'Parkir Motor/Mobil', 'Kantin Minuman', 'Tribun Penonton', 'Musholla'],
                'courts' => [
                    ['name' => 'Court A (Taraflex Pro)', 'surface' => 'Karpet Taraflex BWF Approved', 'size' => '13,4 x 6,1 Meter', 'price_per_hour' => 65000],
                    ['name' => 'Court B (Taraflex Pro)', 'surface' => 'Karpet Taraflex BWF Approved', 'size' => '13,4 x 6,1 Meter', 'price_per_hour' => 65000],
                ],
            ],
            [
                'slug' => 'hoops-basketball-arena-surabaya', 'name' => 'Hoops Basketball Arena', 'sport' => 'basket',
                'city' => 'Surabaya', 'area' => 'Surabaya Timur',
                'address' => 'Jl. Dr. Ir. H. Soekarno (MERR) No. 112, Rungkut, Kota Surabaya, Jawa Timur',
                'latitude' => -7.3210400, 'longitude' => 112.7812600,
                'description' => 'Arena bola basket indoor berstandar FIBA pertama di kawasan MERR dengan lantai maple wood impor, ring pegas hidrolik, dan pendingin ruangan full AC demi kenyamanan pertandingan.',
                'image' => 'images/venue-basket.jpg', 'badge' => 'Indoor Full AC', 'open_hour' => 8, 'close_hour' => 22,
                'rating' => 4.9, 'reviews_count' => 112,
                'facilities' => ['Full AC Indoor', 'Papan Ring Hidrolik FIBA', 'Scoreboard Digital', 'Loker & Shower Air Panas', 'Parkir Mobil Luas'],
                'courts' => [
                    ['name' => 'Full Court Utama (Maple Wood)', 'surface' => 'Kayu Maple FIBA Grade 1', 'size' => '28 x 15 Meter', 'price_per_hour' => 150000],
                ],
            ],
            [
                'slug' => 'kenjeran-mini-soccer-park', 'name' => 'Kenjeran Mini Soccer Park', 'sport' => 'mini-soccer',
                'city' => 'Surabaya', 'area' => 'Surabaya Utara',
                'address' => 'Jl. Pantai Kenjeran Indah No. 5, Kenjeran, Kota Surabaya, Jawa Timur',
                'latitude' => -7.2465200, 'longitude' => 112.7963400,
                'description' => 'Lapangan mini soccer 7 vs 7 dengan rumput sintetis kualitas terbaik, drainase anti becek, dan lampu stadion terang benderang untuk sensasi main malam hari yang berkesan.',
                'image' => 'images/venue-minisoccer.jpg', 'badge' => 'Rumput Sintetis FIFA', 'open_hour' => 6, 'close_hour' => 24,
                'rating' => 4.7, 'reviews_count' => 84,
                'facilities' => ['Rumput Standar FIFA', 'Lampu Sorot Malam', 'Kafe & Resto Outdoor', 'Ruang Ganti Tim', 'Parkir Bus & Mobil'],
                'courts' => [
                    ['name' => 'Pitch A (Stadion Kenjeran)', 'surface' => 'Rumput Sintetis FIFA Quality Pro', 'size' => '50 x 30 Meter', 'price_per_hour' => 250000],
                ],
            ],
            [
                'slug' => 'viva-sport-hall-malang', 'name' => 'Viva Sport Hall Malang', 'sport' => 'futsal',
                'city' => 'Malang', 'area' => 'Lowokwaru',
                'address' => 'Jl. Soekarno Hatta No. 25, Lowokwaru, Kota Malang, Jawa Timur',
                'latitude' => -7.9438500, 'longitude' => 112.6152900,
                'description' => 'Pusat futsal favorit komunitas dan mahasiswa di kawasan Suhat Malang. Tarif terjangkau, lantai interlock mulus, dan kantin lengkap.',
                'image' => 'images/venue-futsal.jpg', 'badge' => 'Dekat Kampus', 'open_hour' => 8, 'close_hour' => 23,
                'rating' => 4.8, 'reviews_count' => 67,
                'facilities' => ['Parkir Luas', 'Kantin Mahasiswa', 'Loker', 'Shower'],
                'courts' => [
                    ['name' => 'Lapangan Suhat 1', 'surface' => 'Vinyl Interlock', 'size' => '25 x 15 Meter', 'price_per_hour' => 95000],
                ],
            ],
            [
                'slug' => 'smash-badminton-center-surabaya', 'name' => 'Smash Badminton Center', 'sport' => 'badminton',
                'city' => 'Surabaya', 'area' => 'Surabaya Selatan',
                'address' => 'Jl. Raya Jemursari No. 55, Wonocolo, Kota Surabaya, Jawa Timur',
                'latitude' => -7.3227900, 'longitude' => 112.7484200,
                'description' => 'Pusat latihan bulu tangkis modern dengan 8 lapangan karpet hijau standar PBSI. Dilengkapi pro shop untuk senar raket dan bola kok.',
                'image' => 'images/venue-badminton.jpg', 'badge' => 'Terpopuler', 'open_hour' => 7, 'close_hour' => 23,
                'rating' => 4.9, 'reviews_count' => 135,
                'facilities' => ['Karpet BWF', 'Parkir Mobil Luas', 'Toko Shuttlecock & Raket', 'Kantin', 'WiFi'],
                'courts' => [
                    ['name' => 'Court 1 (VIP Taraflex)', 'surface' => 'Karpet Taraflex Green Pro', 'size' => '13,4 x 6,1 Meter', 'price_per_hour' => 70000],
                    ['name' => 'Court 2 (VIP Taraflex)', 'surface' => 'Karpet Taraflex Green Pro', 'size' => '13,4 x 6,1 Meter', 'price_per_hour' => 70000],
                ],
            ],
        ];
    }
}
