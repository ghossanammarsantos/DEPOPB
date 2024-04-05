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
                                    <h4 class="card-title text-white" id="basic-layout-form">Gate In</h4>
                                </div>
                                <div class="card-content">
                                    <div class="card-body p-1">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <button type="button" class="btn btn-dark btn-min-width mr-1 mb-1"
                                                    data-toggle="modal" data-target="#default"><i class="fa fa-plus"></i>
                                                    Add New</button>
                                            </div>
                                        </div>
                                        <!-- <button type="button" class="btn btn-info btn-min-width mr-1 mb-1">Add New</button> -->
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th>No. Container</th>
                                                        <th>Jenis Container</th>
                                                        <th>Ukuran Container</th>
                                                        <th>Waktu Gate In</th>
                                                        <th>PIC</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($gatein_list as $data)
                                                        <tr>
                                                            <td>{{ $data->no_container }}</td>
                                                            <td>{{ isset($data->jenis_container) ? $data->jenis_container : '-' }}
                                                            </td>
                                                            <td>{{ isset($data->ukuran_container) ? $data->ukuran_container : '-' }}
                                                            </td>
                                                            <td>{{ $data->gatein_time }}</td>
                                                            <td>{{ $data->pic_gatein }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <ul class="pagination pagination-separate pagination-curved firstLast2-links">
                                            <li class="page-item first disabled"><a href="#"
                                                    class="page-link bg-light">First</a></li>
                                            <li class="page-item prev disabled"><a href="#"
                                                    class="page-link bg-light">Prev</a></li>
                                            <li class="page-item active"><a href="#" class="page-link">1</a></li>
                                            <li class="page-item"><a href="#" class="page-link">2</a></li>
                                            <li class="page-item"><a href="#" class="page-link">3</a></li>
                                            <li class="page-item"><a href="#" class="page-link">4</a></li>
                                            <li class="page-item next"><a href="#" class="page-link">Next</a></li>
                                            <li class="page-item last"><a href="#" class="page-link">Last</a></li>
                                        </ul>
                                        <div class="modal fade text-left" id="default" tabindex="-1" role="dialog"
                                            aria-labelledby="myModalLabel1" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-dark" style="border-radius:0px;">
                                                        <h4 class="modal-title text-white" id="myModalLabel1">Add IN</h4>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                            <form id="addSurveyForm" method="post" action="{{ route('gatein.store') }}">
                                            @csrf
                                            <div class="form-group">
                                                <label for="noContainerSelect">Pilih No. Container</label>
                                                <select class="form-control" id="noContainerSelect" name="no_container">
                                                  <option value="">--- Pilih No Container ---</option>
                                                  @foreach ($ann_import as $data)
                                                      @if (!$gatein_list->contains('no_container', $data->no_container))
                                                          <option value="{{ $data->no_container }}">{{ $data->no_container }}</option>
                                                      @endif
                                                  @endforeach
                                              </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="noContainerSelect">PIC</label>
                                                <select class="form-control" id="noContainerSelect" name="pic_gatein">
                                                    <option value="">--- Pilih PIC ---</option>
                                                    <option value="Antonio">Antonio</option>
                                                    <option value="Bagaskara">Bagaskara</option>
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Modal -->
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
  </div>
@endsection
