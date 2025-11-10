@extends('layouts.adminapp')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container">
                <div class="contact-form">
                    <div class="title">
                        <h2>Edit Brand Series</h2>
                    </div>
                    <form action="{{ route('brand_series.update', $series->id) }}" method="POST">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Brand*</label>
                                <select name="brand_name" class="form-control" required>
                                    <option value="">Select Brand</option>
                                    <option value="hp"
                                        {{ (old('brand_name') ?? $series->brand_name) == 'hp' ? 'selected' : '' }}>HP</option>
                                    <option value="canon"
                                        {{ (old('brand_name') ?? $series->brand_name) == 'canon' ? 'selected' : '' }}>Canon
                                    </option>
                                    <option value="epson"
                                        {{ (old('brand_name') ?? $series->brand_name) == 'epson' ? 'selected' : '' }}>Epson
                                    </option>
                                    <option value="brother"
                                        {{ (old('brand_name') ?? $series->brand_name) == 'brother' ? 'selected' : '' }}>Brother
                                    </option>
                                    <option value="samsung"
                                        {{ (old('brand_name') ?? $series->brand_name) == 'samsung' ? 'selected' : '' }}>Samsung
                                    </option>
                                    <option value="lexmark"
                                        {{ (old('brand_name') ?? $series->brand_name) == 'lexmark' ? 'selected' : '' }}>Lexmark
                                    </option>
                                    <option value="installation_troubleshooting"
                                        {{ (old('brand_name') ?? $series->brand_name) == 'installation_troubleshooting' ? 'selected' : '' }}>
                                        Installation and Troubleshooting
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Series Name*</label>
                                <input type="text" name="series_name" class="form-control"
                                    value="{{ $series->series_name }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Slug</label>
                                <input type="text" name="slug" class="form-control" value="{{ $series->slug }}">
                            </div>
                            <div class="col-md-6">
                                <label>Status*</label>
                                <select name="status" class="form-control" required>
                                    <option value="active" {{ $series->status == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="inactive" {{ $series->status == 'inactive' ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <button class="btn btn-primary" type="submit">Update Series</button>
                                <a href="{{ route('brand_series.index') }}" class="btn btn-secondary">Back to List</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
