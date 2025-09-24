@extends('admin.layouts.master')

@section('content')
<!-- Blogs CRUD - Start -->
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Blogs</h6>
            <a href="{{ route('blogs.create') }}" class="btn btn-primary mb-3" style="position: absolute;right: 136px;margin: 0 !important;">Add Blog</a>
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
                            <input type="checkbox" id="masterCheckbox" class="blog-checkbox-all" onclick="toggleAll(this)">
                        </th>
                        <th scope="col">ID</th>
                        <th scope="col">Image</th>
                        <th scope="col">Title</th>
                        <!-- <th scope="col">Summary</th> -->
                        <th scope="col">Description</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($blogs as $blog)
                        <tr>
                            <td>
                                <div class="form-check p-0">
                                    <input type="checkbox" class="blog-checkbox blog-checkbox-all" data-id="{{ $blog->id }}" id="blogCheckbox{{ $blog->id }}">
                                    <label for="blogCheckbox{{ $blog->id }}" style="margin-left: 5px; display: none">{{ $blog->id }}</label>
                                </div>
                            </td>
                            <td>{{ $blog->id }}</td>
                            <td>
                                @if ($blog->image != null)
                                    <img src="{{ asset('assets/blogs/' . $blog->image) }}" alt="Blog Image" width="100">
                                @endif
                            </td>
                            <td>{{ $blog->title }}</td>
                            <!-- <td>{{ Str::limit($blog->summary, 50) }}</td> -->
                            <td>{{ Str::limit($blog->description, 50) }}</td>
                            <td>
                                <a href="{{ route('blogs.edit', $blog->id) }}"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" style="display:inline;">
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
                {{ $blogs->links() }} <!-- This will display the pagination links -->
            </div>
        </div>
    </div>
</div>
<!-- Blogs CRUD - End -->

<script>
    function deleteSelected() {
        const selectedBlogs = [];
        document.querySelectorAll('.blog-checkbox:checked').forEach(checkbox => {
            selectedBlogs.push(checkbox.getAttribute('data-id'));
        });

        if (selectedBlogs.length > 0) {
            if (confirm('Are you sure you want to delete selected blogs?')) {
                fetch('{{ route('blogs.deleteMultiple') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedBlogs })
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('blogs deleted successfully');
                        location.reload();
                    } else {
                        alert('An error occurred while deleting blogs');
                    }
                })
                .catch(error => {
                    alert('An unexpected error occurred');
                });
            }
        } else {
            alert('No blogs selected!');
        }
    }
    
    function toggleAll(masterCheckbox) {
        const checkboxes = document.querySelectorAll('.blog-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = masterCheckbox.checked;
        });
    }

    function deleteSelected() {
        const selectedBlogs = [];
        document.querySelectorAll('.blog-checkbox:checked').forEach(checkbox => {
            selectedBlogs.push(checkbox.getAttribute('data-id'));
        });

        if (selectedBlogs.length > 0) {
            if (confirm('Are you sure you want to delete selected blogs?')) {
                fetch('{{ route('blogs.deleteMultiple') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedBlogs })
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          alert('blogs deleted successfully');
                          location.reload();
                      } else {
                          alert('An error occurred while deleting blogs');
                      }
                  })
                  .catch(error => {
                      alert('An unexpected error occurred');
                  });
            }
        } else {
            alert('No blogs selected!');
        }
    }
</script>

@endsection
