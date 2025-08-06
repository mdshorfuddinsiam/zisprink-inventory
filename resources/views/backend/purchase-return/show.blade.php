<x-backend.layouts.admin-master title="Purchase Return Details">

    <div class="page-content fade-in-up">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="ibox">
                    <div class="ibox-head d-flex justify-content-between align-items-center">
                        <div class="ibox-title">Purchase Return Details</div>
                        <a href="{{ route('admin.purchase-return.index') }}" class="btn btn-sm btn-primary">Back to List</a>
                    </div>
                    <div class="ibox-body">
                        <h5>Return Info</h5>
                        <table class="table table-bordered mb-4">
                            <tr>
                                <th>Return No</th>
                                <td>{{ $return->return_no }}</td>
                                <th>Return Date</th>
                                <td>{{ $return->return_date->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <th>Supplier</th>
                                <td>{{ $return->supplier->name ?? 'N/A' }}</td>
                                <th>Purchase Invoice</th>
                                <td>{{ $return->purchase->invoice_no ?? 'N/A' }}</td>
                            </tr>
                        </table>

                        <h5>Returned Items</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($return->items as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->product->name ?? 'N/A' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->unit_price, 2) }}</td>
                                        <td>{{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right">Total Return Amount:</th>
                                    <th>{{ number_format($return->total_amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>

                        <div class="text-right mt-3">
                            <a href="{{ route('admin.purchase-return.edit', $return->id) }}" class="btn btn-warning">Edit</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-backend.layouts.admin-master>
