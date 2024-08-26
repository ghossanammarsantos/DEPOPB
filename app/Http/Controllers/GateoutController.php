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
        $datagate = DB::table('surveyout')
        ->where('status_wo', 'CLOSE')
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

        // Periksa apakah nomor kontainer sudah ada di tabel WO_DETAIL dan sudah dibayar di PAYMENTS
        $isPaid = DB::table('wo_detail')
            ->join('payments', 'wo_detail.nomor_wo', '=', 'payments.nomor_wo')
            ->where('wo_detail.no_container', $no_container)
            ->where('payments.status', 'PAID') // Misalnya STATUS_BAYAR digunakan untuk menandai pembayaran sudah dilakukan
            ->exists();

        if (!$isPaid) {
            return redirect()->back()->with('error', 'Nomor kontainer belum dibayar.');
        }

        // Simpan data gate out ke dalam tabel gate_out
        $pic_gateout = $request->input('pic_gateout');
        $gateout_time = Carbon::now()->setTimezone('Asia/Jakarta');

        $gateout = DB::table('gate_out')->insert([
            'no_container' => $no_container,
            'pic_gateout' => $pic_gateout,
            'gateout_time' => $gateout_time,
        ]);

        if ($gateout) {
            return redirect()->back()->with('success', 'Gate Out berhasil ditambahkan.');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data Gate Out.');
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
