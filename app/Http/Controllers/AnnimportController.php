<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Excel;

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
        $no_container = $request->input('no_container');
        $status_survey = $request->input('status_survey');

        $success = DB::table('ann_import')->insert([
            'no_container' => $no_container,
            'jenis_container' => $request->jenis_container,
            'ukuran_container' => $request->ukuran_container,
            'status_survey' => $status_survey,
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

                $urutan = 1;
                if (!empty($data)) {
                    foreach ($data[0] as $row) {
                        if ($urutan > 1) {
                            // dd($row);
                            DB::table('ann_import')->insert([
                                'no_container' => $row[0],
                                'jenis_container' => $row[1],
                                'ukuran_container' => $row[2],
                                'status_survey' => $row[3],
                                'set_time' => now(),
                            ]);
                        }
                        $urutan++;
                    }
                }
                return redirect()->route('annimport.index')->with('success', 'Data from Excel imported successfully.');
            } else {
                return redirect()->back()->with('error', 'Invalid file or file not found.');
            }
        } catch (\Exception $e) {
            // dd($e);
            return redirect()->back()->with('error', 'An error occurred while importing data from Excel.');
        }
    }

    public function updateStatus(Request $request)
    {
        // Validasi data yang dikirim dari form
        // $request->validate([
        //     'no_container' => 'required|exists:ann_import,no_container',
        //     'status_survey' => 'required|in:OPEN,CLOSE',
        // ]);

        // Melakukan update status survey menggunakan DB Builder
        // dd($request->no_container);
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
