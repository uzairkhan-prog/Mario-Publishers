@extends('admin.layouts.master')

@section('content')
<div class="container mt-4">
    <h4>Edit Child Service: {{ $childService->title }} (Parent: {{ $parentService->title }})</h4>
    <form action="{{ route('child-services.update', $childService->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $childService->title }}" required>
        </div>
        <div class="mb-3">
            <label for="service_type" class="form-label">Service Type</label>
            <input type="text" class="form-control" id="service_type" name="service_type" value="{{ $childService->service_type }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5" required>{{ $childService->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            @if ($childService->image)
                <img src="{{ asset('assets/services/' . $childService->image) }}" alt="Service Image" width="100">
            @endif
            <input type="file" class="form-control" id="image" name="image">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection