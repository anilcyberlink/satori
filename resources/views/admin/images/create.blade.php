
@extends('admin.master')
@section('title', 'Images')
@section('breadcrumb')
    <a href="{{ url('admin/images') }}" class="btn btn-primary btn-sm">List</a>
@endsection
@section('content')
    <form class="form-horizontal" role="form" action="{{ url('admin/images') }}" method="post" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="col-md-8">
            <div class="panel">
                <div class="panel-heading">
                    <span class="panel-title">Create Image</span>
                </div>
                <div class="panel-body">
                    <div class="form-group">
                        <label for="title" class="col-lg-3 control-label">Title</label>
                        <div class="col-lg-8">
                            <input type="text" id="title" name="title" class="form-control" placeholder="Enter title" value="{{ old('title') }}" required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="uri" class="col-lg-3 control-label">Uri</label>
                        <div class="col-lg-8">
                            <input type="text" id="uri" name="uri" class="form-control" placeholder="Image URI" value="{{ old('uri') }}" readonly required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="category_id" class="col-lg-3 control-label">Category</label>
                        <div class="col-lg-8">
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="" disabled hidden selected>Choose Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="brief" class="col-lg-3 control-label">Brief</label>
                        <div class="col-lg-8">
                            <textarea id="brief" name="brief" class="form-control" rows="4" placeholder="Enter brief">{{ old('brief') }}</textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="video_link" class="col-lg-3 control-label">Youtube ID</label>
                        <div class="col-lg-8">
                            <input type="text" id="video_link" name="video_link" class="form-control" placeholder="" value="{{ old('video_link') }}" />
                            <br />
                                https://youtu.be/<b>iwhpS4ozzz_7Zc</b>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image" class="col-lg-3 control-label">Image</label>
                        <div class="col-lg-8">
                            <input type="file" id="image" name="image" accept="image/*" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image_alt" class="col-lg-3 control-label">Image Alt</label>
                        <div class="col-lg-8">
                            <input type="text" id="image_alt" name="image_alt" class="form-control" placeholder="Enter image alt text" value="{{ old('image_alt') }}" />
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="panel">
                @include('admin.seo.seo-form', [
                    'seo' => $data->seo ?? null
                ])
            </div>
        </div>
        <div class="col-md-4">
            <div class="admin-form">
                <div class="sid_bvijay mb10">
                    <div class="hd_show_con">
                        <div class="publice_edi">
                            Status: <a href="avoid:javascript;" data-toggle="collapse" data-target="#publish_1">Active</a>
                        </div>
                    </div>
                    <footer>
                        <div id="publishing-action">
                            <input type="submit" class="btn btn-primary btn-lg" value="Publish" />
                        </div>
                        <div class="clearfix"></div>
                    </footer>
                    <div class="clearfix"></div>
                </div>
                <div class="sid_bvijay mb10">
                    <h4>Type</h4>
                    <label class="field text">
                        <select name="types" class="form-control" required>
                            <option value="" disabled hidden selected>Choose Type</option>
                            <option value="experience" {{ old('types') == 'experience' ? 'selected' : '' }}>Satori Experience</option>
                            <option value="diaries" {{ old('types') == 'diaries' ? 'selected' : '' }}>Summit Diaries</option>
                        </select>
                    </label>
                </div>
                <div class="sid_bvijay mb10">
                    <h4>Ordering</h4>
                    <label class="field text">
                        <input type="number" name="ordering" class="form-control" min="1" value="{{ $ordering }}" placeholder="Order" />
                    </label>
                </div>
            </div>
        </div>
    </form>
@endsection
@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#title').on('keyup', function() {
                var uri = $(this).val();
                uri = uri.replace(/[^a-zA-Z0-9 ]+/g, "");
                uri = uri.replace(/\s+/g, "-");
                $('#uri').val(uri.toLowerCase());
            });
        });
        $('.backlink').click(function() {
            var url = '<?= url()->previous() ?>';
            window.location = url;
        });
    </script>
@endsection
