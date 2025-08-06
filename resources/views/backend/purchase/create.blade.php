<x-backend.layouts.admin-master title="Create Purchase">
    <div class="row">
        <div class="col-md-12">
            <div class="ibox">
                <div class="ibox-head d-flex justify-content-between align-items-center">
                    <div class="ibox-title">Create Purchase</div>
                    <a href="{{ route('admin.purchases.index') }}" class="btn btn-sm btn-dark">Back to List</a>
                </div>

                <div class="ibox-body">

                    {{-- @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session()->has('error'))
                        <div class="alert alert-danger">
                            {{ session()->get('error') }}
                        </div>
                    @endif --}}

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.purchases.store') }}" method="POST">
                        @csrf

                        <!-- Supplier -->
                        <div class="form-group">
                            <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" id="supplier_id" class="form-control @error('supplier_id') is-invalid @enderror">
                                <option value="">Select Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                            @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Branch -->
                        <div class="form-group">
                            <label for="branch_id">Branch <span class="text-danger">*</span></label>
                            <select name="branch_id" id="branch_id" class="form-control @error('branch_id') is-invalid @enderror">
                                <option value="">Select Branch</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                            @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Purchase Date -->
                        <div class="form-group">
                            <label for="purchase_date">Purchase Date <span class="text-danger">*</span></label>
                            <input type="date" name="purchase_date" id="purchase_date" class="form-control @error('purchase_date') is-invalid @enderror" value="{{ old('purchase_date', now()->toDateString()) }}">
                            @error('purchase_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Invoice No -->
                        <div class="form-group">
                            <label for="invoice_no">Invoice No <span class="text-danger">*</span></label>
                            <input type="text" name="invoice_no" id="invoice_no" class="form-control @error('invoice_no') is-invalid @enderror" value="{{ old('invoice_no') }}" placeholder="Enter invoice number">
                            @error('invoice_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Note -->
                        <div class="form-group">
                            <label for="note">Note</label>
                            <textarea name="note" id="note" rows="3" class="form-control">{{ old('note') }}</textarea>
                        </div>

                        <!-- Product Items -->
                        <hr>
                        <h5 class="mb-3">Purchase Items</h5>
                        <div id="product-items">
                            <div class="row product-row">
                                <div class="col-md-4">
                                    <label>Product</label>
                                    <select name="products[0][product_id]" class="form-control">
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>Quantity</label>
                                    <input type="number" name="products[0][quantity]" class="form-control" min="1" value="1">
                                </div>
                                <div class="col-md-2">
                                    <label>Unit Price</label>
                                    <input type="number" step="0.01" name="products[0][unit_price]" class="form-control" value="0">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger remove-row">Remove</button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <button type="button" class="btn btn-sm btn-success" id="add-row">+ Add Product</button>
                        </div>

                        <!-- Status Field -->
                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" 
                                    name="status">
                                <option value="">Select Status</option>
                                <option value="paid" @selected(old('status') == 'paid')>Paid</option>
                                <option value="unpaid" @selected(old('status') == 'unpaid')>Unpaid</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <div class="form-group text-right mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Save Purchase
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- @push('scripts')
        <script>
            let rowCount = 1;
            document.getElementById('add-row').addEventListener('click', function () {
                const container = document.getElementById('product-items');
                const row = document.createElement('div');
                row.classList.add('row', 'product-row', 'mt-3');
                row.innerHTML = `
                    <div class="col-md-4">
                        <select name="products[${rowCount}][product_id]" class="form-control">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="products[${rowCount}][quantity]" class="form-control" min="1" value="1">
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="products[${rowCount}][unit_price]" class="form-control" value="0">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-row">Remove</button>
                    </div>
                `;
                container.appendChild(row);
                rowCount++;
            });

            document.addEventListener('click', function (e) {
                if (e.target.classList.contains('remove-row')) {
                    e.target.closest('.product-row').remove();
                }
            });
        </script>
    @endpush --}}
    @push('scripts')
    <script>
        let rowCount = 1;

        $('#add-row').on('click', function () {
            let row = `
                <div class="row product-row mt-3">
                    <div class="col-md-4">
                        <select name="products[${rowCount}][product_id]" class="form-control">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="products[${rowCount}][quantity]" class="form-control" min="1" value="1">
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="products[${rowCount}][unit_price]" class="form-control" value="0">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-row">Remove</button>
                    </div>
                </div>
            `;

            $('#product-items').append(row);
            rowCount++;
        });

        $(document).on('click', '.remove-row', function () {
            $(this).closest('.product-row').remove();
        });
    </script>
    @endpush

</x-backend.layouts.admin-master>
