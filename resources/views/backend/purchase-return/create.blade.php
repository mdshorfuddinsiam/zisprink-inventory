<x-backend.layouts.admin-master title="Create Purchase Return">
    <div class="row">
        <div class="col-md-12">
            <div class="ibox">
                <div class="ibox-head d-flex justify-content-between align-items-center">
                    <div class="ibox-title">Create Purchase Return</div>
                    <a href="{{ route('admin.purchase-returns.index') }}" class="btn btn-dark btn-sm">Back to List</a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="ibox-body">
                    <form action="{{ route('admin.purchase-returns.store') }}" method="POST">
                        @csrf

                        <!-- Supplier -->
                        <div class="form-group">
                            <label>Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" id="supplier_id" class="form-control">
                                <option value="">Select Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Purchase -->
                        <div class="form-group">
                            <label>Related Purchase <span class="text-danger">*</span></label>
                            <select name="purchase_id" id="purchase_id" class="form-control">
                                <option value="">Select Purchase</option>
                            </select>
                        </div>

                        <!-- Return Date -->
                        <div class="form-group">
                            <label>Return Date</label>
                            <input type="date" name="return_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>

                        <!-- Note -->
                        <div class="form-group">
                            <label>Note</label>
                            <textarea name="note" class="form-control" rows="3"></textarea>
                        </div>

                        <!-- Dynamic product rows will be loaded here -->
                        <div id="purchase-products"></div>

                        <!-- Submit Button -->
                        <div class="form-group text-right mt-3">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Submit Return</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    // Fetch purchases on supplier change
    $('#supplier_id').on('change', function () {
        let supplierId = $(this).val();
        $('#purchase_id').html('<option value="">Loading...</option>');
        $('#purchase-products').html('');

        if (supplierId) {
            $.get(`/admin/get-purchases-by-supplier/${supplierId}`, function (data) {
                let options = '<option value="">Select Purchase</option>';
                data.forEach(purchase => {
                    options += `<option value="${purchase.id}">Invoice #${purchase.invoice_no} - ${purchase.purchase_date}</option>`;
                });
                $('#purchase_id').html(options);
            });
        }
    });

    // Fetch products on purchase change
    $('#purchase_id').on('change', function () {
        let purchaseId = $(this).val();
        $('#purchase-products').html('Loading products...');
        if (purchaseId) {
            $.get(`/admin/get-purchase-products/${purchaseId}`, function (html) {
                $('#purchase-products').html(html);
            });
        } else {
            $('#purchase-products').html('');
        }
    });

    // Delegate quantity input change for subtotal calculation
    $(document).on('input', '.return-qty', function () {
        let row = $(this).closest('tr');
        let qty = parseFloat($(this).val()) || 0;
        let price = parseFloat(row.find('.unit-price').val()) || 0;
        let subtotal = (qty * price).toFixed(2);
        row.find('.subtotal').val(subtotal);
    });
</script>
@endpush
</x-backend.layouts.admin-master>
