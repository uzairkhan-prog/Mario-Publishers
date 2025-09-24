@extends('layouts.master')

@section('content')

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_5.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate mb-0 text-center">
        <p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span class="mr-2"><a href="{{ url('/blogs') }}">Blog <i class="fa fa-chevron-right"></i></a></span> <span>{{ $blog->title }} <i class="fa fa-chevron-right"></i></span></p>
        <h1 class="mb-0 bread">Blog</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section ftco-degree-bg bg-white">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 ftco-animate bg-light">
        @if($blog->image)
        <img src="{{ asset('assets/blogs/' . $blog->image) }}" alt="{{ $blog->title }}" class="img-fluid">
        @endif
        <h2 class="mb-3">{{ $blog->title }}</h2>
        <div class="px-3">
          {!! $blog->description !!}
        </div>
        <!-- <p>{{ $blog->summary }}</p> -->
      </div>

      <!-- .col-md-8 -->
      <div class="col-lg-4 sidebar pl-lg-5 ftco-animate">
        <div class="sidebar-sticky">
          <div class="sidebar-box ftco-animate p-4">
            <div class="categories">
              <h3>Services</h3>
              @foreach ($services as $service)
              <li><a href="{{ url('/service-' . $service->id) }}">{{ $service->title }} <span class="fa fa-chevron-right"></span></a></li>
              @endforeach
            </div>
          </div>

          <div class="sidebar-box ftco-animate p-4">
            <h3>Recent Blog</h3>
            @foreach($latestBlogs as $latest)
            <div class="block-21 mb-4 d-flex">
              <a href="{{ route('blog.show', $latest->id) }}" class="blog-img mr-4" style="background-image: url('{{ asset('assets/blogs/' . $latest->image) }}');" alt="{{ $latest->title }}"></a>
              <div class="text">
                <h3 class="heading">
                  <a href="{{ route('blog.show', $latest->id) }}">{{ Str::limit($latest->title, 30) }}</a>
                </h3>
              </div>
            </div>
            @endforeach
          </div>

          <div class="sidebar-box ftco-animate p-4">
            <h3>Tag Cloud</h3>
            <div class="tagcloud">
              <a href="#" class="tag-cloud-link">books</a>
              <a href="#" class="tag-cloud-link">genres</a>
              <a href="#" class="tag-cloud-link">romance</a>
              <a href="#" class="tag-cloud-link">personal</a>
              <a href="#" class="tag-cloud-link">business</a>
              <a href="#" class="tag-cloud-link">computer</a>
              <a href="#" class="tag-cloud-link">house</a>
              <a href="#" class="tag-cloud-link">technology</a>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
@endsection