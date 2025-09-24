@extends('admin.layouts.master')

@section('content')
<!-- Services CRUD - Start -->
<div class="container-fluid pt-4 px-4 custom-styling">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Services</h6>
            <a href="{{ route('services.create') }}" class="btn btn-primary mb-3" style="position: absolute;right: 136px;margin: 0 !important;">Add Service</a>
            <button id="deleteBtn" class="btn btn-danger mx-2" onclick="deleteSelected()">Delete</button>
        </div>
        <div class="table-responsive">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-dark">
                        <th>
                            <input type="checkbox" id="masterCheckbox" class="service-checkbox-all" onclick="toggleAll(this)">
                        </th>
                        <!-- <th scope="col">ID</th> -->
                        <th scope="col">Image</th>
                        <!-- <th scope="col">Icon</th> -->
                        <th scope="col">Title</th>
                        <!-- <th scope="col">Summary</th> -->
                        <th scope="col">Description</th>
                        <th scope="col">Type</th>
                        <th scope="col">Child Services</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td>
                                <div class="form-check p-0">
                                    <input type="checkbox" class="service-checkbox service-checkbox-all" data-id="{{ $service->id }}" id="serviceCheckbox{{ $service->id }}">
                                    <label for="serviceCheckbox{{ $service->id }}" style="margin-left: 5px; display: none">{{ $service->id }}</label>
                                </div>
                            </td>
                            <!-- <td>{{ $service->id }}</td> -->
                            <td>
                                @if ($service->image != null)
                                    <img src="{{ asset('assets/services/' . $service->image) }}" alt="Blog Image" width="100">
                                @endif
                            </td>
                            <!-- <td><i class="{{ $service->feature_icon }}"></i></td> -->
                            <td>{{ $service->title }}</td>
                            <!-- <td>{{ Str::limit($service->summary, 50) }}</td> -->
                            <td>{{ Str::limit($service->description, 50) }}</td>
                            <td>{{ $service->service_type }}</td>
                            <td>
                                <a href="{{ route('services.allChilds', $service->id) }}" class="btn btn-sm btn-info text-white">Child Services ({{ $service->children->count() }})</a>
                            </td>
                            <td>
                                <a href="{{ route('services.edit', $service->id) }}"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('services.destroy', $service->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination Links -->
            <div class="mt-3">
                {{ $services->links() }} <!-- This will display the pagination links -->
            </div>
        </div>
    </div>
</div>
<!-- Services CRUD - End -->

<script>
    function deleteSelected() {
        const selectedServices = [];
        document.querySelectorAll('.service-checkbox:checked').forEach(checkbox => {
            selectedServices.push(checkbox.getAttribute('data-id'));
        });

        if (selectedServices.length > 0) {
            if (confirm('Are you sure you want to delete selected services?')) {
                fetch('{{ route('services.deleteMultiple') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedServices })
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('services deleted successfully');
                        location.reload();
                    } else {
                        alert('An error occurred while deleting services');
                    }
                })
                .catch(error => {
                    alert('An unexpected error occurred');
                });
            }
        } else {
            alert('No services selected!');
        }
    }
    
    function toggleAll(masterCheckbox) {
        const checkboxes = document.querySelectorAll('.service-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = masterCheckbox.checked;
        });
    }

    function deleteSelected() {
        const selectedServices = [];
        document.querySelectorAll('.service-checkbox:checked').forEach(checkbox => {
            selectedServices.push(checkbox.getAttribute('data-id'));
        });

        if (selectedServices.length > 0) {
            if (confirm('Are you sure you want to delete selected services?')) {
                fetch('{{ route('services.deleteMultiple') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedServices })
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          alert('services deleted successfully');
                          location.reload();
                      } else {
                          alert('An error occurred while deleting services');
                      }
                  })
                  .catch(error => {
                      alert('An unexpected error occurred');
                  });
            }
        } else {
            alert('No services selected!');
        }
    }
</script>

@endsection
