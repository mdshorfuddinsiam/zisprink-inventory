<x-backend.layouts.admin-master title="Create Sale">
    <div class="row">
        <div class="col-md-12">
            <div class="ibox">
                <div class="ibox-head d-flex justify-content-between align-items-center">
                    <div class="ibox-title">Create Sale</div>
                    <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-dark">Back to List</a>
                </div>
                <div class="ibox-body">
                    <form action="{{ route('admin.sales.store') }}" method="POST">
                        @csrf

                        <!-- Branch -->
                        <div class="form-group">
                            <label for="branch_id">Branch <span class="text-danger">*</span></label>
                            <select name="branch_id" class="form-control @error('branch_id') is-invalid @enderror">
                                <option value="">Select Branch</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Customer -->
                        <div class="form-group">
                            <label for="customer_id">Customer (Optional)</label>
                            <select name="customer_id" class="form-control @error('customer_id') is-invalid @enderror">
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Sale Date -->
                        <div class="form-group">
                            <label for="sale_date">Sale Date <span class="text-danger">*</span></label>
                            <input type="date" name="sale_date" class="form-control @error('sale_date') is-invalid @enderror" value="{{ old('sale_date', date('Y-m-d')) }}">
                            @error('sale_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Products -->
                        <label>Products <span class="text-danger">*</span></label>
                        <div id="product-wrapper">
                            <div class="product-row row">
                                <div class="col-md-4">
                                    <select name="products[0][product_id]" class="form-control" required>
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="products[0][quantity]" class="form-control" placeholder="Qty" min="1" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="products[0][unit_price]" class="form-control" placeholder="Unit Price" step="0.01" min="0" required>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger remove-row"><i class="fa fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-info mt-2" id="add-product">+ Add Product</button>

                        <!-- Discount -->
                        <div class="form-group mt-3">
                            <label for="discount">Discount</label>
                            <input type="number" name="discount" class="form-control" placeholder="Discount" step="0.01" min="0" value="{{ old('discount', 0) }}">
                        </div>

                        <!-- Payment Method -->
                        <div class="form-group">
                            <label for="payment_method">Payment Method</label>
                            <select name="payment_method" class="form-control">
                                <option value="">Select Method</option>
                                <option value="Cash" @selected(old('payment_method') == 'Cash')>Cash</option>
                                <option value="Card" @selected(old('payment_method') == 'Card')>Card</option>
                                <option value="Bank" @selected(old('payment_method') == 'Bank')>Bank</option>
                            </select>
                        </div>

                        <!-- Paid Amount -->
                        <div class="form-group">
                            <label for="paid_amount">Paid Amount</label>
                            <input type="number" name="paid_amount" class="form-control" step="0.01" min="0" value="{{ old('paid_amount', 0) }}">
                        </div>

                        <!-- Note -->
                        <div class="form-group">
                            <label for="note">Note</label>
                            <textarea name="note" class="form-control">{{ old('note') }}</textarea>
                        </div>

                        <!-- Submit -->
                        <div class="form-group text-right">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Sale</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let rowIdx = 1;

        document.getElementById('add-product').addEventListener('click', function () {
            const wrapper = document.getElementById('product-wrapper');
            const newRow = document.createElement('div');
            newRow.classList.add('product-row', 'row', 'mt-2');
            newRow.innerHTML = `
                <div class="col-md-4">
                    <select name="products[${rowIdx}][product_id]" class="form-control" required>
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="products[${rowIdx}][quantity]" class="form-control" placeholder="Qty" min="1" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="products[${rowIdx}][unit_price]" class="form-control" placeholder="Unit Price" step="0.01" min="0" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-row"><i class="fa fa-trash"></i></button>
                </div>
            `;
            wrapper.appendChild(newRow);
            rowIdx++;
        });

        document.addEventListener('click', function (e) {
            if (e.target.closest('.remove-row')) {
                e.target.closest('.product-row').remove();
            }
        });
    </script>
    @endpush
</x-backend.layouts.admin-master>



