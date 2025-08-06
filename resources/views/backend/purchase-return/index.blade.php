<x-backend.layouts.admin-master title="Purchase Return Manage">

    @push('styles')
    <link href="{{ asset('backend') }}/assets/vendors/DataTables/datatables.min.css" rel="stylesheet" />
    <style>
        .dropdown-menu>li>a,
        .dropdown-item {
            width: 80% !important;
        }
    </style>
    @endpush

    <div class="page-content fade-in-up">
        <div class="ibox">
            <div class="ibox-head d-flex justify-content-between align-items-center">
                <div class="ibox-title">Purchase Return List</div>
                <a href="{{ route('admin.purchase-returns.create') }}" class="btn btn-info">Create New</a>
            </div>
            <div class="ibox-body">
                @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif

                <table class="table table-striped table-bordered table-hover" id="return-table">
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>Invoice No</th>
                            <th>Supplier</th>
                            <th>Total Amount</th>
                            <th>Return Date</th>
                            <th>Note</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($show_data as $return)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $return->purchase->invoice_no }}</td>
                                <td>{{ $return->supplier->name ?? 'N/A' }}</td>
                                <td>{{ $return->total_amount }}</td>
                                {{-- <td>{{ $return->return_date->format('d M Y') }}</td> --}}
                                <td>{{ $return->return_date }}</td>
                                <td>{{ Str::limit($return->note, 40) }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-primary dropdown-toggle" data-toggle="dropdown"><i class="fa fa-cogs"></i> Actions</button>
                                        <ul class="dropdown-menu">
                                            {{-- <li><a class="dropdown-item" href="{{ route('admin.purchase-returns.show', $return->id) }}">View</a></li>
                                            <li><a class="dropdown-item" href="{{ route('admin.purchase-returns.edit', $return->id) }}">Edit</a></li> --}}
                                            <li>
                                                <form action="{{ route('admin.purchase-returns.destroy', $return->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="dropdown-item" type="submit">Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-danger">No data found!</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('backend') }}/assets/vendors/DataTables/datatables.min.js"></script>
        <script>
            $(function () {
                $('#return-table').DataTable({
                    pageLength: 10
                });
            });
        </script>
    @endpush

</x-backend.layouts.admin-master>
