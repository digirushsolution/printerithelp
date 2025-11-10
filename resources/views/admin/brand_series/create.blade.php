@extends('layouts.adminapp')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="container">
            <div class="contact-form">
                <div class="title">
                    <h2>Create Brand Series</h2>
                </div>
                <form action="{{ route('brand_series.store') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Brand*</label>
                            <select name="brand_name" class="form-control" required>
                                        <option value="">Select Brand</option>
                                        <option value="hp" {{ old('brand') == 'hp' ? 'selected' : '' }}>HP</option>
                                        <option value="canon" {{ old('brand') == 'canon' ? 'selected' : '' }}>Canon
                                        </option>
                                        <option value="epson" {{ old('brand') == 'epson' ? 'selected' : '' }}>Epson
                                        </option>
                                        <option value="brother" {{ old('brand') == 'brother' ? 'selected' : '' }}>Brother
                                        </option>
                                        <option value="samsung" {{ old('brand') == 'samsung' ? 'selected' : '' }}>Samsung
                                        </option>
                                        <option value="lexmark" {{ old('brand') == 'lexmark' ? 'selected' : '' }}>Lexmark
                                        </option>
                                        <option value="installation_troubleshooting"
                                            {{ old('brand') == 'installation_troubleshooting' ? 'selected' : '' }}>
                                            Installation and Troubleshooting
                                        </option>
                                    </select>
                        </div>
                        <div class="col-md-6">
                            <label>Series Name*</label>
                            <input type="text" name="series_name"  value="{{old('series_name')}}" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Slug</label>
                            <input type="text" name="slug" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Status*</label>
                            <select name="status" class="form-control" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <button class="btn btn-primary" type="submit">Save Series</button>
                            <a href="{{ route('brand_series.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
