<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\BookingSeat;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Default (Admin & User)
        $admin = User::create([
            'name'     => 'Administrator Bioskop',
            'email'    => 'admin@cinetix.com',
            'password' => Hash::make('admin123'),
            'phone'    => '081299998888',
            'role'     => 'admin',
        ]);

        $user = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'user@example.com',
            'password' => Hash::make('user123'),
            'phone'    => '081234567890',
            'role'     => 'user',
        ]);

        // 2. Data Bioskop
        $cinema1 = Cinema::create([
            'name'    => 'Grand Cinema XXI Mall Central',
            'city'    => 'Jakarta',
            'address' => 'Jl. Jend. Sudirman Kav 21, Jakarta Pusat',
        ]);

        $cinema2 = Cinema::create([
            'name'    => 'Cinepolis Mega Plaza',
            'city'    => 'Surabaya',
            'address' => 'Jl. Basuki Rahmat No. 8-12, Surabaya',
        ]);

        $cinema3 = Cinema::create([
            'name'    => 'CGV Paris Van Java',
            'city'    => 'Bandung',
            'address' => 'Jl. Sukajadi No. 131-139, Bandung',
        ]);

        $cinema4 = Cinema::create([
            'name'    => 'Empire XXI Mal Malioboro',
            'city'    => 'Yogyakarta',
            'address' => 'Jl. Malioboro No. 52-58, Yogyakarta',
        ]);

        // 3. Data Film
        $m1 = Movie::create([
            'title'        => 'Avatar: The Way of Water',
            'slug'         => 'avatar-the-way-of-water',
            'genre'        => 'Sci-Fi / Action',
            'duration'     => 192,
            'rating'       => 8.8,
            'age_rating'   => '13+',
            'release_date' => '2026-05-10',
            'synopsis'     => 'Jake Sully hidup bersama keluarga barunya yang terbentuk di planet Pandora. Ketika ancaman lama kembali menyerang, Jake harus bekerja sama dengan Neytiri dan pasukan ras Na\'vi untuk melindungi planet mereka.',
            'poster_url'   => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=600&auto=format&fit=crop&q=80',
            'banner_url'   => 'https://images.unsplash.com/photo-1478760329108-5c3ed9d495a0?w=1600&auto=format&fit=crop&q=80',
            'trailer_url'  => 'https://www.youtube.com/embed/d9MyW72ELq0',
            'price'        => 50000,
            'is_popular'   => true,
            'is_showing'   => true,
        ]);

        $m2 = Movie::create([
            'title'        => 'Oppenheimer',
            'slug'         => 'oppenheimer',
            'genre'        => 'Biography / Drama / History',
            'duration'     => 180,
            'rating'       => 9.1,
            'age_rating'   => '17+',
            'release_date' => '2026-06-15',
            'synopsis'     => 'Kisah ilmuwan fisikawan Amerika J. Robert Oppenheimer yang memimpin Proyek Manhattan, eksplorasi riset penemuan senjata bom atom pertama di dunia.',
            'poster_url'   => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=600&auto=format&fit=crop&q=80',
            'banner_url'   => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?w=1600&auto=format&fit=crop&q=80',
            'trailer_url'  => 'https://www.youtube.com/embed/uYPbbksJxIg',
            'price'        => 50000,
            'is_popular'   => true,
            'is_showing'   => true,
        ]);

        $m3 = Movie::create([
            'title'        => 'Dune: Part Two',
            'slug'         => 'dune-part-two',
            'genre'        => 'Sci-Fi / Adventure',
            'duration'     => 166,
            'rating'       => 8.9,
            'age_rating'   => '13+',
            'release_date' => '2026-04-20',
            'synopsis'     => 'Paul Atreides bersatu dengan Chani dan kaum Fremen sambil membalas dendam terhadap para konspirator yang menghancurkan keluarganya.',
            'poster_url'   => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=600&auto=format&fit=crop&q=80',
            'banner_url'   => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=1600&auto=format&fit=crop&q=80',
            'trailer_url'  => 'https://www.youtube.com/embed/Way9Dexny3w',
            'price'        => 45000,
            'is_popular'   => true,
            'is_showing'   => true,
        ]);

        $m4 = Movie::create([
            'title'        => 'Interstellar: Remastered',
            'slug'         => 'interstellar-remastered',
            'genre'        => 'Sci-Fi / Drama',
            'duration'     => 169,
            'rating'       => 9.3,
            'age_rating'   => '13+',
            'release_date' => '2026-03-01',
            'synopsis'     => 'Sebuah tim penjelajah antariksa melakukan perjalanan melintasi lubang cacing (wormhole) di luar angkasa dalam upaya untuk memastikan kelangsungan hidup umat manusia.',
            'poster_url'   => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=600&auto=format&fit=crop&q=80',
            'banner_url'   => 'https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?w=1600&auto=format&fit=crop&q=80',
            'trailer_url'  => 'https://www.youtube.com/embed/zSWdZVtXT7E',
            'price'        => 45000,
            'is_popular'   => true,
            'is_showing'   => true,
        ]);

        $m5 = Movie::create([
            'title'        => 'Spider-Man: Beyond the Spider-Verse',
            'slug'         => 'spiderman-beyond-the-spider-verse',
            'genre'        => 'Animation / Action',
            'duration'     => 140,
            'rating'       => 8.7,
            'age_rating'   => 'SU',
            'release_date' => '2026-07-01',
            'synopsis'     => 'Miles Morales melanjutkan perjalanannya menjelajahi multiverse bersama Gwen Stacy dan menghadapi takdir baru yang belum pernah terungkap sebelumnya.',
            'poster_url'   => 'https://images.unsplash.com/photo-1635805737707-575885ab0820?w=600&auto=format&fit=crop&q=80',
            'banner_url'   => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=1600&auto=format&fit=crop&q=80',
            'trailer_url'  => 'https://www.youtube.com/embed/cqGjhVJWtEg',
            'price'        => 40000,
            'is_popular'   => true,
            'is_showing'   => true,
        ]);

        $m6 = Movie::create([
            'title'        => 'Pengabdi Setan 3: Kebangkitan',
            'slug'         => 'pengabdi-setan-3',
            'genre'        => 'Horror / Mystery',
            'duration'     => 119,
            'rating'       => 8.2,
            'age_rating'   => '17+',
            'release_date' => '2026-05-25',
            'synopsis'     => 'Rini dan adik-adiknya menyadari bahwa sekte misterius yang mengejar keluarga mereka tidak pernah berhenti dan kini menyebar ke pemukiman baru.',
            'poster_url'   => 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?w=600&auto=format&fit=crop&q=80',
            'banner_url'   => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=1600&auto=format&fit=crop&q=80',
            'trailer_url'  => 'https://www.youtube.com/embed/0hSptYxQ2ME',
            'price'        => 40000,
            'is_popular'   => false,
            'is_showing'   => true,
        ]);

        // 4. Data Jadwal Tayang (Showtimes)
        $today = date('Y-m-d');
        $st1 = Showtime::create([
            'movie_id'    => $m1->id,
            'cinema_id'   => $cinema1->id,
            'studio_name' => 'Studio 1 IMAX',
            'show_date'   => $today,
            'show_time'   => '13:00:00',
            'price'       => 55000,
        ]);

        Showtime::create([
            'movie_id'    => $m1->id,
            'cinema_id'   => $cinema1->id,
            'studio_name' => 'Studio 1 IMAX',
            'show_date'   => $today,
            'show_time'   => '16:30:00',
            'price'       => 55000,
        ]);

        Showtime::create([
            'movie_id'    => $m1->id,
            'cinema_id'   => $cinema2->id,
            'studio_name' => 'Deluxe Room A',
            'show_date'   => $today,
            'show_time'   => '14:00:00',
            'price'       => 50000,
        ]);

        Showtime::create([
            'movie_id'    => $m2->id,
            'cinema_id'   => $cinema1->id,
            'studio_name' => 'Studio 2 Atmos',
            'show_date'   => $today,
            'show_time'   => '13:15:00',
            'price'       => 50000,
        ]);

        Showtime::create([
            'movie_id'    => $m3->id,
            'cinema_id'   => $cinema1->id,
            'studio_name' => 'Studio 3',
            'show_date'   => $today,
            'show_time'   => '14:30:00',
            'price'       => 45000,
        ]);

        Showtime::create([
            'movie_id'    => $m4->id,
            'cinema_id'   => $cinema3->id,
            'studio_name' => 'Studio 4',
            'show_date'   => $today,
            'show_time'   => '15:00:00',
            'price'       => 45000,
        ]);

        Showtime::create([
            'movie_id'    => $m5->id,
            'cinema_id'   => $cinema4->id,
            'studio_name' => 'Studio Empire 1',
            'show_date'   => $today,
            'show_time'   => '15:45:00',
            'price'       => 40000,
        ]);

        // 5. Booking Awal
        $booking = Booking::create([
            'booking_code'   => 'BK-CINEMA-9821',
            'user_id'        => $user->id,
            'showtime_id'    => $st1->id,
            'customer_name'  => 'Budi Santoso',
            'customer_email' => 'user@example.com',
            'customer_phone' => '081234567890',
            'total_seats'    => 2,
            'total_price'    => 110000,
            'payment_method' => 'QRIS',
            'payment_status' => 'PAID',
        ]);

        BookingSeat::create([
            'booking_id'  => $booking->id,
            'seat_number' => 'C4',
        ]);

        BookingSeat::create([
            'booking_id'  => $booking->id,
            'seat_number' => 'C5',
        ]);
    }
}
