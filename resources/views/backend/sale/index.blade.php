<x-backend.layouts.admin-master title="Sales Manage">

    @push('styles')
        <link href="{{ asset('backend/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
        <style>
            .dropdown-item {
                width: 80% !important;
            }
        </style>
    @endpush

    <div class="page-content fade-in-up">
        <div class="ibox">
            <div class="ibox-head d-flex justify-content-between align-items-center">
                <div class="ibox-title">Sales Manage</div>
                <a href="{{ route('admin.sales.create') }}" class="btn btn-info">Create New Sale</a>
            </div>
            <div class="ibox-body">
                @if(session()->has('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <table class="table table-striped table-bordered table-hover" id="sales-table" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>Invoice</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Branch</th>
                            <th>Subtotal</th>
                            <th>Discount</th>
                            <th>Grand Total</th>
                            <th>Paid</th>
                            <th>Due</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($show_data as $sale)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $sale->invoice_no }}</td>
                                <td>{{ $sale->sale_date }}</td>
                                <td>{{ optional($sale->customer)->name ?? 'N/A' }}</td>
                                <td>{{ $sale->branch->name }}</td>
                                <td>{{ number_format($sale->subtotal, 2) }}</td>
                                <td>{{ number_format($sale->discount, 2) }}</td>
                                <td>{{ number_format($sale->grand_total, 2) }}</td>
                                <td>{{ number_format($sale->paid_amount, 2) }}</td>
                                <td>{{ number_format($sale->due_amount, 2) }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                            <i class="fa fa-cogs"></i> Actions <i class="fa fa-angle-down"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            {{-- <li>
                                                <a class="dropdown-item" href="{{ route('admin.sales.show', $sale->id) }}">View</a>
                                            </li> --}}
                                            {{-- Uncomment if edit or delete functionality needed later --}}
                                            {{-- <li>
                                                <a class="dropdown-item" href="{{ route('admin.sales.edit', $sale->id) }}">Edit</a>
                                            </li> --}}
                                            <li>
                                                <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
                                            </li>
                                           
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="11" class="text-center">No sales found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('backend/assets/vendors/DataTables/datatables.min.js') }}"></script>
        <script>
            $(function() {
                $('#sales-table').DataTable({
                    pageLength: 10
                });
            });
        </script>
    @endpush

</x-backend.layouts.admin-master>
