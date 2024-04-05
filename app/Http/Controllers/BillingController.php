<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BillingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin/billing/index');
    }


    public function searchWorkOrder(Request $request)
    {
        $keyword = $request->input('keyword');

        // Validasi keyword
        $keyword = trim($keyword); // Menghapus spasi di awal dan akhir
        if (!$keyword) {
            return response()->json([], 400); // Bad Request jika keyword kosong
        }

        // Cari work order berdasarkan nomor work order
        $searchResults = DB::table('wo_detail')
        ->join('work_order_new', 'wo_detail.nomor_wo', '=', 'work_order_new.nomor_wo')
        ->select('wo_detail.*', 'work_order_new.nama_customer')
        ->where('wo_detail.nomor_wo', 'like', "%$keyword%")
        ->get();

        return view('admin/billing/searchWorkOrder', compact(
            'searchResults'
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

    public function getTarifByKegiatan(Request $request)
    {
        $kegiatan = $request->input('kegiatan');

        // Validasi kegiatan
        if (!$kegiatan) {
            return response()->json([], 400); // Bad Request jika kegiatan kosong
        }

        // Ambil tarif dari tabel tarif_depo berdasarkan nama kegiatan
        $tarif = DB::table('tarif_depo')
            ->where('nama_jasa', $kegiatan)
            ->value('tarif');

        return response()->json($tarif);
    }


    public function savePayment(Request $request)
{
    // Generate nomor pembayaran
    $nomorPayment = $this->generateNomorPayment();
    $created_at = now()->setTimezone('Asia/Jakarta');
    $updated_at = now()->setTimezone('Asia/Jakarta');
    
    $nomor_wo = $request->nomor_wo;
    DB::table('wo_detail')
        ->where('nomor_wo', $nomor_wo)
        ->update(['status_bayar' => 'PAYMENT']);

    // Konversi nilai terkait uang ke format number
    $totalTarif = floatval(str_replace(',', '', $request->total_tarif));
    $totalPayment = floatval(str_replace(',', '', $request->total_payment));
    $sisaBayar = $totalTarif - $totalPayment;

    // Simpan data pembayaran ke dalam database
    $data = [
        'nomor_payment' => $nomorPayment,
        'nomor_wo' => $request->nomor_wo,
        'nama_customer' => $request->nama_customer,
        'total_payment' => $totalPayment,
        'created_at' => $created_at,
        'updated_at' => $updated_at,
        'sisa_bayar' => $sisaBayar,
        'payment_method' => $request->payment_method,
        'total_tarif' => $totalTarif,
        'jumlah_container' => $request->jumlah_container,
    ];

    $payment = DB::table('payments')->insert($data);

    if ($payment) {
        return redirect()->route('payment.index')->with('success', 'Pembayaran berhasil disimpan.');
    } else {
        return redirect()->route('billing.index')->with('error', 'Gagal menyimpan pembayaran.');
    }
}


    // Fungsi untuk menghasilkan nomor pembayaran baru
    private function generateNomorPayment()
    {
        $lastPayment = DB::table('payments')->orderBy('created_at', 'desc')->first();
        $lastSequence = $lastPayment ? intval(substr($lastPayment->nomor_payment, -3)) + 1 : 1;
        $generateKode = date('ym') . sprintf('%03d', $lastSequence);
        return 'PAY-' . $generateKode;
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
