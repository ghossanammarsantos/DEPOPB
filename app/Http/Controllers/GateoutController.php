<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class GateoutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Ambil data pembayaran yang belum digate out
        $gateout_list = DB::table('gate_out')->get();
        $datagate = DB::table('wo_detail')
        ->where('status_bayar', 'PAYMENT')
        ->get(['no_container']);

        return view('admin.gateout.index', compact(
            'gateout_list', 
            'datagate'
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
        $data_container = DB::table('payments')
            ->selectRaw('ROWIDTOCHAR(rowid) as "rowid", no_container')
            ->where('no_container', $no_container)->first(); 
    
        if (!$data_container) {
            return redirect()->back()->with('error', 'Nomor kontainer tidak ditemukan.');
        }
        $pic_gateout = $request->input('pic_gateout');
        $gateout_time = Carbon::now()->setTimezone('Asia/Jakarta');
        // Simpan data gate out ke dalam database
        $gateout = DB::table('gate_out')->insert([
            'no_container' => $no_container,
            'pic_gateout' => $pic_gateout,
            'gateout_time' => $gateout_time,
        ]);

        return redirect()->back()->with('success', 'Gate Out successfully added');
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
