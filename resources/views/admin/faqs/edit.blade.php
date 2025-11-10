@extends('layouts.adminapp')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="container">
            <div class="row">
                <div class="contact-form">
                    <div class="title">
                        <h2>Edit FAQ</h2>
                    </div>
                    <form action="{{ route('faqs.update', $faq->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="brand_id">Brand (Optional)</label>
                                <select name="brand_name" class="form-control">
                                    <option value="">Select Brand</option>
                                    <option value="hp"
                                        {{ (old('brand_name') ?? $faq->brand_name) == 'hp' ? 'selected' : '' }}>HP</option>
                                    <option value="canon"
                                        {{ (old('brand_name') ?? $faq->brand_name) == 'canon' ? 'selected' : '' }}>Canon
                                    </option>
                                    <option value="epson"
                                        {{ (old('brand_name') ?? $faq->brand_name) == 'epson' ? 'selected' : '' }}>Epson
                                    </option>
                                    <option value="brother"
                                        {{ (old('brand_name') ?? $faq->brand_name) == 'brother' ? 'selected' : '' }}>Brother
                                    </option>
                                    <option value="samsung"
                                        {{ (old('brand_name') ?? $faq->brand_name) == 'samsung' ? 'selected' : '' }}>Samsung
                                    </option>
                                    <option value="lexmark"
                                        {{ (old('brand_name') ?? $faq->brand_name) == 'lexmark' ? 'selected' : '' }}>Lexmark
                                    </option>
                                    <option value="installation_troubleshooting"
                                        {{ (old('brand_name') ?? $faq->brand_name) == 'installation_troubleshooting' ? 'selected' : '' }}>
                                        Installation and Troubleshooting
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="service_id">Service (Optional)</label>
                                <select name="service_id" id="service_id" class="form-control">
                                    <option value="">Select Service</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ $faq->service_id == $service->id ? 'selected' : '' }}>
                                            {{ $service->service_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="question">Question*</label>
                                <input type="text" name="question" class="form-control" value="{{ $faq->question }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="answer">Answer*</label>
                                <textarea name="answer" class="form-control" rows="5" required>{{ $faq->answer }}</textarea>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="status">Status*</label>
                                <select name="status" class="form-control" required>
                                    <option value="active" {{ $faq->status == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $faq->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <button class="btn btn-primary" type="submit">Update FAQ</button>
                                <a href="{{ route('faqs.index') }}" class="btn btn-secondary">Back to List</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
