@extends('admin.master')
@section('title', Request::segment(2))

@section('breadcrumb')
    {{-- <button type="button" class="btn btn-default btn-sm backlink"><i class="fa fa-angle-double-left"
            aria-hidden="true"></i>
        Back </button> --}}
    <a href="{{ url('admin/trip') }}" class="btn btn-default btn-sm backlink"><i class="fa fa-list" aria-hidden="true"></i>
        Show List </a>
@endsection

@section('content')
    <form class="form-horizontal" role="form" id="tripData" method="post" enctype="multipart/form-data" novalidate>
        @csrf
        <section class="content">
            <div class="container-fluid">

                <div style="display: flex; align-items: center; width: 100%; gap: 15px;">
                    <div id="form-error" class="uk-alert-danger" uk-alert style="display:none; flex: 1; margin: 0;">
                        <a href class="uk-alert-close" uk-close></a>
                        <p id="form-error-message">Unable to submit your request. Please try again.</p>
                    </div>

                    <div id="publishing-action" style="margin-left: auto; float: none;">
                        <button type="submit" name="submit" class="btn btn-success" value="publish" id="publishBtn">
                            Publish
                        </button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <!-- Custom Tabs -->
                        <div class="card">
                            <div class="card-header d-flex p-0">
                                <!-- <h3 class="card-title p-3">Manage Trips</h3> -->
                                <ul class="nav nav-pills ml-auto p4 mb10 mt10 nav-custom">
                                    <li class="nav-item active"><a class="nav-link active" href="#tab_1"
                                            data-toggle="tab">GENERAL</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#tab_11" data-toggle="tab"> TRIP FACTS
                                        </a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="#tab_6" data-toggle="tab"> BANNER </a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="#tab_9" data-toggle="tab"> ITINERARY
                                        </a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="#tab_10" data-toggle="tab"> PACKAGES </a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="#tab_2" data-toggle="tab">MILESTONES</a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="#tab_3" data-toggle="tab"> HIGHLIGHTS
                                        </a></li>
                                    {{-- <li class="nav-item"><a class="nav-link" href="#tab_4" data-toggle="tab"> COST
                                            EXCLUDES</a></li> --}}
                                    <li class="nav-item"><a class="nav-link" href="#tab_5" data-toggle="tab"> TRAVEL PHOTOS
                                        </a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="#tab_7" data-toggle="tab"> DATES </a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="#tab_8" data-toggle="tab"> FAQ's </a>
                                    </li>
                                </ul>
                            </div><!-- /.card-header -->
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab_1">
                                        @include('admin.trips.create.create-general')
                                    </div>
                                    <div class="tab-pane" id="tab_2">
                                        @include('admin.trips.create.create-itinerary')
                                    </div>
                                    <div class="tab-pane" id="tab_10">
                                        @include('admin.trips.create.create-packages')
                                    </div>
                                    <div class="tab-pane" id="tab_3">
                                        @include('admin.trips.create.create-cost-includes')
                                    </div>
                                    {{-- <div class="tab-pane" id="tab_4">
                                        @include('admin.trips.create.create-cost-excludes')
                                    </div> --}}
                                    <div class="tab-pane" id="tab_5">
                                        @include('admin.trips.create.create-gear')
                                    </div>
                                    <div class="tab-pane" id="tab_6">
                                        @include('admin.trips.create.create-banner')
                                    </div>
                                    <div class="tab-pane" id="tab_7">
                                        @include('admin.trips.create.create-trip-schedule')
                                    </div>
                                    <div class="tab-pane" id="tab_8">
                                        @include('admin.trips.create.create-faqs')
                                    </div>
                                    <div class="tab-pane" id="tab_9">
                                        @include('admin.trips.create.create-multi-itinerary')
                                    </div>
                                    <div class="tab-pane" id="tab_11">
                                        @include('admin.trips.create.create-trip-facts')
                                    </div>
                                </div>
                                <!-- /.tab-content -->
                            </div><!-- /.card-body -->
                        </div>
                        <!-- ./card -->
                    </div>
                    <!-- /.col -->
                </div>
            </div>
        </section>

    </form>

@endsection
@section('scripts')
    <script type="text/javascript">
        /******** For Itinerary *******/
        jQuery(document).delegate('a.add-itinerary', 'click', function(e) {
            e.preventDefault();
            var content = jQuery('#row_additional .row'),
                size = jQuery('#row_body >.row').length + 1,
                element = null,
                element = content.clone();
            var newel = $('.input-form:last').clone();
            element.attr('id', 'rec-' + size);
            element.find('.delete-itinerary').attr('itinerary-data-id', size);
            element.appendTo('#row_body');
            element.find('.sn').html(size);
        });

        jQuery(document).delegate('button.delete-itinerary', 'click', function(e) {
            e.preventDefault();
            var makeConfirm = confirm("Are you sure You want to delete");
            if (makeConfirm == true) {
                var id = jQuery(this).attr('itinerary-data-id');
                var targetDiv = jQuery(this).attr('targetDiv');
                jQuery('#rec-' + id).remove();
                return true;
            } else {
                return false;
            }
        });
        /******** End For Itinerary *******/
        /******** For Schedule *******/
        jQuery(document).delegate('a.add-schedule', 'click', function(e) {
            e.preventDefault();
            var content = jQuery('#row_schedule_additional .row'),
                size = jQuery('#row_schedule_body >.row').length + 1,
                element = null,
                element = content.clone();
            element.attr('id', 'schedule-rec-' + size);
            element.find('.delete-schedule').attr('schedule-data-id', size);
            element.appendTo('#row_schedule_body');
            element.find('.sn').html(size);
        });

        jQuery(document).delegate('button.delete-schedule', 'click', function(e) {
            e.preventDefault();
            var makeConfirm = confirm("Are you sure You want to delete");
            if (makeConfirm == true) {
                var id = jQuery(this).attr('schedule-data-id');
                var targetDiv = jQuery(this).attr('targetDiv');
                jQuery('#schedule-rec-' + id).remove();
                return true;
            } else {
                return false;
            }
        });
        /******** End For Schedule *******/

        /******** For Gear *******/
        jQuery(document).delegate('a.add-gear', 'click', function(e) {
            e.preventDefault();
            var content = jQuery('#row_gear_additional .row'),
                size = jQuery('#row_gear_body >.row').length + 1,
                element = null,
                element = content.clone();
            element.attr('id', 'gear-rec-' + size);
            element.find('.delete-gear').attr('gear-data-id', size);
            element.appendTo('#row_gear_body');
            element.find('.sn').html(size);
        });

        jQuery(document).delegate('button.delete-gear', 'click', function(e) {
            e.preventDefault();
            var makeConfirm = confirm("Are you sure You want to delete");
            if (makeConfirm == true) {
                var id = jQuery(this).attr('gear-data-id');
                var targetDiv = jQuery(this).attr('targetDiv');
                jQuery('#gear-rec-' + id).remove();
                return true;
            } else {
                return false;
            }
        });
        /******** End For Gear *******/
        /******** For FAQs *******/
        jQuery(document).delegate('a.add-faq', 'click', function(e) {
            e.preventDefault();
            var content = jQuery('#row_faq_additional .row'),
                size = jQuery('#row_faq_body >.row').length + 1,
                element = null,
                element = content.clone();
            element.attr('id', 'faq-rec-' + size);
            element.find('.delete-faq').attr('faq-data-id', size);
            element.appendTo('#row_faq_body');
            element.find('.sn').html(size);
        });

        jQuery(document).delegate('button.delete-faq', 'click', function(e) {
            e.preventDefault();
            var makeConfirm = confirm("Are you sure You want to delete");
            if (makeConfirm == true) {
                var id = jQuery(this).attr('faq-data-id');
                var targetDiv = jQuery(this).attr('targetDiv');
                jQuery('#faq-rec-' + id).remove();
                //regnerate index number on table
                $('#row_body .row').each(function(index) {
                    $(this).find('span.sn').html(index + 1);
                });
                return true;
            } else {
                return false;
            }
        });
        /******** End For FAQs *******/

        /******** For Testimonial ***********/
        jQuery(document).delegate('a.add-testimonial', 'click', function(e) {
            e.preventDefault();
            var content = jQuery('#row_testimonial_additional .row'),
                size = jQuery('#row_testimonial_body >.row').length + 1,
                element = null,
                element = content.clone();
            element.attr('id', 'testimonial-rec-' + size);
            element.find('.delete-testimonial').attr('testimonial-data-id', size);
            element.appendTo('#row_testimonial_body');
            element.find('.sn').html(size);
        });

        jQuery(document).delegate('button.delete-testimonial', 'click', function(e) {
            e.preventDefault();
            var makeConfirm = confirm("Are you sure You want to delete");
            if (makeConfirm == true) {
                var id = jQuery(this).attr('testimonial-data-id');
                var targetDiv = jQuery(this).attr('targetDiv');
                jQuery('#testimonial-rec-' + id).remove();
                //regnerate index number on table
                $('#row_testimonial_body .row').each(function(index) {
                    $(this).find('span.sn').html(index + 1);
                });
                return true;
            } else {
                return false;
            }
        });
        /******** End For Testimonial *********/
        /******** For Info ***********/
        jQuery(document).delegate('a.add-info', 'click', function(e) {
            e.preventDefault();
            var content = jQuery('#row_info_additional .row'),
                size = jQuery('#row_info_body >.row').length + 1,
                element = null,
                element = content.clone();
            element.attr('id', 'info-rec-' + size);
            element.find('.delete-info').attr('info-data-id', size);
            element.appendTo('#row_info_body');
            element.find('.sn').html(size);
        });

        jQuery(document).delegate('button.delete-info', 'click', function(e) {
            e.preventDefault();
            var makeConfirm = confirm("Are you sure You want to delete");
            if (makeConfirm == true) {
                var id = jQuery(this).attr('info-data-id');
                var targetDiv = jQuery(this).attr('targetDiv');
                jQuery('#info-rec-' + id).remove();
                //regnerate index number on table
                $('#row_info_body .row').each(function(index) {
                    $(this).find('span.sn').html(index + 1);
                });
                return true;
            } else {
                return false;
            }
        });
        /******** End For Info *********/

        /* start of banner*/
        jQuery(document).delegate('a.add-banner', 'click', function(e) {
            e.preventDefault();
            var content = jQuery('#row_banner_additional .row'),
                size = jQuery('#row_banner_body >.row').length + 1,
                element = null,
                element = content.clone();
            element.attr('id', 'banner-rec-' + size);
            element.find('.delete-banner').attr('banner-data-id', size);
            element.appendTo('#row_banner_body');
            element.find('.sn').html(size);
        });

        jQuery(document).delegate('button.delete-banner', 'click', function(e) {
            e.preventDefault();
            var makeConfirm = confirm("Are you sure You want to delete");
            if (makeConfirm == true) {
                var id = jQuery(this).attr('banner-data-id');
                var targetDiv = jQuery(this).attr('targetDiv');
                jQuery('#banner-rec-' + id).remove();
                //regnerate index number on table
                $('#row_banner_body .row').each(function(index) {
                    $(this).find('span.sn').html(index + 1);
                });
                return true;
            } else {
                return false;
            }
        });


        function validateTripForm() {
            let form = document.getElementById('tripData');
            let invalidField = null;

            $(form).find(':input').each(function () {
                if (this.disabled || this.type === 'hidden' || !this.willValidate) return;

                if (!this.checkValidity()) {
                    invalidField = this;
                    return false;
                }
            });

            if (invalidField) {
                // Get the outermost/main tab instead of nested tab-pane
                let tabPane = $(invalidField).parents('.tab-pane').last();

                if (tabPane.length) {
                    $('a[href="#' + tabPane.attr('id') + '"]').tab('show');
                }

                setTimeout(function () {
                    invalidField.focus();
                    invalidField.reportValidity();
                    invalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 300);

                return false;
            }

            return true;
        }

        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $("#tripData").on('submit', function(e) {
                tinymce.triggerSave();
                e.preventDefault();

                if (!validateTripForm()) {
                    return false;
                }

                // Disable button on submit
                let btn = document.getElementById("publishBtn");
                btn.disabled = true;
                btn.innerHTML = "Publishing...";

                let url = "{{ route('trip.store') }}";
                let tripData = document.getElementById('tripData');
                let data = new FormData(tripData);
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    cache: false,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {},
                    success: function(data) {
                        // Hide previous error message
                        $('#form-error').hide();

                        if (data.status == 'success') {
                            document.getElementById("tripData").reset();
                            toastr.success(data.message);
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                            // alert("here");
                        }

                        // Re-enable if validation errors returned
                        if (data.errors) {
                            let firstErrorField = null;

                            $.each(data.errors, function(key, messages) {
                                let fieldName = key.replace(/\.\d+$/, '');
                                let field = Array.from(tripData.elements).find(el => {
                                    let name = el.name.replace(/\[\]$/, '').replace(/\[\d+\]$/, '');
                                    return name === fieldName;
                                });

                                if (!firstErrorField && field) {
                                    firstErrorField = field;
                                }

                                toastr.error(Array.isArray(messages) ? messages[0] : messages);
                            });

                            if (firstErrorField) {
                                let tabPane = $(firstErrorField).parents('.tab-pane').last();

                                if (tabPane.length) {
                                    $('a[href="#' + tabPane.attr('id') + '"]').tab('show');
                                }

                                setTimeout(function() {
                                    firstErrorField.focus();
                                    firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                }, 300);
                            }

                            btn.disabled = false;
                            btn.innerHTML = "Publish";
                        }
                    },
                    // error: function(xhr, status, error) {
                    //     // Re-enable on HTTP error
                    //     btn.disabled = false;
                    //     btn.innerHTML = "Publish";
                    //     var err = JSON.parse(xhr.responseText);
                    //     alert(err.Message);
                    // }

                    error: function(xhr, status, error) {
                        btn.disabled = false;
                        btn.innerHTML = "Publish";

                        $('#form-error-message').text(
                            'Unable to submit your request. Please try again.'
                        );

                        $('#form-error').show();
                    }
                });
            });


        });

        // ## //
        $(document).ready(function() {
            $('#trip_title').on('change', function() {
                var trip_title;
                trip_title = $('#trip_title').val();
                trip_title = trip_title.replace(/[^a-zA-Z0-9 ]+/g, "");
                trip_title = trip_title.replace(/\s+/g, "-");
                $('#uri').val(trip_title);
            });
        });

        // Go back link
        $('.backlink').click(function() {
            var url = '<?= url()->previous() ?>';
            window.location = url;
        });
    </script>
    <script>
        $(document).ready(function() {

            function showDestinationCategories(destinationId) {

                $('.destination-categories').hide();

                $('.destination_category').hide();

                // Clear previous activity selection
                $('input[name="dest_cat_id"]').prop('checked', false);

                if (destinationId) {
                    $('#categories-' + destinationId).show();
                    $('.destination_category').show();
                }
            }

            // On destination change
            $('.destination-radio').on('change', function() {
                showDestinationCategories($(this).val());
            });

            // Restore previously selected destination after validation error
            let selectedDestination = $('.destination-radio:checked').val();

            if (selectedDestination) {
                showDestinationCategories(selectedDestination);

                // Restore old activity selection
                $('input[name="dest_cat_id"][value="{{ old('dest_cat_id') }}"]').prop('checked', true);
            }
            

            function toggleTripActivities() {

                let selectedType = $('.onchange-select').val();

                $('.onchange').each(function () {

                    let section = $(this);
                    let isActive = section.hasClass(String(selectedType));

                    section.toggle(isActive);

                    section.find('input[type="radio"]').each(function () {

                        if (isActive) {
                            $(this).prop('disabled', false);
                            $(this).attr('name', 'activity[]');
                            $(this).prop('required', true);
                        } else {
                            $(this).prop('checked', false);
                            $(this).prop('required', false);
                            $(this).prop('disabled', true);
                            $(this).attr('name', 'inactive_activity[]');
                        }

                    });

                });

            }

            // When trip type changes
            $('.onchange-select').on('change', function () {
                toggleTripActivities();
            });

            // Initialize on page load
            toggleTripActivities();

        });
    </script>
    <script>
        let selectedActivity = null;
        $(document).on('click', '.activity-radio', function() {
            let currentRadio = this;

            if (selectedActivity === currentRadio) {
                // Clicking the already selected radio
                setTimeout(function() {
                    currentRadio.checked = false;
                }, 0);

                selectedActivity = null;
            } else {
                // Selecting another radio
                selectedActivity = currentRadio;
            }
        });
    </script>
@endsection
