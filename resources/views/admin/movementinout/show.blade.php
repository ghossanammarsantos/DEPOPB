@extends('admin.layouts.app', [
    'activePage' => 'Master',
])

@section('content')
<div class="container mt-4">
    <div class="row">
    <ul class="nav nav-tabs w-100 d-flex justify-content-center" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="gateintime-tab" data-toggle="tab" href="#gateintime" role="tab" aria-controls="gateintime" aria-selected="true">Gate In Time</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="surveyintime-tab" data-toggle="tab" href="#surveyintime" role="tab" aria-controls="surveyintime" aria-selected="false">Survey In Time & Photos</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="surveyouttime-tab" data-toggle="tab" href="#surveyouttime" role="tab" aria-controls="surveyouttime" aria-selected="false">Survey Out Time & Photos</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="gateouttime-tab" data-toggle="tab" href="#gateouttime" role="tab" aria-controls="gateouttime" aria-selected="false">Gate Out Time</a>
        </li>
    </ul>
    </div>
    
    <div class="tab-content" id="myTabContent">
        <!-- Gate In Time Tab -->
        <div class="tab-pane fade show active" id="gateintime" role="tabpanel" aria-labelledby="gateintime-tab">
            <div class="mt-3">
                <h5>Gate In Time</h5>
                <p>{{ $data->gatein_time ?? 'No data available' }}</p>
            </div>
        </div>
        <!-- Survey In Time & Photos Tab -->
        <div class="tab-pane fade" id="surveyintime" role="tabpanel" aria-labelledby="surveyintime-tab">
            <div class="mt-3">
                <h5>Survey In Time</h5>
                <p>{{ $data->surveyin_time ?? 'No data available' }}</p>
                <h5 class="mt-4">Survey In Photos</h5>
                <div class="row">
                    @if (!empty($surveyinPhotos))
                        @foreach ($surveyinPhotos as $photoGroup)
                            @foreach ($photoGroup as $key => $photo)
                                <div class="col-md-4 mb-4">
                                    <div class="card">
                                        <img src="{{ asset($photo) }}" class="card-img-top" alt="Survey In Photo" data-toggle="modal" data-target="#photoModalSurveyIn{{ $loop->parent->index }}_{{ $loop->index }}">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $key }}</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal -->
                                <div class="modal fade" id="photoModalSurveyIn{{ $loop->parent->index }}_{{ $loop->index }}" tabindex="-1" role="dialog" aria-labelledby="photoModalLabelSurveyIn{{ $loop->parent->index }}_{{ $loop->index }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="photoModalLabelSurveyIn{{ $loop->parent->index }}_{{ $loop->index }}">{{ $key }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <img src="{{ asset($photo) }}" class="img-fluid" alt="Survey In Photo">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    @else
                        <p>No photos available.</p>
                    @endif
                </div>
            </div>
        </div>
        <!-- Survey Out Time & Photos Tab -->
        <div class="tab-pane fade" id="surveyouttime" role="tabpanel" aria-labelledby="surveyouttime-tab">
            <div class="mt-3">
                <h5>Survey Out Time</h5>
                <p>{{ $data->surveyout_time ?? 'No data available' }}</p>
                <h5 class="mt-4">Survey Out Photos</h5>
                <div class="row">
                    @if (!empty($surveyoutPhotos))
                        @foreach ($surveyoutPhotos as $key => $photo)
                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <img src="{{ asset($photo) }}" class="card-img-top" alt="Survey Out Photo" data-toggle="modal" data-target="#photoModalSurveyOut{{ $loop->index }}">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $key }}</h5>
                                    </div>
                                </div>
                            </div>
                            <!-- Modal -->
                            <div class="modal fade" id="photoModalSurveyOut{{ $loop->index }}" tabindex="-1" role="dialog" aria-labelledby="photoModalLabelSurveyOut{{ $loop->index }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="photoModalLabelSurveyOut{{ $loop->index }}">{{ $key }}</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <img src="{{ asset($photo) }}" class="img-fluid" alt="Survey Out Photo">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p>No photos available.</p>
                    @endif
                </div>
            </div>
        </div>
        <!-- Gate Out Time Tab -->
        <div class="tab-pane fade" id="gateouttime" role="tabpanel" aria-labelledby="gateouttime-tab">
            <div class="mt-3">
                <h5>Gate Out Time</h5>
                <p>{{ $data->gateout_time ?? 'No data available' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
