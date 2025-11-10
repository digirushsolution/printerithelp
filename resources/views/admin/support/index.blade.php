@extends('layouts.adminapp')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container">

                <h3>HP Printer Support Listing</h3>

                <!-- Display flash messages -->
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form id="bulk-delete-form" method="POST" action="{{ route('support.bulk-delete') }}">
                    @csrf
                    @method('DELETE')

                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="supportTable">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select-all"></th>
                                    <th>Sr No.</th>
                                    <th>Full Name</th>
                                    <th>Phone Number</th>
                                    <th>Model Number</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $key => $support)
                                    <tr>
                                        <td><input type="checkbox" class="row-checkbox" data-id="{{ $support->id }}"></td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $support->full_name }}</td>
                                        <td>{{ $support->phone_number }}</td>
                                        <td>{{ $support->model_number }}</td>
                                        <td>{{ $support->type }}</td>
                                        <td>
                                            <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                                <a href="{{ route('support.edit', $support->id) }}" class="btn btn-info btn-sm"
                                                    data-bs-toggle="tooltip" data-bs-placement="bottom" title="Edit">Edit</a>
                                                <form action="{{ route('support.destroy', $support->id) }}" method="POST"
                                                    class="delete-form" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" data-bs-toggle="tooltip"
                                                        data-bs-placement="bottom" title="Delete">Delete</button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 d-flex align-items-center justify-content-between">
                        <button type="submit" class="btn btn-danger mb-3" id="bulk-delete-btn" disabled>Delete
                            Selected</button>
                        <div class="form-check">
                            <input type="checkbox" id="select-all-global" class="form-check-input">
                            <label for="select-all-global" class="form-check-label">Select all entries across all
                                pages</label>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


@section('heads')
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
@endsection

@section('scripts')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        $(document).ready(function () {
            // Initialize DataTable
            $('#supportTable').DataTable({
                "order": [[0, "asc"]], // Order by first column (Serial)
                "pageLength": 10, // Display 10 records per page
            });
        });


        $(document).ready(function () {

            // Attach event delegation to handle clicks on delete buttons
            document.body.addEventListener('submit', function (event) {
                if (event.target.matches('.delete-form')) {
                    event.preventDefault(); // Prevent the form from submitting immediately

                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'You will not be able to recover this record!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            event.target.submit(); // Submit the form if confirmed
                        }
                    });
                }
            });


        });

    </script>



    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('select-all');
            const selectAllGlobal = document.getElementById('select-all-global');
            const checkboxes = document.querySelectorAll('.row-checkbox');
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            const form = document.getElementById('bulk-delete-form');
            let globalSelectedIds = new Set();

            // Handle single checkbox change
            checkboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    const id = this.dataset.id;
                    if (this.checked) {
                        globalSelectedIds.add(id);
                    } else {
                        globalSelectedIds.delete(id);
                    }
                    toggleDeleteButton();
                });
            });

            // Handle Select All for current page
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => {
                    cb.checked = this.checked;
                    const id = cb.dataset.id;
                    if (this.checked) {
                        globalSelectedIds.add(id);
                    } else {
                        globalSelectedIds.delete(id);
                    }
                });
                toggleDeleteButton();
            });

            // Handle Select All Across Pages
            selectAllGlobal.addEventListener('change', function () {
                const checked = this.checked;
                if (!checked) {
                    globalSelectedIds.clear();
                    checkboxes.forEach(cb => cb.checked = false);
                } else {
                    checkboxes.forEach(cb => {
                        cb.checked = true;
                        globalSelectedIds.add(cb.dataset.id);
                    });
                }
                toggleDeleteButton();
            });

            function toggleDeleteButton() {
                bulkDeleteBtn.disabled = globalSelectedIds.size === 0;
            }

            // Handle form submit with confirmation
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                if (globalSelectedIds.size === 0) {
                    Swal.fire("Error", "No records selected!", "error");
                    return;
                }

                // Clear previous hidden inputs
                form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());

                // Add selected IDs as hidden inputs
                globalSelectedIds.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    form.appendChild(input);
                });

                // Confirm before submit
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You are about to delete selected records!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete them!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>


@endsection