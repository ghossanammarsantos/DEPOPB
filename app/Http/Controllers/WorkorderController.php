<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Dompdf\Dompdf;
use Dompdf\Options;
use TCPDF;
use Milon\Barcode\DNS1D;
use DB;

class WorkorderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $workorder_list = DB::table('work_order_new')->get();
        // ->select('work_order.nomor_wo', 'work_order.tgl_wo', 'customer.nama_customer', 'work_order.jenis_pekerjaan', 'work_order.ket_pekerjaan', 'work_order.status_ab', 'work_order.status_gd', 'work_order.status_wo')
        // ->join('customer', 'customer.kode_customer', '=', 'work_order.kode_customer')
        // ->where('work_order.tgl_wo', '=', '2024-01-03')
        // ->where('work_order.status_gd', '=', 'OPEN')
        
            

        $customer = DB::table('customer_new')->get();
        $kapal = DB::table('kapal_new')->get();
        $container = DB::table('container')->get();
        $containerlist = DB::table('survey')->where('status_wo', 'OPEN')->get();
        $gudang = DB::table('gudang')->get();
        $tarif = DB::table('tarif_depo')->get();

        
        return view('admin/workorder/index', compact(
            'workorder_list',
            'customer',
            'kapal',
            'container',
            'containerlist',
            'gudang',
            'tarif'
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
    public function storedetail(Request $request)
    {
        foreach($request->no_container as $row){
            $data_container = DB::table('survey')
                ->where('no_container', $row)
                ->first(); // Menggunakan first() karena hanya mengambil satu record

            if($data_container) {
                // Ambil tarif dari tabel tarif berdasarkan kegiatan container
                $tarif = DB::table('tarif_depo')
                    ->where('nama_jasa', $data_container->kegiatan)
                    ->value('tarif');

                $success = DB::table('wo_detail')->insert([
                    'no_container' => $data_container->no_container,
                    'nomor_wo' => $request->nomor_wo,
                    'jenis_container' => $data_container->jenis_container,
                    'ukuran_container' => $data_container->ukuran_container,
                    'kegiatan' => $data_container->kegiatan,
                    'tarif' => $tarif, // Menggunakan tarif yang didapat dari tabel tarif
                ]);
            } else {
                // Tambahkan penanganan jika data tidak ditemukan
                return redirect()->back()->with('error', 'Data container dengan nomor ' . $row . ' tidak ditemukan.');
            }
        }

        // Redirect ke halaman yang sesuai setelah menyimpan detail pekerjaan
        return redirect()->route('workorder.index')->with('success', 'Detail pekerjaan berhasil disimpan.');
    }



    public function store(Request $request)
    {
        // Generate nomor WO
        $data_order = DB::table('work_order_new')->orderBy('set_time', 'desc')->first();

        $last_sequence = 1;
        if ($data_order) {
            $last_sequence = intval(substr($data_order->nomor_wo, -3)) + 1;
        }

        $generate_kode = date('ymd') . sprintf('%03d', $last_sequence);
        $nomor_wo = 'WO-' . $generate_kode;

        $set_time = Carbon::now()->setTimezone('Asia/Jakarta');

        // Simpan data ke database
        $success = DB::table('work_order_new')->insert([
            'nomor_wo' => $nomor_wo,
            'tgl_wo' => $request->tgl_wo,
            'nama_customer' => $request->nama_customer,
            'nama_kapal' => $request->nama_kapal,
            'nama_gudang' => $request->nama_gudang,
            'set_time' => $set_time,
        ]);

        if ($success) {
            return redirect()->route('workorder.index')->with('success', 'Data Work Order berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data Work Order');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($no_container)
    {
        $no_container = explode(',',$no_container);
        $items = array();
        foreach($no_container as $row){
            $data_container = DB::table('survey')
            ->where('no_container', $row)
            ->get();
            $items[] = $data_container;
        }
        echo json_encode($items);
    }

    public function showdetail($nomor_wo)
    {
        $data_detail = DB::table('wo_detail')
        ->where('nomor_wo', $nomor_wo)
        ->get();

        $items = array();
        foreach ($data_detail as $detail) {
            $items[] = array($detail);
        }
        echo json_encode($items);

    }


    public function generatePDF($nomor_wo)
    {
        // Ambil data detail Work Order berdasarkan nomor work order
        $data_detail = DB::table('wo_detail')
            ->where('nomor_wo', $nomor_wo)
            ->get();

        // Ambil data work_order termasuk tanggal dan nama pelanggan
        $work_order = DB::table('work_order_new')
            ->where('nomor_wo', $nomor_wo)
            ->first();

        // Mulai pembuatan dokumen PDF dengan TCPDF
        $pdf = new TCPDF('P', 'mm', 'A5', true, 'UTF-8', false);

        // Set judul dokumen
        $pdf->SetTitle('Invoice Pembayaran');

        // Tambahkan halaman baru
        $pdf->AddPage('P', 'A5');

        // Buat konten HTML untuk PDF
        $html = '<style>';
        // Tambahkan gaya CSS untuk mempercantik tampilan
        $html .= '.invoice-header { text-align: center; margin-bottom: 20px; }';
        $html .= '.invoice-logo { width: 100px; margin: auto; }';
        $html .= '.invoice-info { margin-top: 20px; }';
        $html .= '.invoice-table { width: 100%; border-collapse: collapse; }';
        $html .= '.invoice-table th, .invoice-table td { border: 1px solid #000; padding: 8px; }';
        $html .= '</style>';

        // Tambahkan header invoice
        $html .= '<div class="invoice-header">';
        $html .= '<img src="' . public_path('app-assets/images/logo/logo_perserobatam.png') . '" alt="Persero Batam" class="invoice-logo"><br>';
        $html .= '<h2>Depo Container</h2>';
        $html .= '</div>';

        // Tambahkan info invoice
        $html .= '<div class="invoice-info">';
        $html .= '<p><strong>Pelanggan:</strong> ' . $work_order->nama_customer . '</p>';
        $html .= '<p><strong>Tanggal:</strong> ' . $work_order->set_time . '</p>';
        $html .= '</div>';

         // Tambahkan barcode
        $barcode = new DNS1D();
        $barcode_image = $barcode->getBarcodePNG($nomor_wo, 'C128');
        $html .= '<div style="text-align: center;"><img src="data:image/png;base64,' . $barcode_image . '" alt="barcode" style="width: 150px; height: auto;"></div>';
        
        // Tambahkan nomor WO di bawah barcode
        $html .= '<div style="text-align: center;"><h5>' . $nomor_wo . '</h5></div>';

        // Tambahkan tabel detail Work Order
        $html .= '<table class="invoice-table">';
        $html .= '<thead>';
        $html .= '<tr>';
        $html .= '<th>No. Container</th>';
        $html .= '<th>Jenis Container</th>';
        $html .= '<th>Ukuran Container</th>';
        $html .= '<th>Kegiatan</th>';
        $html .= '<th>Tarif</th>';
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';

        $total_harga = 0; // Inisialisasi total harga

        foreach ($data_detail as $detail) {
            $html .= '<tr>';
            $html .= '<td>' . $detail->no_container . '</td>';
            $html .= '<td>' . $detail->jenis_container . '</td>';
            $html .= '<td>' . $detail->ukuran_container . '</td>';
            $html .= '<td>' . $detail->kegiatan . '</td>';
            $html .= '<td>' . $detail->tarif . '</td>';
            $html .= '</tr>';

            // Tambahkan tarif dari setiap detail ke total harga
            $total_harga += $detail->tarif;
        }

        $html .= '</tbody>';
        $html .= '<tfoot>';
        $html .= '<tr>';
        $html .= '<td colspan="4"><strong>Total Harga</strong></td>';
        $html .= '<td>' . $total_harga . '</td>';
        $html .= '</tr>';
        $html .= '</tfoot>';
        $html .= '</table>';

        // Tambahkan nama dan tanda tangan
        $html .= '<div class="signature">';
        $html .= '<div style="float: right;">Diperiksa oleh,</div>';
        $html .= '</div>';
        $html .= '<div style="clear: both;"></div>';
        $html .= '<div>';
        $html .= '<div style="float: right;">(Nama Pemeriksa)</div>';
        $html .= '</div>';
        $html .= '<div style="clear: both;"></div>';

        // Tambahkan konten HTML ke dalam dokumen
        $pdf->writeHTML($html, true, false, true, false, '');

        // Render PDF
        $pdf->Output('invoice_work_order.pdf', 'I');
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
