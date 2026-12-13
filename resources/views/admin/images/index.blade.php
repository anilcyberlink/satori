@extends('admin.master')
@section('title', 'Images')
@section('breadcrumb')
    <a href="{{ url('admin/images/create') }}" class="btn btn-primary btn-sm">Create</a>
@endsection
@section('content')
    <section class="table-layout animated fadeIn">
        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Images</span>
            </div>
            <div class="panel-body pn">
                <div class="table-responsive">
                    <table class="table admin-form table-striped dataTable" id="datatable3">
                        <thead>
                            <tr class="bg-light">
                                <th class="text-center">SN</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th class="text-center">Order</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $row)
                                <tr class="id{{ $row->id }}">
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td><strong>{{ ucfirst($row->title) }}</strong></td>
                                    <td>{{ $row->category->title ?? '-' }}</td>
                                    <td class="text-center">{{ $row->ordering }}</td>
                                    <td class="text-center">
                                        @if ($row->status == 1)
                                            <span class="label label-success">Active</span>
                                        @else
                                            <span class="label label-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="edit"><a href="{{ url('admin/images/' . $row->id . '/edit') }}">Edit</a></span>
                                        | <span class="trash">
                                            <form action="{{ url('admin/images/' . $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this image?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link" style="padding:0; border:0; background:none; color:inherit;">Delete</button>
                                            </form>
                                        </span>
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
    <script src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/extensions/TableTools/js/dataTables.tableTools.min.js') }}"></script>
    <script src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/extensions/ColReorder/js/dataTables.colReorder.min.js') }}"></script>
    <script src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/media/js/dataTables.bootstrap.js') }}"></script>
    <script type="text/javascript">
        $('document').ready(function () {
            $('#datatable3').dataTable({
                "aoColumnDefs": [{ 'bSortable': true, 'aTargets': [-1] }],
                "oLanguage": { "oPaginate": { "sPrevious": "Previous", "sNext": "Next" } },
                "iDisplayLength": 10,
                "aLengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                "sDom": '<"dt-panelmenu clearfix"Tfr>t<"dt-panelfooter clearfix"ip>',
                "oTableTools": { "sSwfPath": "{{ asset(env('PUBLIC_PATH')) }}vendor/plugins/datatables/extensions/TableTools/swf/copy_csv_xls_pdf.swf" }
            });
        });
    </script>
@endsection
