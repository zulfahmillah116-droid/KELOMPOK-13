<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Matikan proteksi foreign key agar bebas dari error relasi saat truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 2. Bersihkan data lama agar bersih total
        DB::table('users')->truncate();
        DB::table('supplier')->truncate();
        DB::table('kategori')->truncate();
        DB::table('barang')->truncate();
        DB::table('barang_kategori')->truncate();
        DB::table('barang_masuk')->truncate();
        DB::table('barang_keluar')->truncate();
        DB::table('perhitungan_stok')->truncate();
        DB::table('notifikasi_stok')->truncate();
        DB::table('pelanggan')->truncate();
        DB::table('kasir')->truncate();
        DB::table('kasir_detail')->truncate();

        // 3. WAJIB: Buat User dummy ID 1 dan 2 agar log barang masuk/keluar tidak error constraint
        DB::table('users')->insert([
            ['id' => 1, 'name' => 'Admin Logistik', 'email' => 'admin@mail.com', 'password' => Hash::make('password'), 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Staff Gudang', 'email' => 'staff@mail.com', 'password' => Hash::make('password'), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 4. ISI SUPPLIER
        DB::table('supplier')->insert([
            ['nama_supplier' => 'Distributor Beras Jaya', 'alamat' => 'Jakarta', 'telepon' => '081111111001', 'email' => 'beras@mail.com'],
            ['nama_supplier' => 'Distributor Beras Jaya', 'alamat' => 'Jakarta', 'telepon' => '081111111001', 'email' => 'beras2@mail.com'],
            ['nama_supplier' => 'PT Wilmar', 'alamat' => 'Jakarta', 'telepon' => '081111111003', 'email' => 'wilmar@mail.com'],
            ['nama_supplier' => 'PT Sinar Mas', 'alamat' => 'Jakarta', 'telepon' => '081111111004', 'email' => 'sinarmas@mail.com'],
            ['nama_supplier' => 'PT Sinar Mas', 'alamat' => 'Jakarta', 'telepon' => '081111111004', 'email' => 'sinarmas2@mail.com'],
            ['nama_supplier' => 'PT Sinar Mas', 'alamat' => 'Jakarta', 'telepon' => '081111111004', 'email' => 'sinarmas3@mail.com'],
            ['nama_supplier' => 'PT Indofood', 'alamat' => 'Jakarta', 'telepon' => '081111111007', 'email' => 'indofood@mail.com'],
            ['nama_supplier' => 'PT Indofood', 'alamat' => 'Jakarta', 'telepon' => '081111111007', 'email' => 'indofood2@mail.com'],
            ['nama_supplier' => 'PT Aqua', 'alamat' => 'Bekasi', 'telepon' => '081111111009', 'email' => 'aqua@mail.com'],
            ['nama_supplier' => 'PT Ultrajaya', 'alamat' => 'Bandung', 'telepon' => '081111111010', 'email' => 'ultrajaya@mail.com'],
            ['nama_supplier' => 'PT Unilever', 'alamat' => 'Tangerang', 'telepon' => '081111111011', 'email' => 'unilever@mail.com'],
            ['nama_supplier' => 'PT Unilever', 'alamat' => 'Tangerang', 'telepon' => '081111111011', 'email' => 'unilever2@mail.com'],
            ['nama_supplier' => 'PT Wings', 'alamat' => 'Surabaya', 'telepon' => '081111111013', 'email' => 'wings@mail.com'],
            ['nama_supplier' => 'PT Wings', 'alamat' => 'Surabaya', 'telepon' => '081111111013', 'email' => 'wings2@mail.com'],
            ['nama_supplier' => 'PT Aqua', 'alamat' => 'Bekasi', 'telepon' => '081111111015', 'email' => 'aqua2@mail.com'],
            ['nama_supplier' => 'PT Khong Guan', 'alamat' => 'Jakarta', 'telepon' => '081111111016', 'email' => 'khongguan@mail.com'],
            ['nama_supplier' => 'PT Mars', 'alamat' => 'Jakarta', 'telepon' => '081111111017', 'email' => 'mars@mail.com'],
            ['nama_supplier' => 'PT Maya', 'alamat' => 'Surabaya', 'telepon' => '081111111018', 'email' => 'maya@mail.com'],
            ['nama_supplier' => 'PT Bango', 'alamat' => 'Jakarta', 'telepon' => '081111111019', 'email' => 'bango@mail.com'],
            ['nama_supplier' => 'PT Indofood', 'alamat' => 'Jakarta', 'telepon' => '081111111007', 'email' => 'indofood3@mail.com'],
        ]);

        // 5. ISI KATEGORI
        DB::table('kategori')->insert([
            ['kategori_id' => 1, 'nama_kategori' => 'Beras', 'deskripsi' => 'Kategori beras dan sereal'],
            ['kategori_id' => 2, 'nama_kategori' => 'Minyak Goreng', 'deskripsi' => 'Kategori minyak goreng'],
            ['kategori_id' => 3, 'nama_kategori' => 'Gula', 'deskripsi' => 'Kategori gula dan pemanis'],
            ['kategori_id' => 4, 'nama_kategori' => 'Tepung', 'deskripsi' => 'Kategori tepung dan gandum'],
            ['kategori_id' => 5, 'nama_kategori' => 'Mie Instan', 'deskripsi' => 'Kategori mie instan dan pasta'],
            ['kategori_id' => 6, 'nama_kategori' => 'Air Mineral', 'deskripsi' => 'Kategori air mineral'],
            ['kategori_id' => 7, 'nama_kategori' => 'Susu', 'deskripsi' => 'Kategori susu dan olahan'],
            ['kategori_id' => 8, 'nama_kategori' => 'Kopi', 'deskripsi' => 'Kategori kopi'],
            ['kategori_id' => 9, 'nama_kategori' => 'Teh', 'deskripsi' => 'Kategori teh'],
            ['kategori_id' => 10, 'nama_kategori' => 'Sarden', 'deskripsi' => 'Kategori sarden dan makanan kaleng'],
            ['kategori_id' => 11, 'nama_kategori' => 'Kecap', 'deskripsi' => 'Kategori kecap'],
            ['kategori_id' => 12, 'nama_kategori' => 'Saos Sambal', 'deskripsi' => 'Kategori saos sambal'],
            ['kategori_id' => 13, 'nama_kategori' => 'Biskuit', 'deskripsi' => 'Kategori biskuit'],
            ['kategori_id' => 14, 'nama_kategori' => 'Coklat', 'deskripsi' => 'Kategori coklat'],
            ['kategori_id' => 15, 'nama_kategori' => 'Sabun Mandi', 'deskripsi' => 'Kategori sabun mandi'],
            ['kategori_id' => 16, 'nama_kategori' => 'Shampo', 'deskripsi' => 'Kategori shampo'],
            ['kategori_id' => 17, 'nama_kategori' => 'Pasta Gigi', 'deskripsi' => 'Kategori pasta gigi'],
            ['kategori_id' => 18, 'nama_kategori' => 'Sikat Gigi', 'deskripsi' => 'Kategori sikat gigi'],
            ['kategori_id' => 19, 'nama_kategori' => 'Detergen', 'deskripsi' => 'Kategori detergen'],
            ['kategori_id' => 20, 'nama_kategori' => 'Pewangi', 'deskripsi' => 'Kategori pewangi'],
        ]);

        // 6. ISI BARANG
        DB::table('barang')->insert([
            ['barang_id' => 1, 'supplier_id' => 1, 'kode_barang' => 'BRG001', 'nama_barang' => 'Beras Ramos 5 Kg', 'foto_barang' => NULL, 'stok' => 50, 'harga_beli' => 65000, 'harga_jual' => 75000, 'lead_time' => 2, 'safety_stock' => 20, 'reorder_point' => 30, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 2, 'supplier_id' => 2, 'kode_barang' => 'BRG002', 'nama_barang' => 'Beras Pandan Wangi 5 Kg', 'foto_barang' => NULL, 'stok' => 40, 'harga_beli' => 70000, 'harga_jual' => 85000, 'lead_time' => 2, 'safety_stock' => 20, 'reorder_point' => 24, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 3, 'supplier_id' => 3, 'kode_barang' => 'BRG003', 'nama_barang' => 'Minyak Goreng Bimoli 2L', 'foto_barang' => NULL, 'stok' => 25, 'harga_beli' => 35000, 'harga_jual' => 42000, 'lead_time' => 3, 'safety_stock' => 15, 'reorder_point' => 18, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 4, 'supplier_id' => 4, 'kode_barang' => 'BRG004', 'nama_barang' => 'Minyak Goreng Tropical 2L', 'foto_barang' => NULL, 'stok' => 5, 'harga_beli' => 34000, 'harga_jual' => 41000, 'lead_time' => 2, 'safety_stock' => 15, 'reorder_point' => 15, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 5, 'supplier_id' => 5, 'kode_barang' => 'BRG005', 'nama_barang' => 'Gula Pasir Gulaku 1 Kg', 'foto_barang' => NULL, 'stok' => 60, 'harga_beli' => 15000, 'harga_jual' => 18000, 'lead_time' => 2, 'safety_stock' => 30, 'reorder_point' => 36, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 6, 'supplier_id' => 6, 'kode_barang' => 'BRG006', 'nama_barang' => 'Tepung Segitiga Biru 1 Kg', 'foto_barang' => NULL, 'stok' => 60, 'harga_beli' => 12000, 'harga_jual' => 15000, 'lead_time' => 3, 'safety_stock' => 20, 'reorder_point' => 26, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 7, 'supplier_id' => 7, 'kode_barang' => 'BRG007', 'nama_barang' => 'Indomie Goreng', 'foto_barang' => NULL, 'stok' => 275, 'harga_beli' => 2800, 'harga_jual' => 3500, 'lead_time' => 2, 'safety_stock' => 50, 'reorder_point' => 50, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 8, 'supplier_id' => 8, 'kode_barang' => 'BRG008', 'nama_barang' => 'Indomie Soto', 'foto_barang' => NULL, 'stok' => 230, 'harga_beli' => 2800, 'harga_jual' => 3500, 'lead_time' => 2, 'safety_stock' => 50, 'reorder_point' => 40, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 9, 'supplier_id' => 9, 'kode_barang' => 'BRG009', 'nama_barang' => 'Aqua 600 ml', 'foto_barang' => NULL, 'stok' => 360, 'harga_beli' => 2000, 'harga_jual' => 3500, 'lead_time' => 1, 'safety_stock' => 100, 'reorder_point' => 70, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 10, 'supplier_id' => 10, 'kode_barang' => 'BRG010', 'nama_barang' => 'Ultra Milk Coklat', 'foto_barang' => NULL, 'stok' => 115, 'harga_beli' => 5000, 'harga_jual' => 7000, 'lead_time' => 3, 'safety_stock' => 30, 'reorder_point' => 22, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 11, 'supplier_id' => 11, 'kode_barang' => 'BRG011', 'nama_barang' => 'Pepsodent 190 gr', 'foto_barang' => NULL, 'stok' => 22, 'harga_beli' => 12000, 'harga_jual' => 15000, 'lead_time' => 2, 'safety_stock' => 36, 'reorder_point' => 54, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 12, 'supplier_id' => 12, 'kode_barang' => 'BRG012', 'nama_barang' => 'Sikat Gigi Formula', 'foto_barang' => NULL, 'stok' => 38, 'harga_beli' => 5000, 'harga_jual' => 8000, 'lead_time' => 2, 'safety_stock' => 24, 'reorder_point' => 36, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 13, 'supplier_id' => 13, 'kode_barang' => 'BRG013', 'nama_barang' => 'Rinso Anti Noda 800 gr', 'foto_barang' => NULL, 'stok' => 20, 'harga_beli' => 18000, 'harga_jual' => 22000, 'lead_time' => 2, 'safety_stock' => 20, 'reorder_point' => 30, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 14, 'supplier_id' => 14, 'kode_barang' => 'BRG014', 'nama_barang' => 'Molto Pewangi 800 ml', 'foto_barang' => NULL, 'stok' => 22, 'harga_beli' => 15000, 'harga_jual' => 19000, 'lead_time' => 2, 'safety_stock' => 16, 'reorder_point' => 24, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 15, 'supplier_id' => 15, 'kode_barang' => 'BRG015', 'nama_barang' => 'Club 600 ml', 'foto_barang' => NULL, 'stok' => 100, 'harga_beli' => 1800, 'harga_jual' => 3000, 'lead_time' => 1, 'safety_stock' => 30, 'reorder_point' => 60, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 16, 'supplier_id' => 16, 'kode_barang' => 'BRG016', 'nama_barang' => 'Khong Guan Assorted', 'foto_barang' => NULL, 'stok' => 110, 'harga_beli' => 45000, 'harga_jual' => 55000, 'lead_time' => 2, 'safety_stock' => 40, 'reorder_point' => 60, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 17, 'supplier_id' => 17, 'kode_barang' => 'BRG017', 'nama_barang' => 'Silverqueen 65 gr', 'foto_barang' => NULL, 'stok' => 100, 'harga_beli' => 15000, 'harga_jual' => 20000, 'lead_time' => 2, 'safety_stock' => 30, 'reorder_point' => 45, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 18, 'supplier_id' => 18, 'kode_barang' => 'BRG018', 'nama_barang' => 'Sarden ABC 155 gr', 'foto_barang' => NULL, 'stok' => 80, 'harga_beli' => 12000, 'harga_jual' => 16000, 'lead_time' => 3, 'safety_stock' => 36, 'reorder_point' => 48, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 19, 'supplier_id' => 19, 'kode_barang' => 'BRG019', 'nama_barang' => 'Kecap Bango 140 ml', 'foto_barang' => NULL, 'stok' => 70, 'harga_beli' => 10000, 'harga_jual' => 13000, 'lead_time' => 2, 'safety_stock' => 20, 'reorder_point' => 30, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 20, 'supplier_id' => 20, 'kode_barang' => 'BRG020', 'nama_barang' => 'Saos Sambal ABC 335 ml', 'foto_barang' => NULL, 'stok' => 65, 'harga_beli' => 9000, 'harga_jual' => 12000, 'lead_time' => 2, 'safety_stock' => 16, 'reorder_point' => 24, 'status_barang' => 'AMAN', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 7. ISI BARANG KATEGORI
        DB::table('barang_kategori')->insert([
            ['barang_id' => 1, 'kategori_id' => 1], ['barang_id' => 2, 'kategori_id' => 1], ['barang_id' => 3, 'kategori_id' => 2], ['barang_id' => 4, 'kategori_id' => 2], ['barang_id' => 5, 'kategori_id' => 3],
            ['barang_id' => 6, 'kategori_id' => 4], ['barang_id' => 7, 'kategori_id' => 5], ['barang_id' => 8, 'kategori_id' => 5], ['barang_id' => 9, 'kategori_id' => 6], ['barang_id' => 10, 'kategori_id' => 7],
            ['barang_id' => 11, 'kategori_id' => 17], ['barang_id' => 12, 'kategori_id' => 18], ['barang_id' => 13, 'kategori_id' => 19], ['barang_id' => 14, 'kategori_id' => 20], ['barang_id' => 15, 'kategori_id' => 6],
            ['barang_id' => 16, 'kategori_id' => 13], ['barang_id' => 17, 'kategori_id' => 14], ['barang_id' => 18, 'kategori_id' => 10], ['barang_id' => 19, 'kategori_id' => 11], ['barang_id' => 20, 'kategori_id' => 12],
        ]);

        // 8. ISI BARANG MASUK (Nama tabel asli tanpa 's')
        DB::table('barang_masuk')->insert([
            ['barang_id' => 1, 'user_id' => 1, 'tanggal' => '2026-02-05', 'jumlah' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 2, 'user_id' => 1, 'tanggal' => '2026-02-10', 'jumlah' => 40, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 3, 'user_id' => 1, 'tanggal' => '2026-03-03', 'jumlah' => 35, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 4, 'user_id' => 1, 'tanggal' => '2026-03-08', 'jumlah' => 45, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 5, 'user_id' => 1, 'tanggal' => '2026-03-15', 'jumlah' => 60, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 6, 'user_id' => 1, 'tanggal' => '2026-03-20', 'jumlah' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 7, 'user_id' => 1, 'tanggal' => '2026-04-02', 'jumlah' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 8, 'user_id' => 1, 'tanggal' => '2026-04-08', 'jumlah' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 9, 'user_id' => 1, 'tanggal' => '2026-04-15', 'jumlah' => 40, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 10, 'user_id' => 1, 'tanggal' => '2026-04-20', 'jumlah' => 35, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 11, 'user_id' => 2, 'tanggal' => '2026-05-03', 'jumlah' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 12, 'user_id' => 2, 'tanggal' => '2026-05-08', 'jumlah' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 13, 'user_id' => 2, 'tanggal' => '2026-05-12', 'jumlah' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 14, 'user_id' => 2, 'tanggal' => '2026-05-17', 'jumlah' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 15, 'user_id' => 2, 'tanggal' => '2026-05-22', 'jumlah' => 70, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 16, 'user_id' => 2, 'tanggal' => '2026-05-26', 'jumlah' => 40, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 17, 'user_id' => 2, 'tanggal' => '2026-06-02', 'jumlah' => 35, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 18, 'user_id' => 2, 'tanggal' => '2026-06-06', 'jumlah' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 19, 'user_id' => 2, 'tanggal' => '2026-06-10', 'jumlah' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 20, 'user_id' => 2, 'tanggal' => '2026-06-13', 'jumlah' => 20, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 9. ISI BARANG KELUAR (Nama tabel asli tanpa 's')
        DB::table('barang_keluar')->insert([
            ['barang_id' => 1, 'user_id' => 2, 'tanggal' => '2026-02-08', 'jumlah' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 2, 'user_id' => 2, 'tanggal' => '2026-02-12', 'jumlah' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 3, 'user_id' => 2, 'tanggal' => '2026-03-05', 'jumlah' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 4, 'user_id' => 2, 'tanggal' => '2026-03-10', 'jumlah' => 12, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 5, 'user_id' => 2, 'tanggal' => '2026-03-18', 'jumlah' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 6, 'user_id' => 2, 'tanggal' => '2026-03-22', 'jumlah' => 18, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 7, 'user_id' => 2, 'tanggal' => '2026-04-05', 'jumlah' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 8, 'user_id' => 2, 'tanggal' => '2026-04-10', 'jumlah' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 9, 'user_id' => 2, 'tanggal' => '2026-04-18', 'jumlah' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 10, 'user_id' => 2, 'tanggal' => '2026-04-22', 'jumlah' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 11, 'user_id' => 1, 'tanggal' => '2026-05-05', 'jumlah' => 18, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 12, 'user_id' => 1, 'tanggal' => '2026-05-10', 'jumlah' => 12, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 13, 'user_id' => 1, 'tanggal' => '2026-05-14', 'jumlah' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 14, 'user_id' => 1, 'tanggal' => '2026-05-19', 'jumlah' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 15, 'user_id' => 1, 'tanggal' => '2026-05-24', 'jumlah' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 16, 'user_id' => 1, 'tanggal' => '2026-05-28', 'jumlah' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 17, 'user_id' => 1, 'tanggal' => '2026-06-03', 'jumlah' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 18, 'user_id' => 1, 'tanggal' => '2026-06-07', 'jumlah' => 12, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 19, 'user_id' => 1, 'tanggal' => '2026-06-11', 'jumlah' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['barang_id' => 20, 'user_id' => 1, 'tanggal' => '2026-06-14', 'jumlah' => 8, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 10. ISI PERHITUNGAN STOK
        DB::table('perhitungan_stok')->insert([
            ['barang_id' => 1, 'rata_penjualan' => 20, 'safety_stock' => 40, 'reorder_point' => 60, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 2, 'rata_penjualan' => 15, 'safety_stock' => 30, 'reorder_point' => 45, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 3, 'rata_penjualan' => 18, 'safety_stock' => 54, 'reorder_point' => 72, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 4, 'rata_penjualan' => 12, 'safety_stock' => 24, 'reorder_point' => 36, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 5, 'rata_penjualan' => 25, 'safety_stock' => 50, 'reorder_point' => 75, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 6, 'rata_penjualan' => 18, 'safety_stock' => 54, 'reorder_point' => 72, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 7, 'rata_penjualan' => 15, 'safety_stock' => 30, 'reorder_point' => 45, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 8, 'rata_penjualan' => 10, 'safety_stock' => 20, 'reorder_point' => 30, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 9, 'rata_penjualan' => 20, 'safety_stock' => 40, 'reorder_point' => 60, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 10, 'rata_penjualan' => 15, 'safety_stock' => 45, 'reorder_point' => 60, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 11, 'rata_penjualan' => 18, 'safety_stock' => 36, 'reorder_point' => 54, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 12, 'rata_penjualan' => 12, 'safety_stock' => 24, 'reorder_point' => 36, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 13, 'rata_penjualan' => 10, 'safety_stock' => 20, 'reorder_point' => 30, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 14, 'rata_penjualan' => 8, 'safety_stock' => 16, 'reorder_point' => 24, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 15, 'rata_penjualan' => 30, 'safety_stock' => 30, 'reorder_point' => 60, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 16, 'rata_penjualan' => 20, 'safety_stock' => 40, 'reorder_point' => 60, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 17, 'rata_penjualan' => 15, 'safety_stock' => 30, 'reorder_point' => 45, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 18, 'rata_penjualan' => 12, 'safety_stock' => 36, 'reorder_point' => 48, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 19, 'rata_penjualan' => 10, 'safety_stock' => 20, 'reorder_point' => 30, 'tanggal_hitung' => '2026-03-01'],
            ['barang_id' => 20, 'rata_penjualan' => 8, 'safety_stock' => 16, 'reorder_point' => 24, 'tanggal_hitung' => '2026-03-01'],
        ]);

        // 11. ISI NOTIFIKASI STOK
        DB::table('notifikasi_stok')->insert([
            ['barang_id' => 3, 'pesan' => 'Stok Minyak Goreng Bimoli 2L mendekati reorder point', 'status_baca' => 'BELUM'],
            ['barang_id' => 4, 'pesan' => 'Stok Minyak Goreng Tropical 2L mendekati reorder point', 'status_baca' => 'BELUM'],
            ['barang_id' => 1, 'pesan' => 'Stok Beras Ramos 5 Kg mendekati reorder point', 'status_baca' => 'SUDAH'],
            ['barang_id' => 5, 'pesan' => 'Stok Gula Pasir Gulaku mendekati reorder point', 'status_baca' => 'BELUM'],
            ['barang_id' => 7, 'pesan' => 'Stok Indomie Goreng mendekati reorder point', 'status_baca' => 'SUDAH'],
            ['barang_id' => 9, 'pesan' => 'Stok Aqua 600 ml mendekati reorder point', 'status_baca' => 'BELUM'],
            ['barang_id' => 10, 'pesan' => 'Stok Ultra Milk Coklat mendekati reorder point', 'status_baca' => 'SUDAH'],
            ['barang_id' => 11, 'pesan' => 'Stok Pepsodent 190 gr mendekati reorder point', 'status_baca' => 'BELUM'],
            ['barang_id' => 13, 'pesan' => 'Stok Rinso Anti Noda mendekati reorder point', 'status_baca' => 'BELUM'],
            ['barang_id' => 15, 'pesan' => 'Stok Club 600 ml mendekati reorder point', 'status_baca' => 'SUDAH'],
        ]);

        // 12. ISI PELANGGAN
        DB::table('pelanggan')->insert([
            ['nama_pelanggan' => 'Budi Santoso', 'telepon' => '081200000001', 'email' => 'budi@mail.com', 'poin' => 150],
            ['nama_pelanggan' => 'Siti Rahayu', 'telepon' => '081200000002', 'email' => 'siti@mail.com', 'poin' => 80],
            ['nama_pelanggan' => 'Agus Prasetyo', 'telepon' => '081200000003', 'email' => 'agus@mail.com', 'poin' => 200],
            ['nama_pelanggan' => 'Dewi Lestari', 'telepon' => '081200000004', 'email' => 'dewi@mail.com', 'poin' => 50],
            ['nama_pelanggan' => 'Eko Wahyudi', 'telepon' => '081200000005', 'email' => 'eko@mail.com', 'poin' => 30],
            ['nama_pelanggan' => 'Fitri Handayani', 'telepon' => '081200000006', 'email' => 'fitri@mail.com', 'poin' => 120],
            ['nama_pelanggan' => 'Gunawan Hidayat', 'telepon' => '081200000007', 'email' => 'gunawan@mail.com', 'poin' => 90],
            ['nama_pelanggan' => 'Heni Kurniawati', 'telepon' => '081200000008', 'email' => 'heni@mail.com', 'poin' => 60],
            ['nama_pelanggan' => 'Irwan Susanto', 'telepon' => '081200000009', 'email' => 'irwan@mail.com', 'poin' => 175],
            ['nama_pelanggan' => 'Joko Purnomo', 'telepon' => '081200000010', 'email' => 'joko@mail.com', 'poin' => 40],
        ]);

        // 13. ISI KASIR (Header Transaksi)
        DB::table('kasir')->insert([
            ['kasir_id' => 1, 'user_id' => 2, 'pelanggan_id' => 1, 'kode_transaksi' => 'TRX-2026-001', 'tanggal' => '2026-04-01 09:10:00', 'metode_bayar' => 'TUNAI', 'subtotal' => 146500, 'diskon' => 0, 'pajak' => 0, 'total_bayar' => 146500, 'uang_bayar' => 150000, 'kembalian' => 3500, 'status_transaksi' => 'SELESAI'],
            ['kasir_id' => 2, 'user_id' => 2, 'pelanggan_id' => 2, 'kode_transaksi' => 'TRX-2026-002', 'tanggal' => '2026-04-03 10:22:00', 'metode_bayar' => 'QRIS', 'subtotal' => 96000, 'diskon' => 0, 'pajak' => 0, 'total_bayar' => 96000, 'uang_bayar' => 96000, 'kembalian' => 0, 'status_transaksi' => 'SELESAI'],
        ]);

        // 14. ISI KASIR DETAIL
        DB::table('kasir_detail')->insert([
            ['kasir_id' => 1, 'barang_id' => 1, 'jumlah' => 1, 'harga_satuan' => 75000, 'diskon_item' => 0, 'subtotal' => 75000],
            ['kasir_id' => 1, 'barang_id' => 7, 'jumlah' => 2, 'harga_satuan' => 3500, 'diskon_item' => 0, 'subtotal' => 7000],
            ['kasir_id' => 2, 'barang_id' => 5, 'jumlah' => 2, 'harga_satuan' => 18000, 'diskon_item' => 0, 'subtotal' => 36000],
        ]);

        // 15. Hidupkan kembali proteksi foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}