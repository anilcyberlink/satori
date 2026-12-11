@extends('admin.master')
@section('title', 'Custom Trip Details')
@section('breadcrumb')
    <a href="{{ route('admin.trip.customize') }}" class="btn btn-default btn-sm">
        <i class="fa fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
    <div class="tray tray-center" style="min-height: 647px;">
        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Custom Trip Request Details</span>
            </div>

            <div class="panel-body ph20">
                <div class="mb20">
                    <strong>Submitted On:</strong>
                    {{ $customize->created_at ? $customize->created_at->format('d M Y, h:i A') : '-' }}
                </div>

                {{-- 1. Traveler Information --}}
                <div class=" mb20">
                    <div class="panel-heading">
                        <span class="panel-title">1. Traveler Information</span>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6 mb10">
                                <strong>Full Name:</strong> {{ $customize->full_name ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Email Address:</strong> {{ $customize->email ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Phone / WhatsApp:</strong> {{ $customize->phone ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Country of Residence:</strong> {{ $customize->country ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>IP Address:</strong> {{ $customize->ip_address ?: '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Destination and Trip Information --}}
                <div class="  mb20">
                    <div class="panel-heading">
                        <span class="panel-title">2. Destination & Trip Information</span>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6 mb10">
                                <strong>Destination:</strong> {{ $customize->destination ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Other Destination:</strong> {{ $customize->destination_other ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Trip Types:</strong>
                                {{ is_array($customize->trip_types) && count($customize->trip_types) ? implode(', ', $customize->trip_types) : '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Other Trip Type:</strong> {{ $customize->trip_type_other ?: '-' }}
                            </div>
                            <div class="col-md-12 mb10">
                                <strong>Specific Trip / Route / Place:</strong> {{ $customize->specific_place ?: '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. Travel Schedule --}}
                <div class="  mb20">
                    <div class="panel-heading">
                        <span class="panel-title">3. Travel Schedule</span>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6 mb10">
                                <strong>Travel Timing Option:</strong> {{ $customize->time_option ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Preferred Travel Month:</strong> {{ $customize->travel_month ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Arrival Date:</strong> {{ $customize->arrival_date ? $customize->arrival_date->format('d M Y') : '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Departure Date:</strong> {{ $customize->departure_date ? $customize->departure_date->format('d M Y') : '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Flexible Duration:</strong> {{ $customize->flexible_duration ?: '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. Travel Party and Travelers --}}
                <div class="  mb20">
                    <div class="panel-heading">
                        <span class="panel-title">4. Travel Party & Travelers</span>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6 mb10">
                                <strong>Traveling With:</strong> {{ $customize->travel_party ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Total Travelers:</strong> {{ $customize->traveler_count ?? '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Adults:</strong> {{ $customize->adults ?? '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Kids / Children:</strong> {{ $customize->kids ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 5. Experience and Travel Preferences --}}
                <div class="  mb20">
                    <div class="panel-heading">
                        <span class="panel-title">5. Experience & Travel Preferences</span>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6 mb10">
                                <strong>Experience Level:</strong> {{ $customize->experience ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Travel Style:</strong> {{ $customize->travel_style ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Travel Arrangement:</strong> {{ $customize->arrangement ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Travel Pace:</strong> {{ $customize->pace ?: '-' }}
                            </div>
                            <div class="col-md-6 mb10">
                                <strong>Accommodation:</strong> {{ $customize->accommodation ?: '-' }}
                            </div>
                            <div class="col-md-12 mb10">
                                <strong>What Matters to the Traveler:</strong>
                                {{ is_array($customize->matters) && count($customize->matters) ? implode(', ', $customize->matters) : '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 6. Additional Information --}}
                <div class="  mb20">
                    <div class="panel-heading">
                        <span class="panel-title">6. Additional Information</span>
                    </div>
                    <div class="panel-body">
                        <strong>Additional Notes / Special Requirements:</strong>
                        <p class="mt10" style="white-space: pre-wrap;">{{ $customize->additional_notes ?: '-' }}</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
