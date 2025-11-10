@extends('layouts.adminapp')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container">
                <div class="row">
                    <div class="contact-form">
                        <div class="title">
                            <h2>Edit Service</h2>
                        </div>
                        <form action="{{ route('services.update', $service->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="service_name">Service Name*</label>
                                    <input type="text" name="service_name" class="form-control"
                                        value="{{ old('service_name', $service->service_name) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="brand_id">Brand*</label>
                                    <select name="brand" class="form-control" required>
                                        <option value="">Select Brand</option>
                                        <option value="hp"
                                            {{ (old('brand') ?? $service->brand) == 'hp' ? 'selected' : '' }}>HP</option>
                                        <option value="canon"
                                            {{ (old('brand') ?? $service->brand) == 'canon' ? 'selected' : '' }}>Canon
                                        </option>
                                        <option value="epson"
                                            {{ (old('brand') ?? $service->brand) == 'epson' ? 'selected' : '' }}>Epson
                                        </option>
                                        <option value="brother"
                                            {{ (old('brand') ?? $service->brand) == 'brother' ? 'selected' : '' }}>Brother
                                        </option>
                                        <option value="samsung"
                                            {{ (old('brand') ?? $service->brand) == 'samsung' ? 'selected' : '' }}>Samsung
                                        </option>
                                        <option value="lexmark"
                                            {{ (old('brand') ?? $service->brand) == 'lexmark' ? 'selected' : '' }}>Lexmark
                                        </option>
                                        <option value="installation_troubleshooting"
                                            {{ (old('brand') ?? $service->brand) == 'installation_troubleshooting' ? 'selected' : '' }}>
                                            Installation and Troubleshooting
                                        </option>
                                    </select>

                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="slug">Slug</label>
                                    <input type="text" name="slug" class="form-control"
                                        value="{{ old('slug', $service->slug) }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="icon">Icon Image</label>
                                    <input type="file" name="icon" class="form-control">
                                    @if ($service->icon)
                                        <div class="mt-2">
                                            <strong>Current Icon:</strong><br>
                                            <img src="{{ asset('public/' . $service->icon) }}" alt="Icon"
                                                width="80">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="banner_image">Banner Image</label>
                                    <input type="file" name="banner_image" class="form-control">
                                    @if ($service->banner_image)
                                        <div class="mt-2">
                                            <strong>Current Banner:</strong><br>
                                            <img src="{{ asset('public/' . $service->banner_image) }}"
                                                alt="Banner" width="120">
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="status">Status*</label>
                                    <select name="status" class="form-control" required>
                                        <option value="active"
                                            {{ (old('status') ?? $service->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive"
                                            {{ (old('status') ?? $service->status) == 'inactive' ? 'selected' : '' }}>Inactive
                                        </option>
                                    </select>

                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="editor" class="form-control" rows="4">{{ old('description', $service->description) }}</textarea>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
    <div class="col-md-6">
        <label for="meta_title">Meta Title</label>
        <input type="text" name="meta_title" class="form-control" 
            value="{{ old('meta_title', isset($service) ? $service->meta_title : '') }}">
    </div>
    <div class="col-md-6">
        <label for="meta_keyword">Meta Keyword</label>
        <input type="text" name="meta_keyword" class="form-control" 
            value="{{ old('meta_keyword', isset($service) ? $service->meta_keyword : '') }}">
    </div>
</div>


<div class="row mb-3">
    <div class="col-md-12">
        <label for="meta_description">Meta Description</label>
        <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description', isset($service) ? $service->meta_description : '') }}</textarea>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-12">
        <label for="schema">Schema <span class="text-danger">*Kindly avoid script opening and closing tags</span> </label>
        <textarea name="schema" class="form-control" rows="3">{{ old('schema', isset($service) ? $service->schema : '') }}</textarea>
    </div>
</div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <button class="btn btn-primary" type="submit">Update Service</button>
                                    <a href="{{ route('services.index') }}" class="btn btn-secondary">Back to List</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
