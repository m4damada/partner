<?php

namespace App\Http\Controllers;

use App\Models\Merek;
use App\Models\Tipe;
use App\Models\Pendaftaran;
use App\Models\ProfileUsers;
use App\Models\ProgramStudi;
use App\Models\Warranty;
use App\Models\Sub_Roll as sub_roll;
use App\Models\HistSubRoll as hist_sub;
use App\Models\Timeline;
use App\Models\User;
use App\Models\WindowFilms;
use Carbon\Carbon;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;


class DealerController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (session('success')) {
                Alert::success(session('success'));
            }

            if (session('error')) {
                Alert::error(session('error'));
            }

            if (session('warning')) {
                Alert::warning(session('warning'));
            }
            return $next($request);
        });
    }

    public function index()
    {
        // === PERBAIKAN DI SINI: Query disesuaikan dengan kolom baru ===
        $data = Warranty::with('tipe_mobil.merek')
            ->leftJoin('sub_rolls as v', 'warranty.panoramic', '=', 'v.id')
            ->leftJoin('sub_rolls as w', 'warranty.ppf', '=', 'w.id')
            ->leftJoin('sub_rolls as x', 'warranty.side_front_window', '=', 'x.id') // Diubah dari side_window
            ->leftJoin('sub_rolls as xb', 'warranty.side_back_window', '=', 'xb.id') // Ditambahkan
            ->leftJoin('sub_rolls as y', 'warranty.front_window', '=', 'y.id')
            ->leftJoin('sub_rolls as z', 'warranty.back_window', '=', 'z.id')
            ->select(
                'warranty.*',
                'v.kode_sub_roll as pano',
                'w.kode_sub_roll as ppf_name',
                'x.kode_sub_roll as side_front', // Diubah
                'xb.kode_sub_roll as side_back',  // Ditambahkan
                'y.kode_sub_roll as front',
                'z.kode_sub_roll as back'
            )
            ->get();
        
        $kode = ProfileUsers::id();
        $mereks = Merek::all();
        $tipes = Tipe::all();
        $res_window = sub_roll::join('m_rolls', 'sub_rolls.id_m_roll', '=', 'm_rolls.id')
            ->join('produk', 'm_rolls.id_produk', '=', 'produk.id')
            ->select('produk.id', 'produk.id_produk', 'sub_rolls.id as id_sub_roll', 'sub_rolls.kode_sub_roll', 'sub_rolls.is_pakai', 'produk.nama_produk')
            ->where('produk.kategori_produk', 1)
            ->get();
        $res_ppf = sub_roll::join('m_rolls', 'sub_rolls.id_m_roll', '=', 'm_rolls.id')
            ->join('produk', 'm_rolls.id_produk', '=', 'produk.id')
            ->select('produk.id', 'produk.id_produk', 'sub_rolls.id as id_sub_roll', 'sub_rolls.kode_sub_roll', 'sub_rolls.is_pakai', 'produk.nama_produk')
            ->where('produk.kategori_produk', 3)
            ->get();
        $res_panoramic = sub_roll::join('m_rolls', 'sub_rolls.id_m_roll', '=', 'm_rolls.id')
            ->join('produk', 'm_rolls.id_produk', '=', 'produk.id')
            ->select('produk.id', 'produk.id_produk', 'sub_rolls.id as id_sub_roll', 'sub_rolls.kode_sub_roll', 'sub_rolls.is_pakai', 'produk.nama_produk')
            ->where('produk.kategori_produk', 5)
            ->get();

        return view('dealer.index', compact('data', 'kode', 'mereks', 'tipes', 'res_window', 'res_ppf', 'res_panoramic'));
    }

    public function getData(Request $request)
    {
        $length = $request->input('length');
        $start = $request->input('start');
        $searchValue = $request->input('search')['value'];
        $draw = $request->input('draw');

        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'draw' => intval($draw),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }

        $query = Warranty::leftJoin('mereks as a', 'warranty.merek', '=', 'a.id')
            ->leftJoin('tipes as b', 'warranty.tipe', '=', 'b.id')
            ->select(
                'a.name as merek',
                'b.name as tipe',
                'warranty.id',
                'warranty.code',
                'warranty.status',
                'warranty.nama',
                'warranty.nomor_rangka',
                'warranty.nomor_plat',
                'warranty.dealer'
            )
            ->where('warranty.dealer', $user->name);

        $totalRecords = $query->count();

        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('warranty.code', 'like', "%{$searchValue}%")
                    ->orWhere('warranty.nama', 'like', "%{$searchValue}%")
                    ->orWhere('warranty.nomor_rangka', 'like', "%{$searchValue}%")
                    ->orWhere('warranty.nomor_plat', 'like', "%{$searchValue}%")
                    ->orWhere('a.name', 'like', "%{$searchValue}%")
                    ->orWhere('b.name', 'like', "%{$searchValue}%");
            });
        }
        $recordsFiltered = $query->count();

        $data = $query->skip($start)->take($length)->get();

        \Log::info($data);

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function detail($id)
    {
        $data = Warranty::where('id', $id)->first();
        $mereks = Merek::all();
        $tipes = Tipe::all();
        $res_window = sub_roll::join('m_rolls', 'sub_rolls.id_m_roll', '=', 'm_rolls.id')
            ->join('produk', 'm_rolls.id_produk', '=', 'produk.id')
            ->select('produk.id', 'produk.id_produk', 'sub_rolls.id as id_sub_roll', 'sub_rolls.kode_sub_roll', 'sub_rolls.is_pakai', 'produk.nama_produk')
            ->where('produk.kategori_produk', 1)
            ->get();
        $res_ppf = sub_roll::join('m_rolls', 'sub_rolls.id_m_roll', '=', 'm_rolls.id')
            ->join('produk', 'm_rolls.id_produk', '=', 'produk.id')
            ->select('produk.id', 'produk.id_produk', 'sub_rolls.id as id_sub_roll', 'sub_rolls.kode_sub_roll', 'sub_rolls.is_pakai', 'produk.nama_produk')
            ->where('produk.kategori_produk', 3)
            ->get();
        $res_panoramic = sub_roll::join('m_rolls', 'sub_rolls.id_m_roll', '=', 'm_rolls.id')
            ->join('produk', 'm_rolls.id_produk', '=', 'produk.id')
            ->select('produk.id', 'produk.id_produk', 'sub_rolls.id as id_sub_roll', 'sub_rolls.kode_sub_roll', 'sub_rolls.is_pakai', 'produk.nama_produk')
            ->where('produk.kategori_produk', 5)
            ->get();

        return view('dealer.detail', compact('data', 'res_window', 'res_ppf', 'res_panoramic', 'mereks', 'tipes'));
    }
}