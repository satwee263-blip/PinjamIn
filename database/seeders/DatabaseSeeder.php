<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\LoanReturn;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin
        $admin = User::create([
            'name' => 'Administrator Sekolah',
            'nis' => null,
            'email' => 'admin@pinjamin.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. 5 Akun Siswa
        $siswa1 = User::create([
            'name' => 'Satria Fitra Nugraha',
            'nis' => '12511350',
            'email' => 'satriafitranugraha@smkwikrama.sch.id',
            'password' => Hash::make('12511350'),
            'role' => 'siswa',
        ]);

        $siswa2 = User::create([
            'name' => 'Siti Nurhaliza',
            'nis' => '20241002',
            'email' => 'siti@pinjamin.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        $siswa3 = User::create([
            'name' => 'Budi Santoso',
            'nis' => '20241003',
            'email' => 'budi@pinjamin.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        $siswa4 = User::create([
            'name' => 'Dewi Lestari',
            'nis' => '20241004',
            'email' => 'dewi@pinjamin.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        $siswa5 = User::create([
            'name' => 'Rizky Ramadhan',
            'nis' => '20241005',
            'email' => 'rizky@pinjamin.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        // 3. 5 Kategori Barang
        $catElektronik = Category::create([
            'category_name' => 'Elektronik',
            'description' => 'Peralatan elektronik pendukung pembelajaran digital dan praktikum laboratorium komputer.',
        ]);

        $catOlahraga = Category::create([
            'category_name' => 'Peralatan Olahraga',
            'description' => 'Peralatan olahraga untuk aktivitas pendidikan jasmani, ekstrakurikuler, dan perlombaan.',
        ]);

        $catKelas = Category::create([
            'category_name' => 'Peralatan Kelas',
            'description' => 'Fasilitas dan perlengkapan penunjang aktivitas belajar mengajar di ruang kelas.',
        ]);

        $catMultimedia = Category::create([
            'category_name' => 'Peralatan Multimedia',
            'description' => 'Perangkat audio visual, dokumentasi fotografi, videografi, dan siaran kegiatan sekolah.',
        ]);

        $catLainnya = Category::create([
            'category_name' => 'Perlengkapan Lainnya',
            'description' => 'Perlengkapan umum sarana dan prasarana pendukung upacara, keorganisasian, dan kegiatan lapangan.',
        ]);

        // 4. Minimal 15 Barang
        $item1 = Item::create([
            'category_id' => $catElektronik->id,
            'item_name' => 'Laptop ASUS VivoBook Core i5',
            'item_code' => 'ELK-001',
            'stock' => 7, // 1 sedang dipinjam Siti
            'condition' => 'Baik',
            'location' => 'Lab Komputer 1 (Lemari A)',
            'description' => 'Laptop Intel Core i5 RAM 8GB SSD 512GB untuk kebutuhan presentasi, simulasi, dan ujian.',
            'image' => null,
        ]);

        $item2 = Item::create([
            'category_id' => $catElektronik->id,
            'item_name' => 'Proyektor Epson EB-X500',
            'item_code' => 'ELK-002',
            'stock' => 4, // 1 sedang dipinjam Siti
            'condition' => 'Baik',
            'location' => 'Ruang Multimedia (Rak 2)',
            'description' => 'Proyektor 3600 ANSI lumens resolusi XGA jernih lengkap dengan tas dan kabel HDMI.',
            'image' => null,
        ]);

        $item3 = Item::create([
            'category_id' => $catElektronik->id,
            'item_name' => 'Kabel HDMI Gold Plated 10M',
            'item_code' => 'ELK-003',
            'stock' => 12,
            'condition' => 'Baik',
            'location' => 'Gudang Elektronik (Boks 3)',
            'description' => 'Kabel konverter HDMI berkecepatan tinggi dengan panjang 10 meter.',
            'image' => null,
        ]);

        $item4 = Item::create([
            'category_id' => $catElektronik->id,
            'item_name' => 'Mouse Wireless Logitech M170',
            'item_code' => 'ELK-004',
            'stock' => 15,
            'condition' => 'Baik',
            'location' => 'Lab Komputer 2 (Laci 1)',
            'description' => 'Mouse optik nirkabel 2.4GHz hemat daya include USB receiver nano.',
            'image' => null,
        ]);

        $item5 = Item::create([
            'category_id' => $catElektronik->id,
            'item_name' => 'Laser Presenter Logitech R400',
            'item_code' => 'ELK-005',
            'stock' => 6,
            'condition' => 'Baik',
            'location' => 'Ruang Guru (Etalase 1)',
            'description' => 'Wireless presenter dengan pointer laser merah dan tombol kontrol slide navigasi.',
            'image' => null,
        ]);

        $item6 = Item::create([
            'category_id' => $catOlahraga->id,
            'item_name' => 'Bola Basket Molten GG7X',
            'item_code' => 'OLR-001',
            'stock' => 10,
            'condition' => 'Baik',
            'location' => 'Gudang Olahraga (Keranjang A)',
            'description' => 'Bola basket standar FIBA bahan kulit komposit lembut ukuran 7.',
            'image' => null,
        ]);

        $item7 = Item::create([
            'category_id' => $catOlahraga->id,
            'item_name' => 'Bola Sepak Mikasa FIFA Quality',
            'item_code' => 'OLR-002',
            'stock' => 8,
            'condition' => 'Baik',
            'location' => 'Gudang Olahraga (Keranjang B)',
            'description' => 'Bola sepak ukuran 5 bahan poliuretan awet untuk latihan di lapangan hijau.',
            'image' => null,
        ]);

        $item8 = Item::create([
            'category_id' => $catOlahraga->id,
            'item_name' => 'Net Bola Voli Mikasa VNL',
            'item_code' => 'OLR-003',
            'stock' => 4,
            'condition' => 'Baik',
            'location' => 'Gudang Olahraga (Lemari Besi)',
            'description' => 'Net voli dengan kawat seling baja dan pita samping kanvas tebal.',
            'image' => null,
        ]);

        $item9 = Item::create([
            'category_id' => $catOlahraga->id,
            'item_name' => 'Matras Senam Lantai Rebonded',
            'item_code' => 'OLR-004',
            'stock' => 6,
            'condition' => 'Baik',
            'location' => 'Gudang Olahraga (Area Matras)',
            'description' => 'Matras busa ketebalan 15 cm lapis terpal anti air dengan resleting.',
            'image' => null,
        ]);

        $item10 = Item::create([
            'category_id' => $catKelas->id,
            'item_name' => 'Whiteboard Portabel Beroda 120x80',
            'item_code' => 'KLS-001',
            'stock' => 4,
            'condition' => 'Baik',
            'location' => 'Ruang Sarpras (Sudut Kiri)',
            'description' => 'Papan tulis putih magnetik 2 sisi dengan roda berrem fleksibel.',
            'image' => null,
        ]);

        $item11 = Item::create([
            'category_id' => $catKelas->id,
            'item_name' => 'Kabel Roll Stop Kontak 15M Uticon',
            'item_code' => 'KLS-002',
            'stock' => 10,
            'condition' => 'Baik',
            'location' => 'Gudang Sarpras (Rak 1)',
            'description' => 'Terminal kabel roll 4 lubang dengan saklar on/off dan proteksi arus lebih.',
            'image' => null,
        ]);

        $item12 = Item::create([
            'category_id' => $catMultimedia->id,
            'item_name' => 'Kamera DSLR Canon EOS 200D II',
            'item_code' => 'MMD-001',
            'stock' => 3,
            'condition' => 'Baik',
            'location' => 'Studio Multimedia (Dry Cabinet)',
            'description' => 'Kamera 24.1 MP dengan lensa 18-55mm, baterai cadangan, strap, dan tas.',
            'image' => null,
        ]);

        $item13 = Item::create([
            'category_id' => $catMultimedia->id,
            'item_name' => 'Tripod Kamera Somita ST-3520',
            'item_code' => 'MMD-002',
            'stock' => 6,
            'condition' => 'Baik',
            'location' => 'Studio Multimedia (Rak Tripod)',
            'description' => 'Tripod aluminium tinggi maksimal 145 cm dilengkapi waterpass dan bag.',
            'image' => null,
        ]);

        $item14 = Item::create([
            'category_id' => $catMultimedia->id,
            'item_name' => 'Mikrofon Wireless Boya BY-V20 Dual',
            'item_code' => 'MMD-003',
            'stock' => 5,
            'condition' => 'Baik',
            'location' => 'Studio Multimedia (Laci Audio)',
            'description' => 'Klip mik nirkabel dual receiver type-C / jack untuk podcast dan liputan.',
            'image' => null,
        ]);

        $item15 = Item::create([
            'category_id' => $catMultimedia->id,
            'item_name' => 'Speaker Portable Trolley 12 Inch Fleco',
            'item_code' => 'MMD-004',
            'stock' => 4,
            'condition' => 'Baik',
            'location' => 'Ruang Kesenian',
            'description' => 'Speaker aktif portabel dengan roda, Bluetooth, USB, dan 2 wireless microphone.',
            'image' => null,
        ]);

        $item16 = Item::create([
            'category_id' => $catLainnya->id,
            'item_name' => 'Megafon Pengeras Suara TOA ZR-2015S',
            'item_code' => 'LLN-001',
            'stock' => 4,
            'condition' => 'Baik',
            'location' => 'Ruang OSIS (Lemari 2)',
            'description' => 'Megafon TOA dengan mikrofon kabel terpisah dan sirene darurat.',
            'image' => null,
        ]);

        $item17 = Item::create([
            'category_id' => $catLainnya->id,
            'item_name' => 'Tenda Dome Camping Kapasitas 4 Orang',
            'item_code' => 'LLN-002',
            'stock' => 5,
            'condition' => 'Baik',
            'location' => 'Gudang Pramuka (Rak Tenda)',
            'description' => 'Tenda doom double layer waterproof lengkap pasak dan frame fiber.',
            'image' => null,
        ]);

        // 5. Data Dummy Transaksi Peminjaman (Beragam Status agar Dashboard Berisi)
        // a. Peminjaman Pending oleh Siswa 1 (Ahmad Pratama)
        $loanPending = Loan::create([
            'user_id' => $siswa1->id,
            'approved_by' => null,
            'loan_date' => Carbon::now()->format('Y-m-d'),
            'due_date' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'status' => 'pending',
            'purpose' => 'Peminjaman mikrofon nirkabel untuk kegiatan podcast ekstrakurikuler jurnalistik.',
        ]);
        LoanDetail::create([
            'loan_id' => $loanPending->id,
            'item_id' => $item14->id, // Boya mic
            'quantity' => 1,
        ]);

        // b. Peminjaman Approved (Aktif) oleh Siswa 2 (Siti Nurhaliza)
        $loanApproved = Loan::create([
            'user_id' => $siswa2->id,
            'approved_by' => $admin->id,
            'loan_date' => Carbon::now()->subDay()->format('Y-m-d'),
            'due_date' => Carbon::now()->addDays(3)->format('Y-m-d'),
            'status' => 'approved',
            'purpose' => 'Presentasi karya ilmiah remaja di aula perpustakaan sekolah.',
        ]);
        LoanDetail::create([
            'loan_id' => $loanApproved->id,
            'item_id' => $item1->id, // Laptop
            'quantity' => 1,
        ]);
        LoanDetail::create([
            'loan_id' => $loanApproved->id,
            'item_id' => $item2->id, // Proyektor
            'quantity' => 1,
        ]);

        // c. Peminjaman Returned oleh Siswa 3 (Budi Santoso)
        $loanReturned = Loan::create([
            'user_id' => $siswa3->id,
            'approved_by' => $admin->id,
            'loan_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'due_date' => Carbon::now()->subDays(2)->format('Y-m-d'),
            'status' => 'returned',
            'purpose' => 'Latihan tanding basket antarkelas di lapangan utama.',
        ]);
        LoanDetail::create([
            'loan_id' => $loanReturned->id,
            'item_id' => $item6->id, // Bola basket
            'quantity' => 2,
        ]);
        LoanReturn::create([
            'loan_id' => $loanReturned->id,
            'received_by' => $admin->id,
            'return_date' => Carbon::now()->subDays(2)->format('Y-m-d'),
            'condition' => 'Baik',
            'notes' => 'Bola basket telah dikembalikan dalam kondisi bersih dan tekanan udara normal.',
        ]);

        // d. Peminjaman Rejected oleh Siswa 4 (Dewi Lestari)
        $loanRejected = Loan::create([
            'user_id' => $siswa4->id,
            'approved_by' => $admin->id,
            'loan_date' => Carbon::now()->subDays(3)->format('Y-m-d'),
            'due_date' => Carbon::now()->subDay()->format('Y-m-d'),
            'status' => 'rejected',
            'purpose' => 'Kegiatan pribadi di luar jadwal sekolah.',
        ]);
        LoanDetail::create([
            'loan_id' => $loanRejected->id,
            'item_id' => $item12->id, // Kamera DSLR
            'quantity' => 1,
        ]);
    }
}
