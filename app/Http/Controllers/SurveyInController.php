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

class SurveyInController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $survey_list = DB::table('surveyin')->get();
        $tarif_list = DB::table('tarif_depo')->get();
        $gate_in = DB::table('gate_in')->get();
        return view('admin.surveyin.index', compact('survey_list', 'tarif_list', 'gate_in'));

        // return view('admin.survey.index', compact('surveydetail_list'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $survey_list = DB::table('surveyin')->get();
        $tarif_list = DB::table('tarif_depo')->get();
        $tarif_lolo_list = DB::table('tarif_depo')
        ->where('grup', 'LOLO')
        ->get();
        
        $tarif_wash_list = DB::table('tarif_depo')
        ->where('grup', 'WASH')
        ->get();

        $tarif_storage_list = DB::table('tarif_depo')
        ->where('grup', 'STORAGE')
        ->get();

        $component = DB::table('cedex')
        ->where('grup', 'Component')
        ->get();

        $damage = DB::table('cedex')
        ->where('grup', 'Damage')
        ->get();

        $repair = DB::table('cedex')
        ->where('grup', 'Repair')
        ->get();
        // Ambil semua nomor kontainer yang sudah dipilih
        $selected_containers = DB::table('surveyin')->pluck('no_container')->toArray();

        $gate_in = DB::table('ann_import')
        ->where('status_survey', 'OPEN')
        ->where('status_gate', 'IN')
        ->whereNotIn('no_container', $selected_containers)
        ->get();
        
        $blocks = DB::table('yard')->select('block')->distinct()->get();
        $maxSlot = DB::table('yard')->max('slot');
        $maxRow = DB::table('yard')->max('row2');
        // Ambil tier yang sudah terisi untuk setiap kombinasi blok, slot, dan row
        $occupiedTiers = DB::table('yard')
            ->select('block', 'slot', 'row2', DB::raw('MAX(tier) as max_tier'))
            ->groupBy('block', 'slot', 'row2')
            ->get()
            ->keyBy(function ($item) {
                return $item->block . '_' . $item->slot . '_' . $item->row2;
            });

        // Ambil slot yang sudah terisi
        $occupiedSlots = DB::table('surveyin')
            ->select('block', 'slot')
            ->distinct()
            ->get()
            ->keyBy(function ($item) {
                return $item->block . '_' . $item->slot;
            });

        // Ambil row yang sudah terisi
        $occupiedRows = DB::table('surveyin')
            ->select('block', 'slot', 'row2')
            ->distinct()
            ->get()
            ->keyBy(function ($item) {
                return $item->block . '_' . $item->slot . '_' . $item->row2;
            });

        // Ambil tier yang sudah terisi
        $occupiedTiers = DB::table('surveyin')
            ->select('block', 'slot', 'row2', 'tier')
            ->distinct()
            ->get()
            ->keyBy(function ($item) {
                return $item->block . '_' . $item->slot . '_' . $item->row2 . '_' . $item->tier;
            });

        return view('admin.surveyin.create', compact(
            'survey_list',
            'tarif_list', 
            'tarif_lolo_list', 
            'tarif_wash_list', 
            'tarif_storage_list', 
            'gate_in',
            'component',
            'damage',
            'repair',
            'blocks',
            'maxSlot',
            'maxRow',
            'occupiedTiers',
            'occupiedSlots',
            'occupiedRows' 
        ));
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
        $status_survey = $request->input('status_survey');
        $set_time = Carbon::now()->setTimezone('Asia/Jakarta');

        $surveySuccess = DB::table('survey')->insert([
            'no_container' => $request->input('no_container'),
            'consignee' => $request->input('consignee'),
            'ukuran_container' => $request->input('ukuran_container'),
            'no_bldo' => $request->input('no_bldo'),
            'no_truck' => $request->input('no_truck'),
            'driver' => $request->input('driver'),
            'status_survey' => $status_survey,
            'set_time' => $set_time,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        if ($surveySuccess) {
            // Update status kontainer di ann_import menjadi CLOSE
            DB::table('ann_import')
                ->where('no_container', $no_container)
                ->update(['status_survey' => 'CLOSE']);
            
            return redirect()->route('annimport.index')->with('success', 'Data Survey berhasil ditambahkan dan status kontainer diperbarui');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data Survey');
        }
    }

    

    public function store_detail(Request $request)
    {
        $data_survey = DB::table('surveyin')->orderBy('survey_time', 'desc')->first();

        $last_sequence = 1;
        if ($data_survey && $data_survey->survey_time) {
            $last_sequence = intval(substr($data_survey->kode_survey, -3)) + 1;
        }

        $generate_kode = date('ymd') . sprintf('%03d', $last_sequence);
        $kode_survey = 'EIRI-' . $generate_kode;

        // Generate nomor eor in
        $data_eor = DB::table('eor')->orderBy('survey_time', 'desc')->first();

        $last_sequence = 1;
        if ($data_eor && $data_eor->survey_time) {
            $last_sequence = intval(substr($data_eor->eor_code, -3)) + 1;
        }

        $generate_kode = date('ymd') . sprintf('%03d', $last_sequence);
        $eor_code = 'EOR-' . $generate_kode;

        $no_container = $request->input('no_container');
        $data_container = DB::table('gate_in')
        ->join('ann_import', 'gate_in.no_container', '=', 'ann_import.no_container')
        ->selectRaw('ROWIDTOCHAR(gate_in.rowid) as "rowid", gate_in.no_container, gate_in.jenis_container, gate_in.size_type, ann_import.no_bldo, gate_in.gatein_time, gate_in.pic_gatein')
        ->where('gate_in.no_container', $no_container)
        ->first();
        
        // Pengecekan apakah data_container ditemukan
        if (!$data_container) {
            return redirect()->back()->with('error', 'Data container tidak ditemukan');
        }

        $jenis_container = $data_container->jenis_container;
        $size_type = $data_container->size_type;
        $gatein_time = $data_container->gatein_time;
        $pic_gatein = $data_container->pic_gatein;
        $no_bldo = $data_container->no_bldo;
        $status_container = $request->input('status_container');
        $grade_container = $request->input('grade_container');
        $kegiatan1 = $request->input('kegiatan1') ?? [];
        $kegiatan2 = $request->input('kegiatan2') ?? [];
        $kegiatan3 = $request->input('kegiatan3') ?? [];
        $kegiatan = array_merge($kegiatan1, $kegiatan2, $kegiatan3);
        $kegiatanString = implode(', ', $kegiatan);
        $pic = $request->input('pic'); 
        $survey_time = Carbon::now()->setTimezone('Asia/Jakarta');
            // Additional data for yard monitoring
        $block = $request->input('block');
        $slot = $request->input('slot');
        $row = $request->input('row2');
        $tier = $request->input('tier');

        $bukti_photo_paths = [];

        // Proses penyimpanan file
        if ($request->hasFile('bukti_photo')) {
            foreach ($request->file('bukti_photo') as $key => $value) {
                $randomName =  Str::random(40) . '.' . $value->getClientOriginalExtension();
                $destinationPath = public_path('surveyin_photo');
                $value->move($destinationPath, $randomName);
                $filePath = 'surveyin_photo/' . $randomName;
                array_push($bukti_photo_paths, [$key => $filePath]);
            }
        }

        $success = DB::table('surveyin')->insert([
            'kode_survey' => $kode_survey,
            'no_container' => $no_container,
            'jenis_container' => $jenis_container,
            'size_type' => $size_type,
            'gatein_time' => $gatein_time,
            'pic_gatein' => $pic_gatein,
            'status_wo' => 'OPEN',
            'status_container' => $status_container,
            'grade_container' => $grade_container,
            'no_bldo' => $no_bldo,
            'no_truck' => $request->input('no_truck'),
            'driver' => $request->input('driver'),
            'kegiatan' => $kegiatanString,
            'survey_time' => $survey_time,
            'pic' => $pic,
            'bukti_photo' => json_encode($bukti_photo_paths),
            'block' => $block,
            'slot' => $slot,
            'row2' => $row,
            'tier' => $tier 
        ]);

        if ($success) {
            $data_survey = DB::table('surveyin')
                ->where('kode_survey', $kode_survey)
                ->first();
            
            $survey_time = Carbon::now()->setTimezone('Asia/Jakarta');
            DB::table('ann_import')
                ->where('no_container', $no_container)
                ->update(['status_survey' => 'CLOSE',
                            'survey_time' => $survey_time,
            ]);

            if (is_array($request->status)) {
                foreach ($request->status as $row) {
                    DB::table('survey_detail')->insert([
                        'kode_survey' => $kode_survey,
                        'keadaan' => $row,
                        'set_time' => now(),
                        'no_container' => $no_container,
                    ]);
                }
            }
            
            if ($status_container == 'DM') {
                $this->insertIntoEorTable($data_container, $request, $eor_code, $kode_survey);
                $this->insertIntoEorDetailTable($data_container, $request, $eor_code, $kode_survey);
            }

            return redirect()->route('surveyin.index')->with('success', 'Data Survey berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data Survey');
        }               
    }

    private function insertIntoEorTable($data_container, $request, $eor_code, $kode_survey)
    {
        DB::table('eor')->insert([
            'eor_code' => $eor_code,
            'kode_survey' => $kode_survey,
            'no_container' => $data_container->no_container,
            'size_type' => $data_container->size_type,
            'gatein_time' => $data_container->gatein_time,
            'pic_gatein' => $data_container->pic_gatein,
            'no_bldo' => $request->input('no_bldo'),
            'vessel' => $request->input('vessel'),
            'voyage' => $request->input('voyage'),
            'shipper' => $request->input('shipper'),
            'estimate_date' => Carbon::parse($request->input('estimate_date'))->format('Y-m-d H:i:s'),
            'survey_time' => Carbon::now()->setTimezone('Asia/Jakarta'),
            'pic_survey' => $request->input('pic'),
        ]);
    }

    private function insertIntoEorDetailTable($data_container, $request, $eor_code, $kode_survey)
    {
        // Ambil nilai dari request
        $material_cost = $request->input('material_cost');
        $labour_cost = $request->input('labour_cost');
        $qty = $request->input('qty');

        // Hitung total_cost
        $total_cost = ($material_cost + $labour_cost) * $qty;

        // Insert ke tabel eor_detail
        DB::table('eor_detail')->insert([
            'eor_code' => $eor_code,
            'kode_survey' => $kode_survey,
            'no_container' => $data_container->no_container,
            'component' => $request->input('component'),
            'location' => $request->input('location'),
            'damage' => $request->input('damage'),
            'repair' => $request->input('repair'),
            'size_repair' => $request->input('size_repair'),
            'qty' => $qty,
            'manhour' => $request->input('manhour'),
            'wh' => $request->input('wh'),
            'labour_cost' => $labour_cost,
            'material_cost' => $material_cost,
            'total_cost' => $total_cost,
        ]);
    }

    /**
     * Import data from Excel file.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function cetak_eir($kode_survey)
    {

        // Ambil data detail surveyin dengan join ke ann_import untuk mendapatkan ex_vessel dan code_customer
        $survey = DB::table('surveyin')
        ->join('ann_import', 'surveyin.no_container', '=', 'ann_import.no_container')
        ->select('surveyin.*', 'ann_import.ex_vessel', 'ann_import.customer_code')
        ->where('surveyin.kode_survey', $kode_survey)
        ->first();
        $barcodeeirin = $this->generateBarcodeHTML($survey->kode_survey);
        // Mengirimkan data ke tampilan blade 'cetak_sj'
        return view('admin.surveyin.cetak_eir', compact('survey'));
        // echo json_encode($primover);
    }
    
    private function generateBarcodeHTML($kode_survey)
    {
        $barcodeHTML = '<barcode code="' . $kode_survey . '" type="C128" />';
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
