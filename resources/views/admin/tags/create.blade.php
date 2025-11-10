@extends('layouts.adminapp')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="breadcrumb-wrapper mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-light p-2 rounded">
                    <li class="breadcrumb-item"><a href="{{ route('admindashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add Tags</li>
                </ol>
            </nav>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 1500
                });
            </script>
        @endif

        <!-- Create Tag Form -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Add Tags</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('tags.store') }}" method="POST">
                    @csrf

                    <div class="card p-4 shadow-sm">
                        <h4 class="mb-4">Tag Names</h4>

                        <div class="mb-3">
                            <label class="form-label">Add multiple tags <span class="text-danger">*</span></label>
                            <small class="text-muted d-block mb-2">You can add more fields below</small>

                            <div id="name-wrapper">
                                <!-- First Input -->
                                <div class="input-group mb-3 tag-input">
                                    <div class="d-flex w-100">
                                        <input type="text" name="name[]" class="form-control @error('name.0') is-invalid @enderror" placeholder="Enter tag" value="{{ old('name.0') }}" required>
                                        <button type="button" class="btn btn-danger ms-2 remove-btn" style="visibility:hidden;" disabled>Remove</button>
                                    </div>
                                    @error('name.0')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Old Input Restore -->
                                @if(old('name') && count(old('name')) > 1)
                                    @foreach(old('name') as $key => $tag)
                                        @if($key > 0)
                                            <div class="input-group mb-3 tag-input">
                                                <div class="d-flex w-100">
                                                    <input type="text" name="name[]" class="form-control @error('name.' . $key) is-invalid @enderror" placeholder="Enter tag" value="{{ $tag }}" required>
                                                    <button type="button" class="btn btn-danger ms-2 remove-btn">Remove</button>
                                                </div>
                                                @error('name.' . $key)
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>

                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-name-btn">+ Add Tag</button>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success">Save Tags</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script -->
<script>
    const wrapper = document.getElementById('name-wrapper');
    const addButton = document.getElementById('add-name-btn');

    addButton.addEventListener('click', function () {
        const newField = document.createElement('div');
        newField.classList.add('input-group', 'mb-3', 'tag-input');

        newField.innerHTML = `
            <div class="d-flex w-100">
                <input type="text" name="name[]" class="form-control" placeholder="Enter tag" required>
                <button type="button" class="btn btn-danger ms-2 remove-btn">Remove</button>
            </div>
        `;

        wrapper.appendChild(newField);
    });

    wrapper.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-btn')) {
            const inputGroups = wrapper.querySelectorAll('.tag-input');
            if (inputGroups.length > 1) {
                e.target.closest('.tag-input').remove();
            } else {
                alert("At least one tag is required.");
            }
        }
    });
</script>
@endsection
