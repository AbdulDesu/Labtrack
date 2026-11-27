<?php

namespace Database\Seeders;

use App\Enums\BorrowingStatus;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (1 Admin + 2 Mahasiswa/Peminjam)
        $admin = User::create([
            'name' => 'Admin Lab',
            'email' => 'admin@labtrack.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@labtrack.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_USER,
        ]);

        $siti = User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@labtrack.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_USER,
        ]);

        // 2. Seed 4 Categories
        $iot = Category::create([
            'name' => 'Mikrokontroler & IoT',
            'description' => 'Board mikrokontroler, modul sensor, dan perangkat Internet of Things.',
        ]);

        $elektronika = Category::create([
            'name' => 'Alat Ukur & Elektronika',
            'description' => 'Multimeter, osiloskop, power supply, dan peralatan solder.',
        ]);

        $jaringan = Category::create([
            'name' => 'Jaringan & Komputer',
            'description' => 'Router, switch, crimping tool, kabel tester, dan perangkat jaringan.',
        ]);

        $av = Category::create([
            'name' => 'Audio Visual & Presentasi',
            'description' => 'Proyektor, kamera dokumentasi, mikrofon, dan tripod.',
        ]);

        // 3. Seed 8 Items (mencakup status stok: Tersedia, Menipis, dan Habis)
        $arduino = Item::create([
            'category_id' => $iot->id,
            'code' => 'IOT-001',
            'name' => 'Arduino Uno R3 Starter Kit',
            'description' => 'Board Arduino Uno R3 lengkap dengan kabel USB dan breadboard.',
            'stock' => 12,
            'location' => 'Rak A-1',
        ]);

        $esp32 = Item::create([
            'category_id' => $iot->id,
            'code' => 'IOT-002',
            'name' => 'ESP32 DevKit V1 WiFi + Bluetooth',
            'description' => 'Modul ESP32 30-pin siap pakai untuk praktikum IoT.',
            'stock' => 2, // Menipis
            'location' => 'Rak A-2',
        ]);

        $multimeter = Item::create([
            'category_id' => $elektronika->id,
            'code' => 'ELK-001',
            'name' => 'Digital Multimeter Fluke 115',
            'description' => 'Multimeter digital True-RMS untuk pengukuran tegangan dan arus.',
            'stock' => 6,
            'location' => 'Rak B-1',
        ]);

        $osiloskop = Item::create([
            'category_id' => $elektronika->id,
            'code' => 'ELK-002',
            'name' => 'Osiloskop Digital Rigol 100MHz',
            'description' => 'Osiloskop 4-channel 100MHz dengan 2 probe standar.',
            'stock' => 1, // Menipis
            'location' => 'Lemari Kaca B-2',
        ]);

        $mikrotik = Item::create([
            'category_id' => $jaringan->id,
            'code' => 'NET-001',
            'name' => 'Router MikroTik hEX RB750Gr3',
            'description' => 'Router Gigabit 5-port untuk praktikum routing dan firewall.',
            'stock' => 8,
            'location' => 'Rak C-1',
        ]);

        $lanTester = Item::create([
            'category_id' => $jaringan->id,
            'code' => 'NET-002',
            'name' => 'LAN Cable Tester + Crimping Kit',
            'description' => 'Set tang crimping RJ45 dan LAN tester baterai 9V.',
            'stock' => 5,
            'location' => 'Rak C-2',
        ]);

        $proyektor = Item::create([
            'category_id' => $av->id,
            'code' => 'AV-001',
            'name' => 'Proyektor Epson EB-X500',
            'description' => 'Proyektor XGA 3600 Lumens termasuk kabel HDMI dan remote.',
            'stock' => 0, // Habis
            'location' => 'Lemari AV-1',
        ]);

        $tripod = Item::create([
            'category_id' => $av->id,
            'code' => 'AV-002',
            'name' => 'Tripod Kamera Takara ECO-193A',
            'description' => 'Tripod aluminium maksimal tinggi 140cm dengan phone holder.',
            'stock' => 4,
            'location' => 'Lemari AV-2',
        ]);

        // 4. Seed 5 Dummy Borrowings (berbagai status untuk demo & dashboard)
        Borrowing::create([
            'user_id' => $budi->id,
            'item_id' => $arduino->id,
            'quantity' => 2,
            'borrow_date' => now()->subDays(5)->toDateString(),
            'return_date' => now()->subDays(2)->toDateString(),
            'returned_at' => now()->subDays(2),
            'purpose' => 'Praktikum Sistem Embedded pertemuan 4.',
            'status' => BorrowingStatus::Returned,
            'admin_note' => 'Barang kembali lengkap dan berfungsi normal.',
        ]);

        Borrowing::create([
            'user_id' => $budi->id,
            'item_id' => $mikrotik->id,
            'quantity' => 1,
            'borrow_date' => now()->subDay()->toDateString(),
            'return_date' => now()->addDays(3)->toDateString(),
            'returned_at' => null,
            'purpose' => 'Simulasi konfigurasi OSPF untuk tugas Jaringan Komputer.',
            'status' => BorrowingStatus::Approved,
            'admin_note' => 'Disetujui, harap kembalikan bersama adaptor.',
        ]);

        Borrowing::create([
            'user_id' => $siti->id,
            'item_id' => $esp32->id,
            'quantity' => 1,
            'borrow_date' => now()->toDateString(),
            'return_date' => now()->addDays(4)->toDateString(),
            'returned_at' => null,
            'purpose' => 'Prototipe sensor suhu ruangan tugas akhir.',
            'status' => BorrowingStatus::Pending,
            'admin_note' => null,
        ]);

        Borrowing::create([
            'user_id' => $budi->id,
            'item_id' => $multimeter->id,
            'quantity' => 1,
            'borrow_date' => now()->toDateString(),
            'return_date' => now()->addDays(2)->toDateString(),
            'returned_at' => null,
            'purpose' => 'Pengujian rangkaian catu daya 5V di lab.',
            'status' => BorrowingStatus::Pending,
            'admin_note' => null,
        ]);

        Borrowing::create([
            'user_id' => $siti->id,
            'item_id' => $proyektor->id,
            'quantity' => 1,
            'borrow_date' => now()->subDays(3)->toDateString(),
            'return_date' => now()->subDay()->toDateString(),
            'returned_at' => null,
            'purpose' => 'Presentasi kegiatan himpunan di luar jam praktikum.',
            'status' => BorrowingStatus::Rejected,
            'admin_note' => 'Stok proyektor sedang digunakan untuk seminar lab.',
        ]);
    }
}
