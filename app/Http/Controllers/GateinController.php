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
        $ann_import = DB::table('ann_import')
    ->where(function ($query) {
        $query->whereNull('status_gate')
              ->orWhere('status_gate', '');
    })
    ->get();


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
            ->selectRaw('ROWIDTOCHAR(rowid) as "rowid", no_container, jenis_container, size_type, no_bldo')
            ->where('no_container', $no_container)
            ->get(); 

        if ($data_container->isEmpty()) {
            return redirect()->back()->with('error', 'Nomor kontainer tidak ditemukan.');
        }

        $pic_gatein = $request->input('pic_gatein');
        $gatein_time = Carbon::now()->setTimezone('Asia/Jakarta');

        $success = false;
        foreach ($data_container as $row) {
            $is_check = DB::table('gate_in')
                ->where('no_container', $no_container)
                ->get();
                
            if ($is_check->isEmpty() || ($is_check[0]->no_bldo !== $row->no_bldo)) {
                $success = DB::table('gate_in')->insert([
                    'no_container' => $no_container,
                    'jenis_container' => $row->jenis_container,
                    'size_type' => $row->size_type,
                    'no_bldo' => $row->no_bldo,
                    'gatein_time' => $gatein_time,
                    'pic_gatein' => $pic_gatein,
                ]);  
            }
        }

        if ($success) {
            $in_time = Carbon::now()->setTimezone('Asia/Jakarta');
            DB::table('ann_import')
                ->where('no_container', $no_container)
                ->update([
                    'status_gate' => 'IN',
                    'in_time' => $in_time
                ]);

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
