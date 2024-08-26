@extends('admin.layouts.app', [
    'activePage' => 'Master',
])

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-body">
                <section id="basic-form-layouts">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header bg-gradient-directional-info pl-2 pt-1 pb-1">
                                    <h4 class="card-title text-white" id="basic-layout-form">Add New Survey Out</h4>
                                </div>
                                <div class="card-content">
                                    <div class="card-body p-1">
                                        <!-- Form untuk menambah surveyout -->
                                        <form id="addSurveyForm" enctype="multipart/form-data" method="post" action="{{ route('surveyout.store') }}">
                                            @csrf
                                            <div class="form-group">
                                                <label for="noContainerSelect">Pilih No. Container</label>
                                                <select class="form-control" id="noContainerSelect" name="no_container">
                                                    <option value="">--- Pilih No Container ---</option>
                                                    @foreach ($datasurveyout as $no_container)
                                                        <option value="{{ $no_container }}">{{ $no_container }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label for="nomor_payment">Nomor Payment</label>
                                                <input type="text" id="nomor_payment" class="form-control" placeholder="Masukkan nomor payment" name="nomor_payment">
                                            </div>
                                            
                                            <div class="form-group">
                                                <label for="statusRadio">Status Container Out</label><br>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="statusRadioAV" name="status_container" value="AV">
                                                    <label class="form-check-label" for="statusRadioAV">AV</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="statusRadioDM" name="status_container" value="DM">
                                                    <label class="form-check-label" for="statusRadioDM">DM</label>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label for="statusRadio">Grade Container Out</label><br>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="statusRadio" name="grade_container" value="A">
                                                    <label class="form-check-label" for="statusRadio">A</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="statusRadio2" name="grade_container" value="B">
                                                    <label class="form-check-label" for="statusRadio2">B</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="statusRadio2" name="grade_container" value="C">
                                                    <label class="form-check-label" for="statusRadio2">C</label>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="no_truck">Nomor Truck</label>
                                                <input type="text" id="no_truck" class="form-control" placeholder="Masukkan nomor truck" name="no_truck">
                                            </div>
                                            <div class="form-group">
                                                <label for="driver">Nama Driver</label>
                                                <input type="text" id="driver" class="form-control" placeholder="Masukkan nama driver" name="driver">
                                            </div>

                                            <div class="form-group">
                                                <label for="noContainerSelect">PIC Survey Out</label>
                                                <select class="form-control" id="noContainerSelect" name="pic_surveyout">
                                                    <option value="">--- Pilih PIC ---</option>
                                                    <option value="Alwi">Alwi</option>
                                                    <option value="Hasan">Hasan</option>
                                                    <option value="Jaka">Jaka</option>
                                                </select>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="photoFile1">Tampak Depan</label>
                                                        <input type="file" class="form-control-file" id="photoFile1" name="bukti_photo[Tampak_Depan]" multiple>
                                                        @error('bukti_photo')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="photoFile2">Tampak Samping Kanan</label>
                                                        <input type="file" class="form-control-file" id="photoFile2" name="bukti_photo[Tampak_Samping_Kanan]" multiple>
                                                        @error('bukti_photo')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="photoFile3">Tampak Samping Kiri</label>
                                                        <input type="file" class="form-control-file" id="photoFile3" name="bukti_photo[Tampak_Samping_Kiri]" multiple>
                                                        @error('bukti_photo')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="photoFile4">Tampak Belakang</label>
                                                        <input type="file" class="form-control-file" id="photoFile4" name="bukti_photo[Tampak_Belakang]" multiple>
                                                        @error('bukti_photo')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="photoFile5">Tampak Atas</label>
                                                        <input type="file" class="form-control-file" id="photoFile5" name="bukti_photo[Tampak_Atas]" multiple>
                                                        @error('bukti_photo')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="photoFile6">Tampak MNFC</label>
                                                        <input type="file" class="form-control-file" id="photoFile6" name="bukti_photo[Tampak_MNFC]" multiple>
                                                        @error('bukti_photo')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
