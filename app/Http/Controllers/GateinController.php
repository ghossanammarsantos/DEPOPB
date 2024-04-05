<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GateinController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $gatein_list = DB::table('gate_in')->get();
        $ann_import = DB::table('ann_import')->where('status_survey', 'CLOSE')->get();

        return view('admin/gatein/index', compact(
            'gatein_list',
            'ann_import',
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $no_container = $request->input('no_container');
        $data_container = DB::table('ann_import')
            ->selectRaw('ROWIDTOCHAR(rowid) as "rowid", no_container, jenis_container, ukuran_container')
            ->where('no_container', $no_container)->first(); // Menggunakan first() karena hanya satu container yang diambil
    
        if (!$data_container) {
            return redirect()->back()->with('error', 'Nomor kontainer tidak ditemukan.');
        }
    
        $jenis_container = $data_container->jenis_container;
        $ukuran_container = $data_container->ukuran_container;
        $pic_gatein = $request->input('pic_gatein');
        $gatein_time = Carbon::now()->setTimezone('Asia/Jakarta');

        $success = DB::table('gate_in')->insert([
            'no_container' => $no_container,
            'jenis_container' => $jenis_container,
            'ukuran_container' => $ukuran_container,
            'gatein_time' => $gatein_time,
            'pic_gatein' => $pic_gatein,
        ]);  
    
        if ($success) {
            return redirect()->route('gatein.index')->with('success', 'Data Gate In berhasil disimpan.');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan data Gate In.');
        }   
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
