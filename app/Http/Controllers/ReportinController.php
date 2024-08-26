<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReportinController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Ambil data container yang sudah masuk survei beserta jumlahnya
        $reportin = DB::table('gate_in')
        ->select('gate_in.size_type', DB::raw('COUNT(gate_in.no_container) as total'))
        ->leftJoin('gate_out', 'gate_in.no_container', '=', 'gate_out.no_container')
        ->leftJoin('surveyout', 'gate_in.no_bldo', '=', 'surveyout.no_bldo')
        ->whereNull('gate_out.no_container')
        ->whereNull('surveyout.no_bldo')
        ->groupBy('gate_in.size_type')
        ->get();

        // Hitung jumlah TEUs untuk reportin
        $reportin->each(function ($item) {
            $item->teus = ($item->size_type === '20GP') ? $item->total * 1 : ($item->size_type === '40HC' ? $item->total * 2 : 0);
        });

        // Mengambil data customer dan jumlah container per customer
        $reportsCustomer = DB::table('surveyin')
        ->join('ann_import', 'ann_import.no_container', '=', 'surveyin.no_container')
        ->leftJoin('gate_out', 'surveyin.no_container', '=', 'gate_out.no_container')
        ->leftJoin('surveyout', 'surveyin.no_bldo', '=', 'surveyout.no_bldo')
        ->whereNull('gate_out.no_container')
        ->whereNull('surveyout.no_bldo')
        ->select('ann_import.consignee', 'surveyin.size_type', DB::raw('COUNT(DISTINCT surveyin.no_container) as jumlah_container'))
        ->groupBy('ann_import.consignee', 'surveyin.size_type')
        ->get();

        // Hitung jumlah container untuk setiap consignee dan size_type
        $reportsCustomerTeus = $reportsCustomer->groupBy('consignee')->map(function ($items, $consignee) {
            $result = [
                'consignee' => $consignee,
                'jumlah_20gp' => 0,
                'jumlah_40hc' => 0,
                'teus' => 0
            ];
            foreach ($items as $item) {
                if ($item->size_type === '20GP') {
                    $result['jumlah_20gp'] += $item->jumlah_container;
                    $result['teus'] += $item->jumlah_container * 1;
                } elseif ($item->size_type === '40HC') {
                    $result['jumlah_40hc'] += $item->jumlah_container;
                    $result['teus'] += $item->jumlah_container * 2;
                }
            }
            return (object) $result;
        })->values();


        // Tampilkan halaman "Report In" dengan data containers
        return view('admin.reportin.index', compact(
            'reportin',
            'reportsCustomer',
            'reportsCustomerTeus',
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
        //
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
