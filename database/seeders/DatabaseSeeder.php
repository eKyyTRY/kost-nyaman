<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\Contract;
use App\Models\Expense;
use App\Models\Facility;
use App\Models\Payment;
use App\Models\Penghuni;
use App\Models\Property;
use App\Models\Repair;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'owner@kost.test'],
            [
                'name' => 'Pemilik Kost',
                'password' => bcrypt('password'),
                'role' => 'owner',
            ],
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@kost.test'],
            [
                'name' => 'Admin Operasional',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ],
        );

        $property = Property::firstOrCreate(
            ['nama' => 'Kost Nyaman'],
            [
                'alamat' => 'Jl. Melati No. 10, Bandung',
                'kota' => 'Bandung',
                'no_hp' => '6281234567890',
                'status' => 'aktif',
            ],
        );

        $owner->properties()->syncWithoutDetaching([$property->id]);

        $rooms = collect([
            ['nomor_kamar' => 'A1', 'tipe' => 'Standard', 'lantai' => '1', 'harga' => 1500000, 'fasilitas' => 'Kasur, lemari, kipas angin, WiFi'],
            ['nomor_kamar' => 'A2', 'tipe' => 'Standard', 'lantai' => '1', 'harga' => 1500000, 'fasilitas' => 'Kasur, lemari, kipas angin, WiFi'],
            ['nomor_kamar' => 'B1', 'tipe' => 'Deluxe', 'lantai' => '2', 'harga' => 2000000, 'fasilitas' => 'Kasur, lemari, AC, kamar mandi dalam, WiFi'],
        ])->map(fn (array $room) => Room::firstOrCreate(
            ['property_id' => $property->id, 'nomor_kamar' => $room['nomor_kamar']],
            [...$room, 'property_id' => $property->id, 'status' => 'kosong'],
        ));

        $penghuni = Penghuni::firstOrCreate(
            ['nama' => 'Budi Santoso'],
            [
                'nik' => '3273010101010001',
                'no_hp' => '6281298765432',
                'kontak_darurat' => '6281211112222',
                'alamat' => 'Jl. Kenanga No. 5, Bandung',
                'status' => 'aktif',
            ],
        );

        $contract = Contract::firstOrCreate(
            ['penghuni_id' => $penghuni->id, 'room_id' => $rooms[2]->id, 'status' => 'aktif'],
            [
                'property_id' => $property->id,
                'tanggal_mulai' => now()->startOfMonth()->toDateString(),
                'harga_sewa' => $rooms[2]->harga,
                'deposit' => 500000,
            ],
        );

        $rooms[2]->update(['status' => 'terisi']);

        Payment::firstOrCreate(
            ['contract_id' => $contract->id, 'periode' => now()->format('Y-m')],
            [
                'nomor_invoice' => 'INV-DEMO-001',
                'jatuh_tempo' => now()->startOfMonth()->addDays(9)->toDateString(),
                'nominal' => $contract->harga_sewa,
                'denda' => 0,
                'status' => 'belum_lunas',
            ],
        );

        Expense::firstOrCreate(
            ['property_id' => $property->id, 'kategori' => 'listrik', 'tanggal' => now()->startOfMonth()->toDateString()],
            [
                'nominal' => 350000,
                'vendor' => 'PLN',
                'keterangan' => 'Token listrik area bersama',
            ],
        );

        Facility::firstOrCreate(
            ['property_id' => $property->id, 'nama' => 'WiFi'],
            [
                'tipe' => 'umum',
                'jumlah' => 1,
                'status' => 'aktif',
                'keterangan' => 'Internet 100 Mbps',
            ],
        );

        $complaint = Complaint::firstOrCreate(
            ['penghuni_id' => $penghuni->id, 'judul' => 'AC kurang dingin'],
            [
                'room_id' => $rooms[2]->id,
                'kategori' => 'Pendingin',
                'deskripsi' => 'AC menyala tetapi tidak dingin sejak kemarin.',
                'prioritas' => 'sedang',
                'status' => 'diproses',
            ],
        );

        Repair::firstOrCreate(
            ['complaint_id' => $complaint->id, 'judul' => 'Servis AC kamar B1'],
            [
                'room_id' => $rooms[2]->id,
                'deskripsi' => 'Pembersihan dan pengecekan freon.',
                'biaya' => 150000,
                'vendor' => 'Teknisi AC',
                'status' => 'dikerjakan',
                'tanggal' => now()->toDateString(),
            ],
        );
    }
}
