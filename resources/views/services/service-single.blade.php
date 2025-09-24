@extends('layouts.master')

@section('content')

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_5.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate mb-0 text-center">
        <p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span class="mr-2"><a href="{{ url('/services') }}">Service <i class="fa fa-chevron-right"></i></a></span> <span>{{ $service->getBreadcrumbTitle() }} <i class="fa fa-chevron-right"></i></span></p>
        <h1 class="mb-0 bread">Service</h1>
      </div>
    </div>
  </div>
</section>

<!-- Service Details Section -->
<section id="service-details" class="service-details section">

  <div class="container custom-container">

    <div class="row gy-5">

      <div class="col-lg-3" data-aos="fade-up" data-aos-delay="100">

        <div class="sidebar-sticky">
          <div class="service-box">
            <h4>Serices List</h4>
            <div class="services-list">
              @foreach ($services as $singleService)
              <a href="{{ url('/service-' . $singleService->id) }}" class="{{ Request::url() == url('/service-' . $singleService->id) ? 'active' : '' }}">
                <span><i class="fa fa-arrow-right"></i> {{ $singleService->title }}</span>
              </a>
              @endforeach
            </div>
          </div><!-- End Services List -->

          <div class="service-box">
            <img src="{{ asset('images/services/des-3.jpg') }}" class="img-fluid rounded" alt="{{ $service->title }}">
          </div><!-- End Services List -->

          <div class="help-box d-flex flex-column justify-content-center align-items-center">
            <i class="fa fa-phone help-icon"></i>
            <h4>Have a Question?</h4>
            <p class="d-flex align-items-center mt-2 mb-0"><i class="bi bi-telephone me-2"></i> <span>+1 5589 55488 55</span></p>
            <p class="d-flex align-items-center mt-1 mb-0"><i class="bi bi-envelope me-2"></i> <a href="mailto:contact@example.com">contact@example.com</a></p>
          </div>
        </div>

      </div>

      <div class="col-lg-9 ps-lg-5" data-aos="fade-up" data-aos-delay="200">
        <h3 class="service-title">{{ $service->getBreadcrumbTitle() }}</h3>
        @if($service->image)
        <img src="{{ asset('assets/services/' . $service->image) }}" alt="{{ $service->title }}" class="img-fluid services-img">
        @endif
        <div style="padding: 20px; background-color: #f9f9f9; border: 1px solid #ddd; border-radius: 10px; margin-top: 20px;">
          {!! $service->description !!}
        </div>
      </div>

    </div>

  </div>

</section>

@if($service->parent_id == null && $service->children->count() > 0)
<section class="ftco-section section-services">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-md-10 col-lg-8">
        <div class="header-section">
          <h2 class="title">Child Services</h2>
        </div>
      </div>
    </div>
    <div class="row">
      @foreach($service->children as $child_service)
      <div class="col-md-6 col-lg-4">
        <div class="single-service">
          <div class="services-content">
            <span class="icon">
              @if($child_service->image)
              <img src="{{ asset('assets/services/' . $child_service->image) }}" class="img-fluid" alt="{{ $child_service->title }}">
              @else
              <i class="fa fa-folder"></i>
              @endif
            </span>
            <h3 class="title">{{ $child_service->title }}</h3>
            <p class="description">{{ Str::limit($child_service->summary, 50) }}</p>
            <a href="{{ url('/service-' . $child_service->id) }}" class="learn-more">
              Read More
              <i class="fa fa-arrow-right"></i>
            </a>
          </div>
          <span class="circle-before"></span>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@endsection