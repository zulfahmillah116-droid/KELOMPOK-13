<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\NotifikasiStok;
use App\Models\Supplier;
use Illuminate\Http\Request;

class StaffDashboardController extends Controller
{
    public function index(Request $request)
    {
        $summary = [
            'supplier_count' => Supplier::count(),
            'barang_count' => Barang::count(),
            'kategori_count' => Kategori::count(),
            'low_stock_count' => Barang::whereColumn('stok', '<=', 'reorder_point')->count(),
            'notification_count' => NotifikasiStok::count(),
        ];

        $notifications = NotifikasiStok::latest('tanggal')->limit(5)->get();

        return view('dashboard', compact('summary', 'notifications'));
    }
}
