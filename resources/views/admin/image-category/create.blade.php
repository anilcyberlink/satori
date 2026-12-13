@extends('admin.master')
@section('title', 'Image Category')
@section('breadcrumb')
    <a href="{{ url('admin/imagecategory') }}" class="btn btn-primary btn-sm">List</a>
@endsection
@section('content')
    <form class="form-horizontal" role="form" action="{{ url('admin/imagecategory') }}" method="post" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="col-md-8">
            <div class="panel">
                <div class="panel-heading">
                    <span class="panel-title">Create Image Category</span>
                </div>
                <div class="panel-body">
                    <div class="form-group">
                        <label for="title" class="col-lg-3 control-label">Category Name</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="title" name="title" class="form-control" placeholder="Enter category name" required />
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="uri" class="col-lg-3 control-label">Uri</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="uri" name="uri" class="form-control" placeholder="Category URI" readonly required />
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="brief" class="col-lg-3 control-label">Brief</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <textarea id="brief" name="brief" class="form-control" rows="4" placeholder="Enter brief description"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="banner" class="col-lg-3 control-label">Banner</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="file" id="banner" name="banner" accept="image/*" />
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="banner_alt" class="col-lg-3 control-label">Banner Alt</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="banner_alt" name="banner_alt" class="form-control" placeholder="Enter banner alt text" />
                            </div>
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