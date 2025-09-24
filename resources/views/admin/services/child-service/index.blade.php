@extends('admin.layouts.master')

@section('content')
<div class="container-fluid pt-4 px-4 custom-styling">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Child Services of "{{ $parentService->title }} ({{ $parentService->children->count() }})"</h6>
            <div>
                <a href="{{ route('services.index') }}" class="btn btn-success me-2">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Service
                </a>
                <a href="{{ route('services.create', ['parent_id' => $parentService->id]) }}" class="btn btn-primary">
                    <i class="fa fa-plus" aria-hidden="true"></i> Add Child Service
                </a>
            </div>
        </div>
        <div class="table-responsive">
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($childServices as $service)
                    <tr>
                        <td>
                            @if ($service->image)
                            <img src="{{ asset('assets/services/' . $service->image) }}" width="100" />
                            @endif
                        </td>
                        <td>{{ $service->title }}</td>
                        <td>{{ Str::limit($service->description, 50) }}</td>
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

            <div class="mt-3">
                {{ $childServices->links() }}
            </div>
        </div>
    </div>
</div>
@endsection