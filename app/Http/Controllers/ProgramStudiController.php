<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ProgramStudi;
use App\Models\Kategori;
use App\Models\M_Warranty;
use Carbon\Carbon;
use RealRashid\SweetAlert\Facades\Alert;

class ProgramStudiController extends Controller
{
    public function __construct()
    {
        $this->middleware(function($request,$next){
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


    public function dataproduk(){
        $viewData = ProgramStudi::all();
        $kategori = Kategori::all();
        $mWarranty = M_Warranty::all();
        return view ('produk.data-studyProgram-admin',compact('viewData','kategori','mWarranty'));
    }
    
    public function getData(Request $request)
    {
        $length = $request->input('length');
        $start = $request->input('start');
        $searchValue = $request->input('search')['value'];

        $query = ProgramStudi::with(['kategori','warranty']);

        if (!empty($searchValue)) {
            $query->where(function($q) use ($searchValue) {
                $q->where('nama_produk', 'like', '%' . $searchValue . '%')
                  ->orWhere('id_produk', 'like', '%' . $searchValue . '%')
                  ->orWhereHas('kategori', function($q) use ($searchValue) {
                      $q->where('kategori', 'like', '%' . $searchValue .'%');
                  })
                  ->orWhereHas('warranty', function($q) use ($searchValue) {
                      $q->where('tipe', 'like', '%' . $searchValue . '%');
                  });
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

    public function simpanproduk(Request $a)
    {
        try{

            $kode=ProgramStudi::id();

            ProgramStudi::create([
                'id_produk'         => $a->kode,
                'nama_produk'       => $a->nama,
                'kategori_produk'   => $a->kategori,
                'tipe_warranty'     => $a->tipe_warranty,
                'is_lifetime'       => $a->is_lifetime,
                'create_id'         => $a->userid,
                'created_at'        => Carbon::now()
        ]);
            return redirect('/data-produk')->with('success', 'Data Tersimpan!!');
        } catch (\Exception $e){
            // dd($e);
            return redirect()->back()->with('error', 'Data Gagal Disimpan!');
        }
    }
    
    public function edit($id)
    {
        $data = ProgramStudi::where('id',$id)->first();
        $kategori = Kategori::all();
        $mWarranty = M_Warranty::all();
        
        return view('produk.edit_produk', compact('data','kategori','mWarranty'));
    }

    public function updateproduk(Request $a, $id_produk){
        try{
            ProgramStudi::where("id", $id_produk)->update([
                'nama_produk' => $a->nama,
                'kategori_produk' => $a->kategori??0,
                'tipe_warranty'     => $a->tipe_warranty,
                'is_lifetime'       => $a->is_lifetime,
                'modify_id'         => $a->userid,
                'updated_at'        => Carbon::now()
            ]);
            
            return redirect('/data-produk')->with('success', 'Data Terubah!!');
        } catch (\Exception $e){
            dd($e);
            return redirect()->back()->with('error', 'Data Gagal Diubah!');
        }
    }

    public function hapusproduk($id)
    {
        try {
        // Ambil data produk beserta relasi 'rolls' nya
        $produk = ProgramStudi::with('rolls')->findOrFail($id);

        // CEK JIKA PRODUK MASIH DIGUNAKAN
        if ($produk->rolls()->count() > 0) {
            // Jika masih digunakan, KEMBALI DENGAN PESAN ERROR
            $errorMessage = 'Gagal menghapus! Produk "' . $produk->nama_produk . '" masih digunakan oleh ' . $produk->rolls()->count() . ' data Roll.';
            return redirect()->back()->with('error', $errorMessage);
        }

        // Jika aman, hapus produk
        $produk->delete();

        // KEMBALI DENGAN PESAN SUKSES
        return redirect()->back()->with('success', 'Data Produk Berhasil Dihapus!');

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        // Jika ID produk tidak ditemukan sama sekali
        return redirect()->back()->with('error', 'Data Produk tidak ditemukan.');
        
    } catch (\Exception $e) {
        // Untuk error tak terduga lainnya
        Log::error('Gagal Hapus Produk ID ' . $id . ': ' . $e->getMessage());
        return redirect()->back()->with('error', 'Terjadi kesalahan pada server. Silakan coba lagi.');
    }
    }
}
