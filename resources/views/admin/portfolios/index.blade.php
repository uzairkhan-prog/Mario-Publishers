@extends('admin.layouts.master')

@section('content')
<!-- Portfolios CRUD - Start -->
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Portfolios</h6>
            <a href="{{ route('portfolios.create') }}" class="btn btn-primary mb-3" style="position: absolute;right: 136px;margin: 0 !important;">Add Portfolio</a>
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
                            <input type="checkbox" id="masterCheckbox" class="portfolio-checkbox-all" onclick="toggleAll(this)">
                        </th>
                        <th scope="col">Image</th>
                        <th scope="col">Title</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($portfolios as $portfolio)
                        <tr>
                            <td>
                                <div class="form-check p-0">
                                    <input type="checkbox" class="portfolio-checkbox portfolio-checkbox-all" data-id="{{ $portfolio->id }}" id="portfolioCheckbox{{ $portfolio->id }}">
                                    <label for="portfolioCheckbox{{ $portfolio->id }}" style="margin-left: 5px; display: none">{{ $portfolio->id }}</label>
                                </div>
                            </td>
                            <td style="width: 100px;">
                                @if ($portfolio->image != null)
                                    <img src="{{ asset('assets/portfolios/' . $portfolio->image) }}" alt="Portfolio Image" width="100">
                                @endif
                            </td>
                            <td>{{ Str::limit($portfolio->title, 50) }}</td>
                            <td>
                                <a href="{{ route('portfolios.edit', $portfolio->id) }}"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('portfolios.destroy', $portfolio->id) }}" method="POST" style="display:inline;">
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
                {{ $portfolios->links() }} <!-- This will display the pagination links -->
            </div>
        </div>
    </div>
</div>
<!-- Portfolios CRUD - End -->

<script>
    function deleteSelected() {
        const selectedPortfolios = [];
        document.querySelectorAll('.portfolio-checkbox:checked').forEach(checkbox => {
            selectedPortfolios.push(checkbox.getAttribute('data-id'));
        });

        if (selectedPortfolios.length > 0) {
            if (confirm('Are you sure you want to delete selected portfolio?')) {
                fetch('{{ route('portfolios.deleteMultiple') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedPortfolios })
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('portfolios deleted successfully');
                        location.reload();
                    } else {
                        alert('An error occurred while deleting portfolios');
                    }
                })
                .catch(error => {
                    alert('An unexpected error occurred');
                });
            }
        } else {
            alert('No portfolios selected!');
        }
    }
    
    function toggleAll(masterCheckbox) {
        const checkboxes = document.querySelectorAll('.portfolio-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = masterCheckbox.checked;
        });
    }

    function deleteSelected() {
        const selectedPortfolios = [];
        document.querySelectorAll('.portfolio-checkbox:checked').forEach(checkbox => {
            selectedPortfolios.push(checkbox.getAttribute('data-id'));
        });

        if (selectedPortfolios.length > 0) {
            if (confirm('Are you sure you want to delete selected portfolios?')) {
                fetch('{{ route('portfolios.deleteMultiple') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedPortfolios })
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          alert('portfolios deleted successfully');
                          location.reload();
                      } else {
                          alert('An error occurred while deleting portfolios');
                      }
                  })
                  .catch(error => {
                      alert('An unexpected error occurred');
                  });
            }
        } else {
            alert('No portfolios selected!');
        }
    }
</script>

@endsection
