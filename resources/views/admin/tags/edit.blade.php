@extends('layouts.adminapp')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="breadcrumb-wrapper mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-light p-2 rounded">
                    <li class="breadcrumb-item"><a href="{{ route('admindashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('tags.index') }}">Tags</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Tags</li>
                </ol>
            </nav>
        </div>

        <!-- Edit Tag Form -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Edit Tags</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('tags.update', $tag->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div id="name-wrapper">
                        @foreach($tag->name as $key => $value)
                            <div class="input-group mb-3 tag-input">
                                <div class="d-flex w-100">
                                    <input type="text" name="name[]" 
                                           class="form-control @error('name.' . $key) is-invalid @enderror" 
                                           value="{{ $value }}" required>
                                    <button type="button" class="btn btn-danger ms-2 remove-btn" 
                                        @if($loop->first) style="visibility:hidden;" disabled @endif>
                                        Remove
                                    </button>
                                </div>
                                @error('name.' . $key)
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-name-btn">+ Add Tag</button>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">Update Tags</button>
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
