@extends('layouts.master')

@section('content')

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_5.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate mb-0 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span>All Services <i class="fa fa-chevron-right"></i></span></p>
                <h1 class="mb-0 bread">Services</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section section-services">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-md-10 col-lg-8">
                <div class="header-section">
                    <h2 class="title">Our Services</h2>
                    <p class="description">We provide comprehensive book publishing solutions designed to bring your ideas to life. We offer tailored solutions to meet the unique needs, helping your story reach its full potential.</p>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($services as $index => $service)
            <div class="col-md-6 col-lg-4">
                <div class="single-service">
                    <div class="services-content">
                        <span class="icon">
                            @if($service->image)
                            <img src="{{ asset('assets/services/' . $service->image) }}" class="img-fluid" alt="{{ $service->title }}">
                            @else
                            <i class="fa fa-folder"></i>
                            @endif
                        </span>
                        <h3 class="title">{{ $service->title }}</h3>
                        <p class="description">{{ Str::limit($service->summary, 50) }}</p>
                        <a href="{{ url('/service-' . $service->id) }}" class="learn-more">
                            Read More
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                    <span class="circle-before"></span>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Custom Pagination -->
        @include('pagination.custom-pagination', ['paginator' => $services])
    </div>
</section>

@endsection