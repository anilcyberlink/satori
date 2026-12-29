@extends('admin.master')
@section('title', 'Create Trip Review')
@section('breadcrumb')
    <a href="{{ route('trip-review') }}" class="btn btn-primary btn-sm">List</a>
@endsection
@section('content')
    <form class="form-horizontal" role="form" action="{{ route('post-trip-review') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="col-md-9">
            <div class="panel">
                <div class="panel-heading">
                    <span class="panel-title">Create Trip Review</span>
                </div>
                <div class="panel-body">
                    <!-- TRIP -->
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Select Trip <span class="text-danger">*</span></label>
                        <div class="col-lg-8">
                            <select class="form-control" name="trip_id" required>
                                <option value="" selected disabled>Please Select Trip</option>
                                @foreach ($trip as $value)
                                    <option value="{{ $value->id }}" {{ old('trip_id') == $value->id ? 'selected' : '' }}>
                                        {{ $value->trip_title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <!-- FULL NAME -->
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Full Name <span class="text-danger">*</span></label>
                        <div class="col-lg-8">
                            <input type="text" name="full_name" class="form-control" placeholder="Full Name" value="{{ old('full_name') }}" maxlength="255" required>
                        </div>
                    </div>
                    <!-- COUNTRY -->
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Country <span class="text-danger">*</span></label>
                        <div class="col-lg-8">
                            <input type="text" name="country" class="form-control" placeholder="Country" value="{{ old('country') }}" maxlength="100" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Review Type <span class="text-danger">*</span></label>
                        <div class="col-lg-8">
                            <label class="radio-inline">
                                <input type="radio" name="review_type" value="Google"
                                    {{ old('review_type', 'Google') == 'Google' ? 'checked' : '' }} required>
                                Google
                            </label>
                            <label class="radio-inline">
                                <input type="radio" name="review_type" value="Other"
                                    {{ old('review_type') == 'Other' ? 'checked' : '' }}>
                                Trip Advisor
                            </label>
                        </div>
                    </div>
                    <!-- EMAIL -->
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Email</label>
                        <div class="col-lg-8">
                            <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" maxlength="255">
                        </div>
                    </div>
                    <!-- CONTACT -->
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Contact</label>
                        <div class="col-lg-8">
                            <input type="text" name="contact" class="form-control" placeholder="Contact Number" value="{{ old('contact') }}" maxlength="50">
                        </div>
                    </div>
                    <!-- REVIEW TITLE -->
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Review Title <span class="text-danger">*</span></label>
                        <div class="col-lg-8">
                            <input type="text" name="title" class="form-control" placeholder="Review Title" value="{{ old('title') }}" maxlength="255" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Usefulness</label>
                        <div class="col-lg-8">
                            <input type="number" name="usefulness" class="form-control"
                                value="{{ old('usefulness', 0) }}" min="0">
                        </div>
                    </div>
                    <!-- RATING -->
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Rating <span class="text-danger">*</span></label>
                        <div class="col-lg-8">
                            <select name="rating" class="form-control" required>
                                <option value="" selected disabled>Select Rating</option>
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ $i == 1 ? 'Star' : 'Stars' }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <!-- MESSAGE -->
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Review Message <span class="text-danger">*</span></label>
                        <div class="col-lg-8">
                            <textarea class="form-control" name="message" rows="9" placeholder="Write the review..." required>{{ old('message') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- SIDEBAR -->
        <div class="col-md-3">
            <div class="admin-form">
                <!-- STATUS -->
                <div class="sid_bvijay mb10">
                    <div class="hd_show_con">
                        <div class="publice_edi">
                            Status: <a>Inactive</a>
                        </div>
                    </div>
                    <footer>
                        <div id="publishing-action">
                            <input type="submit" class="btn btn-primary btn-lg" value="Publish">
                        </div>
                        <div class="clearfix"></div>
                    </footer>
                    <div class="clearfix"></div>
                </div>
                <div class="sid_bvijay mb10">
                    <h4>Ordering</h4>
                    <label class="field text">
                        <input type="number" id="inputStandard" min="1" name="ordering" class="form-control" value="{{ $ordering }}" />
                    </label>
                </div>
                <!-- PROFILE IMAGE -->
                <div class="sid_bvijay mb10">
                    <h4>Profile Image</h4>
                    <div class="hd_show_con">
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                        <small>JPG, PNG or WEBP. Maximum 2MB.</small>
                    </div>
                </div>
                <!-- TRIP PHOTOS -->
                <div class="sid_bvijay mb10">
                    <h4>Trip Photos</h4>
                    <div class="hd_show_con">
                        <input type="file" id="trip_photos" accept="image/jpeg,image/png,image/webp">
                        <small>Upload up to 5 images, one at a time.</small>
                        <small id="trip_photos_error" class="text-danger" style="display:none;"></small>
                        <ul id="trip_photos_list" style="list-style:none; padding:0; margin:10px 0 0;"></ul>
                        <div class="mt10">
                            <strong id="trip_photos_count">0 / 5</strong>
                        </div>
                        <!-- ACTUAL INPUT -->
                        <input type="file" name="trip_photos[]" id="trip_photos_actual" multiple hidden>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <script>
        (function() {
            const MAX_FILES = 5;
            const MAX_SIZE = 2 * 1024 * 1024;
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            const picker = document.getElementById('trip_photos');
            const actualInput = document.getElementById('trip_photos_actual');
            const error = document.getElementById('trip_photos_error');
            const list = document.getElementById('trip_photos_list');
            const count = document.getElementById('trip_photos_count');

            let selectedFiles = [];

            function showError(message = '') {
                error.textContent = message;
                error.style.display = message ? 'block' : 'none';
            }

            function syncInput() {
                const dt = new DataTransfer();
                selectedFiles.forEach(file => dt.items.add(file));
                actualInput.files = dt.files;
            }

            function render() {
                list.innerHTML = '';

                selectedFiles.forEach((file, index) => {
                    const li = document.createElement('li');
                    li.style.cssText = 'display:flex; justify-content:space-between; align-items:center; gap:10px; padding:7px 10px; margin-bottom:5px; border:1px solid #ddd; border-radius:4px;';

                    const name = document.createElement('span');
                    name.textContent = file.name;
                    name.style.cssText = 'overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-size:13px;';

                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.textContent = '×';
                    remove.title = 'Remove image';
                    remove.style.cssText = 'border:0; background:none; color:#dc3545; font-size:22px; cursor:pointer;';

                    remove.addEventListener('click', function() {
                        selectedFiles.splice(index, 1);
                        syncInput();
                        render();
                        showError();
                    });

                    li.append(name, remove);
                    list.appendChild(li);
                });

                count.textContent = `${selectedFiles.length} / ${MAX_FILES}`;
            }

            picker.addEventListener('change', function() {
                const file = this.files[0];
                this.value = '';

                if (!file) return;

                showError();

                if (!allowedTypes.includes(file.type)) {
                    showError('Only JPG, PNG and WEBP images are allowed.');
                    return;
                }

                if (file.size > MAX_SIZE) {
                    showError('Each image must be smaller than 2MB.');
                    return;
                }

                if (selectedFiles.some(existing => existing.name === file.name && existing.size === file.size && existing.lastModified === file.lastModified)) {
                    showError('This image has already been selected.');
                    return;
                }

                if (selectedFiles.length >= MAX_FILES) {
                    showError('Maximum 5 images allowed.');
                    return;
                }

                selectedFiles.push(file);
                syncInput();
                render();
            });

            document.querySelector('form').addEventListener('reset', function() {
                selectedFiles = [];
                syncInput();
                render();
                showError();
            });
        })();
    </script>
@endsection
