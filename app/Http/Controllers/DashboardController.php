<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\Ormawa;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller {
    public function index(){
        // cache stat selama 30 detik supaya memanfaatkan cache
        $totals = Cache::remember('dashboard.stats', 30, function(){
            return [
                'total_kegiatan' => Kegiatan::count(),
                'menunggu' => Kegiatan::where('status','menunggu')->count(),
                'disetujui' => Kegiatan::where('status','disetujui')->count(),
                'ormawa_aktif' => Ormawa::count()
            ];
        });

        // ambil kegiatan terbaru 5
        $keg_terbaru = Kegiatan::latest()->limit(5)->get();

        return view('dashboard.index', compact('totals','keg_terbaru'));
    }
}
