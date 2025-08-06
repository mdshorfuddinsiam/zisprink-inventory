<x-backend.layouts.admin-master title="Purchase Manage">

    @push('styles')
        <link href="{{ asset('backend/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
    @endpush

    <div class="page-content fade-in-up">
        <div class="ibox">
            <div class="ibox-head d-flex justify-content-between align-items-center">
                <div class="ibox-title">Purchase Manage</div>
                <a href="{{ route('admin.purchases.create') }}" class="btn btn-sm btn-primary"><i class="fa fa-plus"></i> Add New</a>
            </div>

            <div class="ibox-body">
                @if(session()->has('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped" id="example-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Invoice No</th>
                                <th>Supplier</th>
                                <th>Date</th>
                                <th>Total Amount</th>
                                {{-- <th>Paid</th>
                                <th>Due</th> --}}
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($show_data as $purchase)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $purchase->invoice_no }}</td>
                                    <td>{{ $purchase->supplier->name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M, Y') }}</td>
                                    <td>{{ number_format($purchase->total_amount, 2) }}</td>
                                    {{-- <td>{{ number_format($purchase->paid_amount, 2) }}</td>
                                    <td>{{ number_format($purchase->due_amount, 2) }}</td> --}}
                                    <td>
                                        @if($purchase->status)
                                            {{-- <span class="badge badge-success">Completed</span> --}}
                                            <span class="badge badge-success">Paid</span>
                                        @else
                                            {{-- <span class="badge badge-warning">Pending</span> --}}
                                            <span class="badge badge-warning">Unpaid</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown">
                                                Actions
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                {{-- <a href="{{ route('admin.purchases.show', $purchase->id) }}" class="dropdown-item">
                                                    <i class="fa fa-eye"></i> View
                                                </a>
                                                <a href="{{ route('admin.purchases.edit', $purchase->id) }}" class="dropdown-item">
                                                    <i class="fa fa-pencil"></i> Edit
                                                </a> --}}
                                                <form action="{{ route('admin.purchases.destroy', $purchase->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="dropdown-item" type="submit">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center">No purchase records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('backend/assets/vendors/DataTables/datatables.min.js') }}"></script>
        <script>
            $(function() {
                $('#example-table').DataTable({
                    pageLength: 10,
                    ordering: true,
                    responsive: true
                });
            });
        </script>
    @endpush

</x-backend.layouts.admin-master>
