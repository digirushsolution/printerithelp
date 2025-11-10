@extends('layouts.adminapp')

@section('heads')
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="container">

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="page-breadcrumb d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Tags</div>
                <div class="ms-auto">
                    <a href="{{ route('tags.create') }}" class="btn btn-primary">Add Tags</a>
                </div>
            </div>

            <form id="bulk-delete-form" method="POST" action="{{ route('tags.bulk-delete') }}">
                @csrf
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tags as $tag)
                                <tr>
                                    <td><input type="checkbox" name="ids[]" value="{{ $tag->id }}" class="row-checkbox"></td>
                                    <td>{{ $tag->id }}</td>
                                    <td>
                                        @php
                                            $names = is_array($tag->name) ? $tag->name : json_decode($tag->name, true);
                                        @endphp
                                        {{ implode(', ', $names ?? []) }}
                                    </td>
                                    <td>
                                        <a href="{{ route('tags.edit', $tag) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <button type="button" class="btn btn-sm btn-danger single-delete-btn"
                                            data-url="{{ route('tags.destroy', $tag) }}">Delete</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-danger mb-3" id="bulk-delete-btn" disabled>
                    Delete Selected
                </button>
            </form>

            <!-- Laravel pagination -->
            {{ $tags->links() }}

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    const bulkDeleteBtn = document.getElementById('bulk-delete-btn');

    function toggleBulkDelete() {
        bulkDeleteBtn.disabled = document.querySelectorAll('.row-checkbox:checked').length === 0;
    }

    selectAll.addEventListener('change', function () {
        checkboxes.forEach(cb => cb.checked = this.checked);
        toggleBulkDelete();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', toggleBulkDelete);
    });

    document.getElementById('bulk-delete-form').addEventListener('submit', function (e) {
        e.preventDefault();
        Swal.fire({
            title: "Are you sure?",
            text: "You are about to delete selected records!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete them!"
        }).then((result) => {
            if (result.isConfirmed) {
                e.target.submit();
            }
        });
    });

    document.querySelectorAll('.single-delete-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            let url = this.dataset.url;
            Swal.fire({
                title: "Are you sure?",
                text: "This will permanently delete the record.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;
                    form.innerHTML = `
                        @csrf
                        @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection
