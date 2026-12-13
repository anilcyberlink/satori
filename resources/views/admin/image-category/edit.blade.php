@extends('admin.master')
@section('title', 'Image Category')
@section('breadcrumb')
    <a href="{{ url('admin/imagecategory') }}" class="btn btn-primary btn-sm">List</a>
@endsection
@section('content')
    <form class="form-horizontal" role="form" action="{{ url('admin/imagecategory/' . $data->id) }}" method="post"
        enctype="multipart/form-data">
        {{ csrf_field() }}
        {{ method_field('PUT') }}
        <div class="col-md-8">
            <div class="panel">
                <div class="panel-heading">
                    <span class="panel-title">Edit Image Category</span>
                </div>
                <div class="panel-body">
                    <div class="form-group">
                        <label for="title" class="col-lg-3 control-label">Category Name</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="title" name="title" class="form-control"
                                    value="{{ old('title', $data->title) }}" placeholder="Enter category name" required />
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="uri" class="col-lg-3 control-label">Uri</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="uri" name="uri" class="form-control"
                                    value="{{ old('uri', $data->uri) }}" placeholder="Category URI" readonly required />
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="brief" class="col-lg-3 control-label">Brief</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <textarea id="brief" name="brief" class="form-control" rows="4" placeholder="Enter brief description">{{ old('brief', $data->brief) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="banner" class="col-lg-3 control-label">Banner</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="file" id="banner" name="banner" accept="image/*" />
                                @if ($data->banner)
                                    <div id="banner-preview"
                                        style="position:relative; display:inline-block; margin-top:10px;">
                                        <img src="{{ asset('uploads/images/' . $data->banner) }}"
                                            alt="{{ $data->banner_alt }}"
                                            style="width:150px; height:90px; object-fit:cover;">
                                        <button type="button" id="remove-banner" data-id="{{ $data->id }}"
                                            style="position:absolute; top:-8px; right:-8px; background:#dc3545; color:#fff; border:none; border-radius:50%; width:24px; height:24px; line-height:20px; font-size:16px; cursor:pointer; padding:0;">&times;</button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="banner_alt" class="col-lg-3 control-label">Banner Alt</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="banner_alt" name="banner_alt" class="form-control"
                                    value="{{ old('banner_alt', $data->banner_alt) }}"
                                    placeholder="Enter banner alt text" />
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
                    <div class="hd_show_con">
                        <div class="publice_edi">
                            Status:
                            <select name="status" class="form-control">
                                <option value="1" {{ old('status', $data->status) == 1 ? 'selected' : '' }}>Active
                                </option>
                                <option value="0" {{ old('status', $data->status) == 0 ? 'selected' : '' }}>Inactive
                                </option>
                            </select>
                        </div>
                    </div>
                    <footer>
                        <div id="publishing-action">
                            <input type="submit" class="btn btn-primary btn-lg" value="Update" />
                        </div>
                        <div class="clearfix"></div>
                    </footer>
                    <div class="clearfix"></div>
                </div>
                <div class="sid_bvijay mb10">
                    <h4>Ordering</h4>
                    <label class="field text">
                        <input type="number" name="ordering" class="form-control" min="1"
                            value="{{ old('ordering', $data->ordering) }}" placeholder="Order" />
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

        $('#remove-banner').on('click', function() {
            if (!confirm('Are you sure you want to delete this banner?')) {
                return;
            }
            var button = $(this);
            var id = button.data('id');
            $.ajax({
                type: 'DELETE',
                url: "{{ url('admin/imagecategory') }}/" + id + "/banner",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        $('#banner-preview').remove();
                        $('#banner').val('');
                    } else {
                        alert('Unable to delete banner!');
                    }
                },
                error: function() {
                    alert('Error occurred while deleting banner!');
                }
            });
        });
    </script>
@endsection
