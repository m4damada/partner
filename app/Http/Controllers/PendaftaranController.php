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

class PendaftaranController extends Controller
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
        // === PERUBAHAN DI SINI: Menyesuaikan query untuk kolom baru ===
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
                'xb.kode_sub_roll as side_back', // Ditambahkan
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

        return view('pendaftaran.index', compact('data', 'kode', 'mereks', 'tipes', 'res_window', 'res_ppf', 'res_panoramic'));
    }

    public function getData(Request $request)
    {
        $length = $request->input('length');
        $start = $request->input('start');
        $searchValue = $request->input('search')['value'];

        $query = Warranty::leftJoin('mereks as a', 'warranty.merek', '=', 'a.id')
            ->leftJoin('tipes as b', 'warranty.tipe', '=', 'b.id')
            ->select('a.name as merek', 'b.name as tipe', 'warranty.id', 'warranty.code', 'warranty.status', 'warranty.nama', 'warranty.nomor_rangka', 'warranty.nomor_plat', 'warranty.dealer');

        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('code', 'like', '%' . $searchValue . '%')
                    ->orWhere('nama', 'like', '%' . $searchValue . '%')
                    ->orWhere('dealer', 'like', '%' . $searchValue . '%');
            });
        }

        $totalRecords = $query->count();
        $data = $query->skip($start)->take($length)->get();

        \Log::info($data);

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        try {
            $checkpendaftaran = Pendaftaran::where('name', $request->name)->first();
            if ($checkpendaftaran) {
                return redirect()->back()->with('warning', 'Garansi Telah Terdaftar!');
            }
            Pendaftaran::create([
                'name' => $request->name,
            ]);

            return redirect('/data-pendaftaran')->with('success', 'Data Tersimpan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data Tidak Tersimpan, Periksa kembali inputan ada!');
        }
    }

    public function edit($id)
    {
        $data = Warranty::where('id',$id)->first();
        $mereks = Merek::all();
        $tipes = Tipe::all();
        $dealers = User::where('role', 'dealer')->orderBy('name', 'asc')->get();
        $res_window = sub_roll::join('m_rolls','sub_rolls.id_m_roll','=','m_rolls.id')
                                ->join('produk','m_rolls.id_produk','=','produk.id')
                                ->select('produk.id','produk.id_produk','sub_rolls.id as id_sub_roll','sub_rolls.kode_sub_roll','sub_rolls.is_pakai','produk.nama_produk')
                                ->where('produk.kategori_produk',1)
                                ->get();
        $res_ppf = sub_roll::join('m_rolls','sub_rolls.id_m_roll','=','m_rolls.id')
                                ->join('produk','m_rolls.id_produk','=','produk.id')
                                ->select('produk.id','produk.id_produk','sub_rolls.id as id_sub_roll','sub_rolls.kode_sub_roll','sub_rolls.is_pakai','produk.nama_produk')
                                ->where('produk.kategori_produk',3)
                                ->get();
        $res_panoramic = sub_roll::join('m_rolls','sub_rolls.id_m_roll','=','m_rolls.id')
                                ->join('produk','m_rolls.id_produk','=','produk.id')
                                ->select('produk.id','produk.id_produk','sub_rolls.id as id_sub_roll','sub_rolls.kode_sub_roll','sub_rolls.is_pakai','produk.nama_produk')
                                ->where('produk.kategori_produk',5)
                                ->get();
                                
        return view('pendaftaran.edit', compact('data','res_window','res_ppf','res_panoramic','mereks','tipes','dealers'));
    }

    public function searchDealers(Request $request)
    {
        $searchTerm = $request->input('term');
        $dealers = User::where('role', 'dealer')
                        ->where('name', 'LIKE', '%' . $searchTerm . '%')
                        ->select('id', 'name as text')
                        ->limit(20)
                        ->get();
        return response()->json($dealers);
    }
    
    public function detail($id)
    {
        $data = Warranty::where('id',$id)->first();
        $mereks = Merek::all();
        $tipes = Tipe::all();
        $res_window = sub_roll::join('m_rolls','sub_rolls.id_m_roll','=','m_rolls.id')
                                ->join('produk','m_rolls.id_produk','=','produk.id')
                                ->select('produk.id','produk.id_produk','sub_rolls.id as id_sub_roll','sub_rolls.kode_sub_roll','sub_rolls.is_pakai','produk.nama_produk')
                                ->where('produk.kategori_produk',1)
                                ->get();
        $res_ppf = sub_roll::join('m_rolls','sub_rolls.id_m_roll','=','m_rolls.id')
                                ->join('produk','m_rolls.id_produk','=','produk.id')
                                ->select('produk.id','produk.id_produk','sub_rolls.id as id_sub_roll','sub_rolls.kode_sub_roll','sub_rolls.is_pakai','produk.nama_produk')
                                ->where('produk.kategori_produk',3)
                                ->get();
        $res_panoramic = sub_roll::join('m_rolls','sub_rolls.id_m_roll','=','m_rolls.id')
                                ->join('produk','m_rolls.id_produk','=','produk.id')
                                ->select('produk.id','produk.id_produk','sub_rolls.id as id_sub_roll','sub_rolls.kode_sub_roll','sub_rolls.is_pakai','produk.nama_produk')
                                ->where('produk.kategori_produk',5)
                                ->get();
                                
        return view('pendaftaran.detail', compact('data','res_window','res_ppf','res_panoramic','mereks','tipes'));
    }

    public function update(Request $request, $id) // ID ditambahkan sebagai parameter
    {
        // === PERUBAHAN UTAMA DI SINI: Logika update dirombak total ===
        try {
            $warranty = Warranty::findOrFail($id);

            // Daftar kolom kaca film untuk divalidasi
            $window_parts = [
                'ppf', 'front_window', 'side_front_window', 
                'side_back_window', 'back_window', 'panoramic'
            ];

            // 1. Validasi bahwa sub_roll yang baru tidak dipakai di garansi lain
            foreach ($window_parts as $part) {
                $new_sub_roll_id = $request->input($part);
                if ($new_sub_roll_id && $new_sub_roll_id != $warranty->$part) {
                    $is_used = Warranty::where(function ($query) use ($window_parts, $new_sub_roll_id) {
                        foreach ($window_parts as $column) {
                            $query->orWhere($column, $new_sub_roll_id);
                        }
                    })->where('id', '!=', $warranty->id)->exists();

                    if ($is_used) {
                        $part_name = ucwords(str_replace('_', ' ', $part));
                        return redirect()->back()->with('warning', "Produk untuk '{$part_name}' dengan ID {$new_sub_roll_id} sudah digunakan di garansi lain.");
                    }
                }
            }
            
            // 2. Proses update data sub_roll (is_pakai dan history)
            foreach ($window_parts as $part) {
                $old_sub_roll_id = $warranty->$part;
                $new_sub_roll_id = $request->input($part);

                // Jika ada perubahan pada sub_roll
                if ($old_sub_roll_id != $new_sub_roll_id) {
                    // Reset sub_roll lama jika ada
                    if ($old_sub_roll_id) {
                        sub_roll::where('id', $old_sub_roll_id)->update(['is_pakai' => 0]);
                        hist_sub::where('id_sub_roll', $old_sub_roll_id)->where('id_warranty', $warranty->id)->delete();
                    }
                    // Set sub_roll baru jika ada
                    if ($new_sub_roll_id) {
                        sub_roll::where('id', $new_sub_roll_id)->update(['is_pakai' => 1]);
                        
                        $kode_sub = sub_roll::find($new_sub_roll_id)->kode_sub_roll;

                        hist_sub::create([
                            'id_sub_roll'   => $new_sub_roll_id,
                            'kode_sub_roll' => $kode_sub,
                            'id_warranty'   => $warranty->id,
                            'create_id'     => auth()->user()->id
                        ]);
                    }
                }
            }

            // 3. Update data utama warranty
            $warranty->update([
                'nama' => $request->nama,
                'merek' => $request->merek,
                'tipe' => $request->tipe,
                'nomor_rangka' => $request->nomor_rangka,
                'nomor_plat' => $request->nomor_plat,
                'ppf' => $request->ppf,
                'front_window' => $request->front_window,
                'side_front_window' => $request->side_front_window, // Kolom baru
                'side_back_window' => $request->side_back_window,   // Kolom baru
                'back_window' => $request->back_window,
                'panoramic' => $request->panoramic,
                'dealer' => $request->dealer,
                // tambahkan field lain yang perlu di-update jika ada
            ]);

            return redirect('/data-pendaftaran')->with('success', 'Data Garansi Berhasil Diubah!');

        } catch (\Exception $e) {
            // dd($e->getMessage()); // uncomment untuk debug
            return redirect()->back()->with('error', 'Data Tidak Berhasil Diubah, Periksa kembali inputan Anda!');
        }
    }

    public function destroy($id)
    {
        try {
            // Seharusnya menghapus Warranty, bukan Pendaftaran
            $warranty = Warranty::find($id);
            if($warranty){
                $warranty->delete();
                return redirect('/data-pendaftaran')->with("success", 'Data Garansi Berhasil Dihapus');
            }
            return redirect('/data-pendaftaran')->with("error", 'Data tidak ditemukan');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data Tidak Berhasil Dihapus!');
        }
    }

    // ... (Fungsi lainnya tetap sama)

    public function verifikasistatuspendaftaran($id){
        Warranty::where("id", "$id")->update([ // Seharusnya model Warranty
            'status' => "claimed",
            'verify_id' => auth()->user()->id,
            'tgl_verif' => Carbon::now()
        ]);
        return redirect('/data-pendaftaran');
    }

    public function notverifikasistatuspendaftaran($id){
        Warranty::where("id", "$id")->update([ // Seharusnya model Warranty
            'status' => "pending"
        ]);
        return redirect('/data-pendaftaran');
    }

    public function invalidstatuspendaftaran($id){
        Warranty::where("id", "$id")->update([ // Seharusnya model Warranty
            'status' => "Tidak Sah"
        ]);
        return redirect('/data-pendaftaran');
    }

    public function selesaistatuspendaftaran($id){
        Warranty::where("id", "$id")->update([ // Seharusnya model Warranty
            'status' => "claimed",
            'verify_id' => auth()->user()->id,
            'tgl_verif' => Carbon::now()
        ]);
        return redirect('/data-pendaftaran');
    }

    public function generateKode(Request $request)
    {
        $data = $request->query('jumlah', 5);
        $tanggal = $request->query('tanggal');
        $dealer = $request->query('dealer');

        if (!$this->validateDate($tanggal)) {
            // Sebaiknya berikan response error jika dipanggil via AJAX
        }

        $formattedDate = \DateTime::createFromFormat('Y-m-d', $tanggal)->format('ymd');

        $kode = [];
        for ($i = 0; $i < $data; $i++) {
            do {
                $random_str = strtolower(Str::random(12));
                $random_str = preg_replace('/[0-9]+/', '', $random_str);
            } while (strlen($random_str) < 6);

            $random_str = substr($random_str, 0, 6);
            $rand_code = $formattedDate . '-' . $random_str;
            
            // Model yang digunakan adalah Pendaftaran, namun data yang di-insert adalah untuk Warranty.
            // Saya akan mengubahnya ke Warranty agar konsisten
            $kode[] = ['code' => $rand_code, 'dealer' => $dealer, 'created_at' => now(), 'updated_at' => now()];
        }

        Warranty::insert($kode); // Diubah dari Pendaftaran::insert

        return redirect('/data-pendaftaran')->with('success', 'Berhasil Generate Kode Garansi!');
    }

    private function validateDate($date, $format = 'Y-m-d')
    {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
}