@extends('layouts.master')

@section('content')

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_5.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate mb-0 text-center">
        <p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span>All Blogs <i class="fa fa-chevron-right"></i></span></p>
        <h1 class="mb-0 bread">Blogs</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
  <div class="container">
    <div class="row d-flex">
      @foreach($blogs as $blog)
      <div class="col-md-4 d-flex ftco-animate">
				<div class="blog-entry justify-content-end rounded">
					<div class="text text-center bg-white p-2">
            <a href="{{ url('/blog-' . $blog->id) }}" class="block-20 img"
              style="border-radius: 15px;background-image: url(@if($blog->image) '{{ asset('assets/blogs/' . $blog->image) }}' @else '{{ asset('images/blogs/default.jpg') }}' @endif);">
            </a>
            <h3 class="heading mb-3"><a href="{{ url('/blog-' . $blog->id) }}">{{ $blog->title }}</a></h3>
            <p>{{ Str::limit($blog->summary, 70) }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Custom Pagination -->
    @include('pagination.custom-pagination', ['paginator' => $blogs])
  </div>
</section>

@endsection