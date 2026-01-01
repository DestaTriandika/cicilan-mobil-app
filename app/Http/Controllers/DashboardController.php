<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pembeli;
use App\Models\Kredit;
use App\Models\PaketKredit;
use App\Models\BeliCash;
use App\Models\BayarCicilan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        if ($user->hak === 'admin') {
            return $this->admin($request);
        }
        return $this->petugas($request);
    }

    public function admin(Request $request)
    {
        $totalMobil = Mobil::count();
        $tersedia = Mobil::where('status', 'tersedia')->count();
        $terjual = Mobil::where('status', 'terjual')->count();

        $totalPembeli = Pembeli::count();
        $totalKredit = Kredit::count();
        $totalCash = BeliCash::count();

        $startOfMonth = Carbon::now()->startOfMonth();
        $pendapatanCicilan = BayarCicilan::whereDate('Tgl_cicilan', '>=', $startOfMonth)->sum('Jumlah_cicilan');
        $pendapatanCash = BeliCash::whereDate('Cash_tgl', '>=', $startOfMonth)->sum('Cash_bayar');
        $pendapatanBulanIni = $pendapatanCicilan + $pendapatanCash;

        $today = Carbon::today();
        $jatuhTempoCount = 0;
        $telatCount = 0;

        $kreditAktif = Kredit::with('paket')->get();
        foreach ($kreditAktif as $k) {
            $totalTenor = $k->paket->Paket_jumlah_cicilan;
            $paid = $k->bayarCicilans()->count();

            if ($paid < $totalTenor) {
                $nextDue = Carbon::parse($k->Tgl_kredit)->addDays(30 * $paid)->startOfDay();
                if ($nextDue->equalTo($today))
                    $jatuhTempoCount++;
                if ($today->greaterThan($nextDue))
                    $telatCount++;
            }
        }

        $latestPayments = BayarCicilan::with('kredit.pembeli')->orderBy('Tgl_cicilan', 'desc')->limit(5)->get();

        $latestKredit = Kredit::with('pembeli', 'paket.mobil')->orderBy('Tgl_kredit', 'desc')->limit(5)->get();

        return view('dashboard.admin', compact(
            'totalMobil',
            'tersedia',
            'terjual',
            'totalPembeli',
            'totalKredit',
            'totalCash',
            'pendapatanBulanIni',
            'jatuhTempoCount',
            'telatCount',
            'latestPayments',
            'latestKredit'
        ));
    }

    public function petugas(Request $request)
    {
        $today = Carbon::today();
        $pengajuanHariIni = Kredit::whereDate('Tgl_kredit', $today)->count();
        $pembayaranHariIni = BayarCicilan::whereDate('Tgl_cicilan', $today)->sum('Jumlah_cicilan');
        $cicilanJatuhTempoHariIni = 0;
        $telatList = [];

        $kreditAktif = Kredit::with('paket', 'pembeli')->get();
        foreach ($kreditAktif as $k) {
            $paid = $k->bayarCicilans()->count();
            $totalTenor = $k->paket->Paket_jumlah_cicilan;
            if ($paid < $totalTenor) {
                $nextDue = Carbon::parse($k->Tgl_kredit)->addDays(30 * $paid)->startOfDay();
                if ($nextDue->equalTo($today))
                    $cicilanJatuhTempoHariIni++;
                if ($today->greaterThan($nextDue)) {
                    $telatList[] = [
                        'kredit' => $k,
                        'due' => $nextDue->toDateString(),
                        'days' => $nextDue->diffInDays($today)
                    ];
                }
            }
        }

        $recentPayments = BayarCicilan::with('kredit.pembeli')->orderBy('Tgl_cicilan', 'desc')->limit(5)->get();

        return view('dashboard.petugas', compact(
            'pengajuanHariIni',
            'pembayaranHariIni',
            'cicilanJatuhTempoHariIni',
            'telatList',
            'recentPayments'
        ));
    }
}
