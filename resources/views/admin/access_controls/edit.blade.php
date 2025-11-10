@extends('layouts.adminapp')

@section('content')

<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Access Control</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item active" aria-current="page">Edit Rule</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        <h6 class="mb-0 text-uppercase">Edit Access Rule</h6>
        <hr/>

        <div class="card">
            <div class="card-body">
                <form id="edit_form" action="{{ route('access-controls.update', $accessControl->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Rule Type --}}
                    <div class="form-group row mb-4">
                        <label class="col-md-3 col-form-label">
                            Rule Type <span class="text-danger">*</span>
                        </label>

                        <div class="col-md-9">
                            <select name="type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="country" {{ $accessControl->type == 'country' ? 'selected' : '' }}>Country</option>
                                <option value="ip" {{ $accessControl->type == 'ip' ? 'selected' : '' }}>IP Address</option>
                            </select>
                        </div>
                    </div>

                    {{-- Value --}}
                    <div class="form-group row mb-4">
                        <label class="col-md-3 col-form-label">
                            Value <span class="text-danger">*</span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="value" class="form-control"
                                   placeholder="Enter Country Name or IP Address"
                                   value="{{ old('value', $accessControl->value) }}" required>
                        </div>
                    </div>

                    {{-- Access Type --}}
                    <div class="form-group row mb-4">
                        <label class="col-md-3 col-form-label">
                            Access Type <span class="text-danger">*</span>
                        </label>
                        <div class="col-md-9">
                            <select name="is_allowed" class="form-control" required>
                                <option value="">Select One</option>
                                <option value="1" {{ $accessControl->is_allowed == 1 ? 'selected' : '' }}>Allow</option>
                                <option value="0" {{ $accessControl->is_allowed == 0 ? 'selected' : '' }}>Deny</option>
                            </select>
                        </div>
                    </div>


                    <div class="form-group mb-0 text-right">
                        <button type="submit" id="submit_button" class="btn btn-primary">
                            Update Rule
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
