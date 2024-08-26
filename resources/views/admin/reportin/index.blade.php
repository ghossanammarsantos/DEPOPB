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
                                    <h4 class="card-title text-white" id="basic-layout-form">Report Stock In</h4>
                                </div>
                                <div class="card-content">
                                    <div class="card-body p-1">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th>Ukuran Container</th>
                                                        <th>Jumlah Container</th>
                                                        <th>Jumlah TEUs</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($reportin as $data)
                                                        <tr>
                                                            <td>{{ $data->size_type }}</td>
                                                            <td>{{ $data->total }}</td>
                                                            <td>{{ $data->teus }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="basic-form-layouts">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header bg-gradient-directional-info pl-2 pt-1 pb-1">
                                    <h4 class="card-title text-white" id="basic-layout-form">Report Stock by Customer</h4>
                                </div>
                                <div class="card-content">
                                    <div class="card-body p-1">
                                        <div class="table-responsive">
                                        <table class="table table-hover table-bordered">
                                            <thead class="thead-dark">
                                            <tr align="center">
                                                <th rowspan="2">Nama Customer</th>
                                                <th colspan="2">Jumlah Container</th>
                                                <th rowspan="2">Jumlah TEUs</th>
                                            </tr>
                                            <tr>
                                                <th>20GP</th>
                                                <th>40HC</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($reportsCustomerTeus as $data)
                                                    <tr>
                                                        <td>{{ $data->consignee }}</td>
                                                        <td>{{ $data->jumlah_20gp }}</td>
                                                        <td>{{ $data->jumlah_40hc }}</td>
                                                        <td>{{ $data->teus }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        </div>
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
