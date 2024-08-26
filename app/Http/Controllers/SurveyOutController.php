<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;
use Illuminate\Support\Str;
use DB;

class SurveyOutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $surveyout_list = DB::table('surveyout')->get();
        $gate_in = DB::table('gate_in')->get();
        return view('admin.surveyout.index', compact('surveyout_list', 'gate_in'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Ambil semua no_container yang sudah ada di tabel surveyout
        $existingContainers = DB::table('surveyout')->pluck('no_container')->toArray();
    
        // Query untuk mengambil no_container yang belum ada di surveyout dari wo_detail
        $datasurveyout = DB::table('wo_detail')
            ->where('status_bayar', 'PAYMENT')
            ->whereNotIn('no_container', $existingContainers) // Filter yang belum ada di surveyout
            ->whereNotIn('no_container', function($query){
                $query->select('no_bldo')
                    ->from('surveyout');
            }) // Menambahkan kondisi AND untuk no_bldo yang belum ada di surveyout
            ->pluck('no_container')
            ->toArray();
    
        $surveyout_list = DB::table('surveyout')->get();        
    
        return view('admin.surveyout.create', compact('surveyout_list', 'datasurveyout'));
    }
    

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Generate kode surveyout
        $data_surveyout = DB::table('surveyout')->orderBy('surveyout_time', 'desc')->first();
        $last_sequence = $data_surveyout && $data_surveyout->surveyout_time ? intval(substr($data_surveyout->kode_surveyout, -3)) + 1 : 1;
        $generate_kode = date('ymd') . sprintf('%03d', $last_sequence);
        $kode_surveyout = 'EIRO-' . $generate_kode;

        // Ambil nomor_payment dari input
        $nomor_payment = $request->input('nomor_payment');
        $no_container = $request->input('no_container'); // Ambil no_container dari input

        // Cari nomor_wo dari tabel payments berdasarkan nomor_payment
        $nomor_wo = DB::table('payments')
            ->where('nomor_payment', $nomor_payment)
            ->value('nomor_wo');

        // Gunakan nomor_wo untuk mengambil data dari tabel lain
        $data_container = DB::table('wo_detail')
            ->join('payments', 'wo_detail.nomor_wo', '=', 'payments.nomor_wo')
            ->join('surveyin', 'wo_detail.no_container', '=', 'surveyin.no_container')
            ->join('gate_in', 'surveyin.no_container', '=', 'gate_in.no_container')
            ->select(
                'payments.nomor_wo',
                'surveyin.no_container', 
                'surveyin.kode_survey',  
                'payments.nomor_payment',
                'gate_in.jenis_container',
                'gate_in.size_type',
                'gate_in.gatein_time',
                'gate_in.pic_gatein',
                'surveyin.survey_time',
                'surveyin.pic',
                'surveyin.no_bldo'
            )
            ->where('payments.nomor_payment', $nomor_payment)
            ->where('surveyin.no_container', $no_container) // Gunakan no_container dari input
            ->first();



        // Pengecekan apakah data_container ditemukan
        if (!$data_container) {
            return redirect()->back()->with('error', 'Data container tidak ditemukan');
    }

    $jenis_container = $data_container->jenis_container;
    $size_type = $data_container->size_type;
    $gatein_time = $data_container->gatein_time;
    $pic_gatein = $data_container->pic_gatein;
    $pic_surveyin = $data_container->pic;
    $surveyin_time = $data_container->survey_time;
    $kode_surveyin = $data_container->kode_survey;
    $status_container = $request->input('status_container');
    $grade_container = $request->input('grade_container');
    $pic_surveyout = $request->input('pic_surveyout'); 
    $surveyout_time = Carbon::now()->setTimezone('Asia/Jakarta');

    $bukti_photo_paths = [];

    // Proses penyimpanan file
    if ($request->hasFile('bukti_photo')) {
        foreach ($request->file('bukti_photo') as $key => $value) {
            $randomName = Str::random(40) . '.' . $value->getClientOriginalExtension();
            $destinationPath = public_path('surveyout_photo');
            $value->move($destinationPath, $randomName);
            $filePath = 'surveyout_photo/' . $randomName;
            array_push($bukti_photo_paths, $filePath);
        }
    }

    // Menyimpan data ke tabel surveyout
    $success = DB::table('surveyout')->insert([
        'kode_surveyout' => $kode_surveyout,
        'no_container' => $data_container->no_container,
        'jenis_container' => $jenis_container,
        'size_type' => $size_type,
        'surveyin_time' => $surveyin_time,
        'status_wo' => 'CLOSE',
        'status_container' => $status_container,
        'grade_container' => $grade_container,
        'pic_gatein' => $pic_gatein,
        'pic_surveyin' => $pic_surveyin,
        'gatein_time' => $gatein_time,
        'surveyout_time' => $surveyout_time,
        'no_truck' => $request->input('no_truck'),
        'driver' => $request->input('driver'),
        'no_bldo' => $data_container->no_bldo,
        'kode_surveyin' => $kode_surveyin,
        'bukti_photo' => json_encode($bukti_photo_paths),
        'nomor_wo' => $data_container->nomor_wo,
        'pic_surveyout' => $pic_surveyout,
        'nomor_payment' => $data_container->nomor_payment,
    ]);

    if ($success) {
        return redirect()->route('surveyout.index')->with('success', 'Data Survey berhasil ditambahkan');
    } else {
        return redirect()->back()->with('error', 'Gagal menyimpan data Survey');
    }
}

    /**
     * Import data from Excel file.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function cetak_eiro($kode_surveyout)
    {
         // Ambil data detail surveyin dengan join ke ann_import untuk mendapatkan ex_vessel dan code_customer
        $surveyout = DB::table('surveyout')
        ->join('ann_import', 'surveyout.no_container', '=', 'ann_import.no_container')
        ->select('surveyout.*', 'ann_import.ex_vessel', 'ann_import.customer_code')
        ->where('surveyout.kode_surveyout', $kode_surveyout)
        ->first();
        $barcodeeirin = $this->generateBarcodeHTML($surveyout->kode_surveyout);
        return view('admin.surveyout.cetak_eiro', compact('surveyout'));
    }
    
    private function generateBarcodeHTML($kode_surveyout)
    {
        $barcodeHTML = '<barcode code="' . $kode_surveyout . '" type="C128" />';
        return $barcodeHTML;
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
