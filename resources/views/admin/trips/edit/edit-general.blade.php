<div class="row">
    <div class="col-md-8">
        <!-- Input Fields -->
        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">New Trip</span>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="col-lg-12">
                        <div class="bs-component">
                            <input type="text" id="trip_title" name="trip_title" class="form-control"
                                value="{{ $data->trip_title }}" placeholder="Trip Title" required />
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="bs-component">
                            <input type="text" id="" name="uri" class="form-control"
                                value="{{ $data->uri }}" placeholder="Trip Uri" required />
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-lg-12">
                        <div class="bs-component">
                            <textarea type="text" id="sub_title" name="sub_title" class="form-control" placeholder="Sub Title">{{ $data->sub_title }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Facts</span>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="col-lg-6">
                        <div class="bs-component">
                            <label>Max Elevation (In meter)</label>
                            <input type="text" name="max_altitude" class="form-control" value="{{ old('max_altitude', $data->max_altitude) }}" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="bs-component">
                            <label>Duration (In Days)</label>
                            <input type="number" min="1" name="duration" class="form-control" value="{{ old('duration', $data->duration) }}" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="bs-component">
                            <label>Starts Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $data->start_date) }}" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="bs-component">
                            <label>Rating</label>
                            <input type="number" name="rating" class="form-control" value="{{ old('rating', $data->rating ?? 1) }}" min="1" max="5" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="bs-component">
                            <label>Confirmed Seats</label>
                            <input type="number" name="confirmed_seats" class="form-control" value="{{ old('confirmed_seats', $data->confirmed_seats) }}" min="0" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="bs-component">
                            <label>Remaining Seats</label>
                            <input type="number" name="remaining_seats" class="form-control" value="{{ old('remaining_seats', $data->remaining_seats) }}" min="0" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Pricing </span>
            </div>
            <div class="panel-body">

                <div class="col-lg-6">
                    <div class="bs-component">
                        <label>Starting Price</label>
                        <input type="text" name="starting_price" class="form-control"
                            value="{{ $data->starting_price }}" />
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bs-component">
                        <label>Price</label>
                        <input type="text" name="price" class="form-control" value="{{ $data->price }}" />
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="bs-component">
                        <label>Season</label>
                        <input type="text" name="best_season" class="form-control"
                            value="{{ $data->best_season }}" />
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="bs-component">
                        <label>Is Luxury Trip?</label>
                        <select class="form-control" name="video_status">
                            <option value="0" {{ $data->video_status == 0 ? 'selected' : '' }}>No</option>
                            <option value="1" {{ $data->video_status == 1 ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>
                </div>


            </div>
        </div>

        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Trip Content</span>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="col-lg-12">
                        <div class="bs-component">
                            <textarea class="my-editor form-control" name="trip_content" id="trip_content" placeholder="Trip Content"
                                rows="9">{{ $data->trip_content }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Trip Gears List</span>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="col-lg-12">
                        <div class="bs-component">
                            <textarea class="my-editor form-control" id="trip_highlight" name="trip_highlight" placeholder="Trip Gears List">{{ $data->trip_highlight }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Extra Information</span>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="col-lg-12">
                        <div class="bs-component">
                            <textarea class="my-editor form-control" name="trip_excerpt" rows="3" placeholder="Trip Excerpt">{{ $data->trip_excerpt }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Related Trips</span>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="col-lg-12">
                        <div class="bs-component">
                            <select class="form-control realted-trips" name="related_trips[]" multiple="multiple">
                                @if ($all_trips->count() > 0)
                                    @foreach ($all_trips as $row)
                                        @foreach ($data->relatedtrips as $_row)
                                            @if ($row->id == $_row->pivot->related_trip_id)
                                                <option value="{{ $row->id }}" selected> {{ $row->trip_title }}
                                                </option>
                                                @continue
                                            @endif
                                        @endforeach
                                        <option value="{{ $row->id }}">{{ $row->trip_title }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel">
            @include('admin.seo.seo-form', [
                'seo' => $data->seo ?? null,
            ])
        </div>
    </div>

    <div class="col-md-4">
        <div class="admin-form">

            <div class="sid_bvijay mb10">
                <h4> Destinations </h4>
                <div class="hd_show_con">
                    <div class="tab-content mb15">
                        <div id="tab1" class="tab-pane active">
                            @if ($destinations->count() > 0)
                                <ul class="ctgor">
                                    @foreach ($destinations as $row)
                                        <li>
                                            <label class="option">
                                                <input type="radio" name="destination_id"
                                                    value="{{ $row->id }}" class="destination-radio"
                                                    {{ old('destination_id', $data->destination_id) == $row->id ? 'checked' : '' }}
                                                    required>
                                                <span class="checkbox"></span> {{ $row->title }}
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="sid_bvijay mb10 destination_category" style="display: none;">
                <h4>Activities</h4>
                <div class="hd_show_con">
                    <div class="ctgor category-list1">
                        @foreach ($destinations as $destination)
                            <div class="destination-categories" id="categories-{{ $destination->id }}"
                                style="display: none;">

                                @foreach ($destination->categories as $category)
                                    <label class="option" style="display: block;">
                                        <input type="radio" class="activity-radio" name="dest_cat_id"
                                            value="{{ $category->id }}"
                                            {{ $data->dest_cat_id == $category->id ? 'checked' : '' }}>
                                        <span class="checkbox"></span>
                                        {{ $category->title }}
                                    </label>
                                @endforeach

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="sid_bvijay mb10">
                <h4> Trip Type </h4>
                <div class="hd_show_con">
                    <select class="form-control onchange-select" name="trip_type" required>
                        <option value="" disabled> Select Trip Type </option>
                        @if ($trip_type->count(0 > 0))
                            @foreach ($trip_type as $row)
                                @if ($row->id != 3)
                                    <option value="{{ $row->id }}"
                                        @if ($data->trip_type == $row->id) selected @endif>
                                        {{ $row->trip_type }}
                                    </option>
                                @else
                                    <option value="{{ $row->id }}"
                                        @if ($data->trip_type == $row->id) selected @endif>
                                        Tours
                                    </option>
                                @endif
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            {{-- Trip Types Start --}}
            <div class="sid_bvijay mb10 onchange 1">
                <h4> Trekking </h4>
                <div class="hd_show_con">
                    <div class=" has-feedback has-search">
                        <input class="category-search1 form-control" type="text" placeholder="Search..">
                        <span class="glyphicon glyphicon-search form-control-feedback"></span>
                    </div>
                    <div class="tab-content mb15">
                        <div id="tab1" class="tab-pane active">
                            @if ($trekking->count() > 0)
                                <ul class="ctgor category-list1">
                                    @foreach ($trekking as $row)
                                        <li>
                                            <label class="option">
                                                <input type="radio" name="activity[]" value="{{ $row->id }}"
                                                    {{ in_array($row->id, $checked_activities) ? 'checked' : '' }}
                                                    required>
                                                <span class="checkbox"></span> {{ $row->title }}
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="sid_bvijay mb10 onchange 2">
                <h4> Expedition </h4>
                <div class="hd_show_con">
                    <!--<div class=" has-feedback has-search">-->
                    <!--     <input class="category-search1 form-control" type="text" placeholder="Search.."> -->
                    <!--     <span class="glyphicon glyphicon-search form-control-feedback"></span>-->
                    <!--   </div>-->
                    <div class="tab-content mb15">
                        <div id="tab1" class="tab-pane active">
                            @if ($expeditions->count() > 0)
                                <ul class="">
                                    @foreach ($expeditions as $row)
                                        <li>
                                            <label class="option">
                                                <input type="radio" name="activity[]" value="{{ $row->id }}"
                                                    {{ in_array($row->id, $checked_activities) ? 'checked' : '' }}>
                                                <span class="checkbox"></span> {{ $row->title }}
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="sid_bvijay mb10 onchange 3">
                <h4> Tours </h4>
                <div class="hd_show_con">
                    <!--<div class=" has-feedback has-search">-->
                    <!--     <input class="category-search1 form-control" type="text" placeholder="Search.."> -->
                    <!--     <span class="glyphicon glyphicon-search form-control-feedback"></span>-->
                    <!--   </div>-->
                    <div class="tab-content mb15">
                        <div id="tab1" class="tab-pane active">
                            @if ($activity->count() > 0)
                                <ul class="">
                                    @foreach ($activity as $row)
                                        <li>
                                            <label class="option">
                                                <input type="radio" name="activity[]" value="{{ $row->id }}"
                                                    {{ in_array($row->id, $checked_activities) ? 'checked' : '' }}>
                                                <span class="checkbox"></span> {{ $row->title }}
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="sid_bvijay mb10 onchange 4">
                <h4> Packages </h4>
                <div class="hd_show_con">
                    <!--<div class=" has-feedback has-search">-->
                    <!--     <input class="category-search1 form-control" type="text" placeholder="Search.."> -->
                    <!--     <span class="glyphicon glyphicon-search form-control-feedback"></span>-->
                    <!--   </div>-->
                    <div class="tab-content mb15">
                        <div id="tab1" class="tab-pane active">
                            @if ($packages->count() > 0)
                                <ul class="">
                                    @foreach ($packages as $row)
                                        <li>
                                            <label class="option">
                                                <input type="radio" name="activity[]" value="{{ $row->id }}"
                                                    {{ in_array($row->id, $checked_activities) ? 'checked' : '' }}>
                                                <span class="checkbox"></span> {{ $row->title }}
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            {{-- Trip Types  End --}}

            <div class="sid_bvijay mb10">
                <h4> Trip Ordering </h4>
                <div class="hd_show_con">
                    <label class="field text">
                        <input type="number" name="ordering" class="form-control" placeholder="Ordering"
                            value="{{ $data->ordering }}" />
                    </label>
                </div>
            </div>

            {{-- <div class="sid_bvijay mb10">
                <h4> Trip Video </h4>
                <div class="hd_show_con">
                    <label class="field text">
                        <input type="text" name="trip_video" class="form-control" placeholder="YouTube Video ID"
                            value="{{ $data->trip_video }}" />
                    </label>
                    <label for="">www.youtube.com/watch?v=<strong>bFy6jTEHlzQ</strong></label>
                </div>
            </div> --}}

            <!-- trip Thumbnail -->
            <div class="sid_bvijay mb10">
                <h4> Thumbnail </h4>
                <div class="hd_show_con">
                    <div id="xedit" class="bs-component">
                        <label class="field prepend-icon append-button file mb20">
                            <span
                                class="button btn btn-primary">{{ $data->thumbnail ? 'Change' : 'Choose File' }}</span>
                            <input type="file" class="gui-file" name="thumbnail" id="file1"
                                onChange="document.getElementById('Thumbnail').value = this.value;">
                            <input type="text" class="gui-input" id="Thumbnail"
                                placeholder="Please select a photo">
                            <label class="field-icon">
                                <i class="fa fa-upload"></i>
                            </label>
                        </label>
                    </div>
                    @if ($data->thumbnail)
                        <div class="delete-fe-image thumb_id{{ $data->id }}">
                            <img src="{{ asset(env('PUBLIC_PATH') . 'uploads/thumbnails/' . $data->thumbnail) }}"
                                width="200px" />
                            <a href="#{{ $data->id }}" class="thumbdelete">X</a>
                        </div>
                    @endif
                    <small> (Width: 1500px Height: 1500px) </small>
                    <h4>Thumbnail Alt Text</h4>
                    <div class="hd_show_con">
                        <div id="xedit" class="bs-component">
                            <label class="field text">
                                <input type="text" name="thumbnail_alt" class="form-control" placeholder=""
                                    value="{{ $data->thumbnail_alt }}" />
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- trip map -->
            <div class="sid_bvijay mb10">
                <h4> Route Map </h4>
                <div class="hd_show_con">
                    <div class="bs-component">
                        <label class="field prepend-icon append-button file mb20">
                            <span
                                class="button btn btn-primary">{{ $data->trip_map ? 'Change' : 'Choose File' }}</span>
                            <input type="file" class="gui-file" name="trip_map" id="file2"
                                onChange="document.getElementById('trip_map').value = this.value;">
                            <input type="text" class="gui-input" id="trip_map"
                                placeholder="Please select a photo">
                            <label class="field-icon">
                                <i class="fa fa-upload"></i>
                            </label>
                        </label>
                    </div>
                    @if ($data->trip_map)
                        <div class="delete-fe-image map_id{{ $data->id }}">
                            <img src="{{ asset(env('PUBLIC_PATH') . 'uploads/original/' . $data->trip_map) }}"
                                width="200px" />
                            <a href="#{{ $data->id }}" class="mapdelete">X</a>
                        </div>
                    @endif
                    <small> (Width: 1500px Height: 1500px) </small>
                    <h4>Trip Map Alt Text</h4>
                    <div class="hd_show_con">
                        <div id="xedit" class="bs-component">
                            <label class="field text">
                                <input type="text" name="tripmap_alt" class="form-control" placeholder=""
                                    value="{{ $data->tripmap_alt }}" />
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- trip chart --}}
            {{-- <div class="sid_bvijay mb10">
                <h4> Altitude Chart </h4>
                <div class="hd_show_con">
                    <div class="bs-component">
                        <label class="field prepend-icon append-button file mb20">
                            <span
                                class="button btn btn-primary">{{ $data->trip_chart ? 'Change' : 'Choose File' }}</span>
                            <input type="file" class="gui-file" name="trip_chart" id="file2"
                                onChange="document.getElementById('trip_chart').value = this.value;">
                            <input type="text" class="gui-input" id="trip_chart"
                                placeholder="Please select a photo">
                            <label class="field-icon">
                                <i class="fa fa-upload"></i>
                            </label>
                        </label>
                    </div>
                    @if ($data->trip_chart)
                        <div class="delete-fe-image chart_id{{ $data->id }}">
                            <img src="{{ asset(env('PUBLIC_PATH') . 'uploads/original/' . $data->trip_chart) }}"
                                width="200px" />
                            <a href="#{{ $data->id }}" class="chartdelete">X</a>
                        </div>
                    @endif
                    <small> (Width: 1500px Height: 1500px) </small>
                </div>
            </div> --}}

            {{-- trip banner --}}
            <div class="sid_bvijay mb10">
                <h4> Trip Banner </h4>
                <div class="hd_show_con">
                    <div class="bs-component">
                        <label class="field prepend-icon append-button file mb20">
                            <span class="button btn btn-primary">{{ $data->banner ? 'Change' : 'Choose File' }}</span>
                            <input type="file" class="gui-file" name="banner" id="file3"
                                onChange="document.getElementById('banner').value = this.value;">
                            <input type="text" class="gui-input" id="banner"
                                placeholder="Please select a photo">
                            <label class="field-icon">
                                <i class="fa fa-upload"></i>
                            </label>
                        </label>
                    </div>
                    @if ($data->banner)
                        <div class="delete-fe-image banner_id{{ $data->id }}">
                            <img src="{{ asset(env('PUBLIC_PATH') . 'uploads/banners/' . $data->banner) }}"
                                width="200px" />
                            <a href="#{{ $data->id }}" class="bannerdelete">X</a>
                        </div>
                    @endif
                    <small> (Width: 1600px Height: 550px) </small>
                    <h4>Banner Alt Text</h4>
                    <div class="hd_show_con">
                        <div id="xedit" class="bs-component">
                            <label class="field text">
                                <input type="text" name="banner_alt" class="form-control" placeholder=""
                                    value="{{ $data->banner_alt }}" />
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <!-- trip PDF -->
            <div class="sid_bvijay mb10">
                <h4> Upload PDF </h4>
                <div class="hd_show_con">
                    <div id="xedit" class="bs-component">
                        <label class="field prepend-icon append-button file mb20">
                            <span
                                class="button btn btn-primary">{{ $data->trip_pdf ? 'Change' : 'Choose File' }}</span>
                            <input type="file" class="gui-file" name="upload_pdf" id="file1"
                                onChange="document.getElementById('upload_pdf').value = this.value;" accept=".pdf,application/pdf">
                            <input type="text" class="gui-input" id="upload_pdf"
                                placeholder="Please select a photo">
                            <label class="field-icon">
                                <i class="fa fa-upload"></i>
                            </label>
                        </label>
                    </div>
                    @if ($data->trip_pdf)
                        <div class="delete-fe-image pdf_id{{ $data->id }}">
                            <embed src="{{ asset(env('PUBLIC_PATH') . 'uploads/pdf/' . $data->trip_pdf) }}"
                                width="200px" />
                            <a href="#{{ $data->id }}" class="pdfdelete">X</a>
                        </div>
                    @endif
                    <small> (Less Than 2MB) </small>
                </div>

            </div>
        </div>
    </div>
</div>
