<x-backend.layouts.admin-master title="Branch Create">

<div class="row">
    <div class="col-md-12">
        <div class="ibox">
            <div class="ibox-head">
                <div class="ibox-title">Branch Create</div>
                <div class="ibox-tools">
                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                    <a class="fullscreen-link"><i class="fa fa-expand"></i></a>
                </div>
            </div>
            <div class="ibox-body">
                <form action="{{ route('admin.branches.update', ['branch' => $edit_data->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Name</label>
                        <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $edit_data->name) }}" placeholder="Branch Name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Location Field -->
                    <div class="form-group">
                        <label>Location</label>
                        <input class="form-control @error('location') is-invalid @enderror" 
                               type="text" 
                               name="location" 
                               value="{{ old('location', $edit_data->location) }}" 
                               placeholder="Location">
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control @error('status') is-invalid @enderror" name="status">
                            <option value="1" @selected(old('status', $edit_data->status) == 1)>Active</option>
                            <option value="0" @selected(old('status', $edit_data->status) == 0)>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

</x-backend.layouts.admin-master>