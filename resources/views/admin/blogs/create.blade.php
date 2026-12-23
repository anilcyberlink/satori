@extends('admin.master')
@section('title', 'Create Blog')
@section('breadcrumb')
    <a href="{{ route('blogs.index') }}" class="btn btn-primary btn-sm">List</a>
@endsection
@section('content')
    <form class="form-horizontal" role="form" action="{{ route('blogs.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-9">
                <div class="panel">
                    <div class="panel-heading">
                        <span class="panel-title">Blog Information</span>
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Title</label>
                            <div class="col-lg-8">
                                <input type="text" id="title" name="title" class="form-control"
                                    value="{{ old('title') }}" placeholder="Enter blog title" required>
                                <input type="hidden" id="uri" name="uri" class="form-control" placeholder="" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Subtitle</label>
                            <div class="col-lg-8">
                                <input type="text" name="sub_title" class="form-control" value="{{ old('sub_title') }}"
                                    placeholder="Enter subtitle">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Associated Title</label>
                            <div class="col-lg-8">
                                <input type="text" name="associated_title" class="form-control"
                                    value="{{ old('associated_title') }}" placeholder="Enter associated title">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Brief</label>
                            <div class="col-lg-8">
                                <textarea name="brief" class="form-control" rows="4" placeholder="Short blog introduction">{{ old('brief') }}</textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-lg-3 control-label">Blog Writer</label>
                            <div class="col-lg-8">
                                <input type="text" name="blog_writer" class="form-control"
                                    value="{{ old('blog_writer') }}" placeholder="Author name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Blog Type</label>
                            <div class="col-lg-8">
                                <select name="blog_type" class="form-control" required>
                                    <option value="">Select Blog Type</option>
                                    @foreach ($type as $row)
                                        <option value="{{ $row->id }}" {{ old('blog_type') == $row->id ? 'selected' : '' }}>
                                            {{ $row->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Description</label>
                            <div class="col-lg-8">
                                <textarea name="description" class="form-control my-editor" rows="10">{{ old('description') }}</textarea>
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
            <div class="col-md-3">
                <div class="admin-form">
                    {{-- Publish Panel --}}
                    <div class="sid_bvijay mb10">
                        <div class="hd_show_con">
                            <div class="publice_edi">
                                Status:
                                <select name="status" class="form-control input-sm"
                                    style="display:inline-block;width:auto;margin-left:5px;">
                                    <option value="0" {{ old('status', 1) == 0 ? 'selected' : '' }}>Draft</option>
                                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Published</option>
                                </select>
                            </div>
                        </div>
                        <footer>
                            <div id="publishing-action">
                                <input type="submit" class="btn btn-primary btn-lg" value="Publish">
                            </div>
                            <div class="clearfix"></div>
                        </footer>
                    </div>
                    {{-- Publishing Options --}}
                    <div class="sid_bvijay mb10">
                        <h4>Blog Date</h4>
                        <label class="field text">
                            <input type="date" name="blog_date" class="form-control"
                                value="{{ old('blog_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}">
                        </label>
                    </div>
                    <div class="sid_bvijay mb10">
                        <h4>Blog Order</h4>
                        <label class="field text">
                            <input type="number" min="1" name="blog_order" class="form-control"
                                placeholder="Blog Order" value="{{ $ordering }}" />
                        </label>
                    </div>
                    {{-- Banner Image --}}
                    <div class="sid_bvijay mb10">
                        <div class="hd_show_con">
                            <h4>Banner Image</h4>
                            <input type="file" name="banner" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Recommended: Wide landscape image.</small>
                        </div>
                    </div>
                    {{-- Thumbnail Image --}}
                    <div class="sid_bvijay mb10">
                        <div class="hd_show_con">
                            <h4>Thumbnail Image</h4>
                            <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Used for blog listing and cards.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#title').on('keyup change', function() {
                let title = $(this).val();
                let uri = title.toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                $('#uri').val(uri);
            });
        });
    </script>
@endsection
