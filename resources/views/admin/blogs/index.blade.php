@extends('admin.master')
@section('title', 'Blogs')
@section('breadcrumb')
    <a href="{{ route('blogs.create') }}" class="btn btn-primary btn-sm">Create</a>
@endsection
@section('content')
    <section class="table-layout animated fadeIn">
        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Blogs</span>
            </div>
            <div class="panel-body pn">
                <div class="table-responsive">
                    <table class="table admin-form table-striped dataTable" id="datatable3"
                        style="width:100%; table-layout:fixed;">
                        <colgroup>
                            <col style="width:5%">
                            <col style="width:30%">
                            <col style="width:15%">
                            <col style="width:5%">
                            <col style="width:5%">
                            <col style="width:10%">
                            <col style="width:10%">
                        </colgroup>
                        <thead>
                            <tr class="bg-light">
                                <th class="text-center">SN</th>
                                <th>Blog Title</th>
                                <th>Writer/Type</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Order</th>
                                <th class="text-center">Show In Home?</th>
                                <th class="text-center">Featured?</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $row)
                                <tr class="id{{ $row->id }}">
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="post_title title_hi_sh">
                                        <strong>{{ ucfirst($row->title) }}</strong>
                                        <div class="row_actions">
                                            <span class="id">ID: {{ $row->id }} | </span>
                                            <span class="edit">
                                                <a href="{{ route('blogs.edit', $row->id) }}">Edit</a>
                                            </span>
                                            |
                                            <span class="trash">
                                                <form action="{{ route('blogs.destroy', $row->id) }}" method="POST"
                                                    style="display:inline;"
                                                    onsubmit="return confirm('Are you sure you want to delete this blog?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        style="border:0;background:none;padding:0;color:#dc3545;cursor:pointer;">Delete</button>
                                                </form>
                                            </span>
                                        </div>
                                    </td>
                                    <td>Writer: {{ $row->blog_writer ?? '-' }} <br> 
                                        Type: {{ $row->blogType->title ?? '-' }}</td>
                                    <td class="text-center">{{ $row->status == 1 ? 'Published' : 'Draft' }}</td>
                                    <td class="text-center">{{ $row->blog_order ?? '-' }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.inHome', $row->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" style="border:0;background:none;padding:0;">
                                                @if ($row->show_in_home == 1)
                                                    <i class="fa fa-check-circle fa-2x" style="color:#28a745;"></i>
                                                @else
                                                    <i class="fa fa-times-circle fa-2x" style="color:#f36f50;"></i>
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.blogfeatured', $row->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" style="border:0;background:none;padding:0;">
                                                @if ($row->is_featured == 1)
                                                    <i class="fa fa-check-circle fa-2x" style="color:#28a745;"></i>
                                                @else
                                                    <i class="fa fa-times-circle fa-2x" style="color:#f36f50;"></i>
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('libraries')
    <script src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/media/js/jquery.dataTables.js') }}"></script>
    <script
        src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/extensions/TableTools/js/dataTables.tableTools.min.js') }}">
    </script>
    <script
        src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/extensions/ColReorder/js/dataTables.colReorder.min.js') }}">
    </script>
    <script src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/media/js/dataTables.bootstrap.js') }}"></script>
    <script type="text/javascript">
        $('document').ready(function() {
            $('#datatable3').dataTable({
                "bAutoWidth": false,
                "aoColumnDefs": [{
                    'bSortable': true,
                    'aTargets': [-1]
                }],
                "oLanguage": {
                    "oPaginate": {
                        "sPrevious": "Previous",
                        "sNext": "Next"
                    }
                },
                "iDisplayLength": 10,
                "aLengthMenu": [
                    [5, 10, 25, 50, -1],
                    [5, 10, 25, 50, "All"]
                ],
                "sDom": '<"dt-panelmenu clearfix"Tfr>t<"dt-panelfooter clearfix"ip>',
                "oTableTools": {
                    "sSwfPath": "{{ asset(env('PUBLIC_PATH')) }}vendor/plugins/datatables/extensions/TableTools/swf/copy_csv_xls_pdf.swf"
                }
            });
        });
    </script>
@endsection
