<x-backend.layouts.admin-master title="Edit Customer">
    <div class="row">
        <div class="col-md-12">
            <div class="ibox">
                <div class="ibox-head d-flex justify-content-between align-items-center">
                    <div class="ibox-title">Edit Customer</div>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-dark">Back to List</a>
                </div>

                <div class="ibox-body">
                    <form action="{{ route('admin.customers.update', ['customer' => $edit_data->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Customer Name -->
                        <div class="form-group">
                            <label for="name">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $edit_data->name) }}" placeholder="Enter Customer name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $edit_data->email) }}" placeholder="Enter email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="form-group">
                            <label for="phone">Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $edit_data->phone) }}" placeholder="Enter phone number">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="form-group">
                            <label for="address">Address <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                                value="{{ old('address', $edit_data->address) }}" placeholder="Enter address">
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image -->
                        <div class="form-group">
                            <label for="image">Image </label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="1" @selected(old('status', $edit_data->status) == 1)>Active</option>
                                <option value="0" @selected(old('status', $edit_data->status) == 0)>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Update Customer
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-backend.layouts.admin-master>
