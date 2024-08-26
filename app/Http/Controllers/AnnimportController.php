<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\InReportSITCImport;

class AnnimportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $annimport_list = DB::table('ann_import')->get();
        $container = DB::table('container')->get();

        return view('admin/annimport/index', compact(
            'annimport_list',
            'container'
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
        $customer_code = $request->input('customer_code');
        $no_container = $request->input('no_container');
        $no_bldo = $request->input('no_bldo');
        $size_type = $request->input('size_type');
        $ex_vessel = $request->input('ex_vessel');
        $consignee = $request->input('consignee');
        $remarks = $request->input('remarks');

        $success = DB::table('ann_import')->insert([
            'customer_code' => $customer_code,
            'no_container' => $no_container,
            'no_bldo' => $no_bldo,
            'size_type' => $size_type,
            'ex_vessel' => $ex_vessel,
            'consignee' => $consignee,
            'remarks' => $remarks,
            'status_survey' => "OPEN",
            'survey_time' => now(),
            'set_time' => now(),
        ]);

        if ($success) {
            return redirect()->route('annimport.index')->with('success', 'Data Announcement Import berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data Announcement Import');
        }
    }

    /**
     * Import data from Excel file.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function importExcel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'excel_file' => 'required|file|mimes:xlsx,xls',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $file = $request->file('excel_file');

            if ($file->isValid()) {
                $data = \Excel::toArray([], $file);

                if (!empty($data)) {
                    $urutan = 0;
                    foreach ($data[0] as $row) {
                        if ($urutan > 0) {
                            DB::table('ann_import')->insert([
                                'customer_code' => $row[0],
                                'no_container' => $row[1],
                                'no_bldo' => $row[2],
                                'size_type' => $row[3],
                                'ex_vessel' => $row[4],
                                'consignee' => $row[5],
                                'remarks' => $row[6],
                                'status_survey' => 'OPEN',
                                'set_time' => now(),
                            ]);
                        }
                        // dd($row[6]);
                        $urutan++;
                    }
                }

                return redirect()->route('annimport.index')->with('success', 'Data from Excel imported successfully.');
            } else {
                return redirect()->back()->with('error', 'Invalid file or file not found.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while importing data from Excel. ' . $e->getMessage());
        }
    }

   
    public function updateStatus(Request $request)
    {
        DB::table('ann_import')
            ->where('no_container', $request->no_container)
            ->update(['status_survey' => $request->status_survey]);

        // Redirect atau response sesuai kebutuhan aplikasi Anda
        return redirect()->route('annimport.index')->with('success', 'Status Survey berhasil diupdate');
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
