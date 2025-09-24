<!DOCTYPE html>
<html lang="en">

<head>
	<!-- Basic Page Needs
    ================================================== -->
	<meta charset="utf-8">
	<title>Mario Publishers</title>

	<!-- Mobile Specific Metas
    ================================================== -->
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="Mario Publishers: World Wild Book Publishing, providing a diverse range of titles in health care and medical fields.">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
	<meta name="author" content="Mario Publishers">
	<meta name="generator" content="Mario Publishers">

	<!-- SEO Meta Tags -->
	<meta name="keywords" content="book publishing, Mario, health care books, medical publishing, educational resources, literary works, book distribution">
	<meta name="robots" content="index, follow">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="canonical" href="{{ url('/') }}" />

	<!-- Open Graph Meta Tags -->
	<meta property="og:title" content="Mario Publishers">
	<meta property="og:description" content="Discover a wide selection of health care and medical books from Mario Publishers.">
	<meta property="og:image" content="{{ asset('images/thumbnail.jpg') }}">
	<meta property="og:url" content="{{ url('/') }}">
	<meta property="og:type" content="website">

	<!-- Twitter Card Meta Tags -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="Mario Publishers">
	<meta name="twitter:description" content="Explore our collection of health care and medical titles.">
	<meta name="twitter:image" content="{{ asset('images/thumbnail.jpg') }}">

	<!-- Theme meta -->
	<meta name="theme-name" content="Mario Publishers" />

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo/Favicon.png') }}" />

	<!-- Mario Publishers Stylesheet -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

	<link rel="stylesheet" href="{{ asset('css/animate.css') }}">

	<link rel="preload" href="{{ asset('css/owl.carousel.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/owl.carousel.min.css') }}" rel="stylesheet">
	</noscript>

	<link rel="preload" href="{{ asset('css/owl.theme.default.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/owl.theme.default.min.css') }}" rel="stylesheet">
	</noscript>

	<link rel="preload" href="{{ asset('css/magnific-popup.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/magnific-popup.css') }}" rel="stylesheet">
	</noscript>

	<link rel="preload" href="{{ asset('css/flaticon.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/flaticon.css') }}" rel="stylesheet">
	</noscript>

	<link rel="preload" href="{{ asset('css/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/style.css') }}" rel="stylesheet">
	</noscript>

	<link rel="preload" href="{{ asset('css/custom.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/custom.css') }}" rel="stylesheet">
	</noscript>

	<link rel="preload" href="{{ asset('css/portfolio.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/portfolio.css') }}" rel="stylesheet">
	</noscript>

	<link rel="preload" href="{{ asset('css/tab.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/tab.css') }}" rel="stylesheet">
	</noscript>

	<link rel="preload" href="{{ asset('css/slider-section.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/slider-section.css') }}" rel="stylesheet">
	</noscript>

	<link rel="preload" href="{{ asset('css/mega-menu.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link href="{{ asset('css/mega-menu.css') }}" rel="stylesheet">
	</noscript>

</head>

<body id="top">

	<header class="bg-white">

		<!-- Top Header start -->
		<div class="container-fluid py-3 px-5">
			<div class="row justify-content-between">
				<div class="col-md-8 order-md-last">
					<div class="row">
						<div class="col-md-6 text-center">
							<a class="navbar-brand" href="{{ url('/') }}">
								<img src="{{ asset('images/logo/Logo.png') }}" class="img-fluid logo" alt="Logo">
							</a>
						</div>
						<div class="col-md-6 d-md-flex justify-content-end mb-md-0 mb-3 align-self-center top-quote-btn-col-mob">
							<a href="{{ url('/contact') }}" class="btn btn-primary btn-custom">
								Get a Quote
								<span class="fa fa-arrow-right"></span>
							</a>
						</div>
					</div>
				</div>
				<div class="col-md-4 d-flex align-self-center">
					<div class="social-media">
						<p class="mb-0 d-flex">
							<a href="https://www.facebook.com/people/Mario-Publishers/61571149905021/" class="d-flex align-items-center justify-content-center" target="_blank"><span
									class="fa fa-facebook"><i class="sr-only">Facebook</i></span></a>
							<a href="https://www.instagram.com/mario_publishers/?fbclid=IwZXh0bgNhZW0CMTEAAR0YeKDzy5_s436FqeMhFOfSH9V-k_A0qc61PT9JIjSsEuuMIVfpHdSjD_Q_aem__PM0PZATe7a6s7J1RMVoaw" class="d-flex align-items-center justify-content-center" target="_blank"><span
									class="fa fa-instagram"><i class="sr-only">Instagram</i></span></a>
							<a href="https://www.tiktok.com/@mariopublishers" class="d-flex align-items-center justify-content-center" target="_blank">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" height="20">
									<path d="M448 209.9a210.1 210.1 0 0 1 -122.8-39.3V349.4A162.6 162.6 0 1 1 185 188.3V278.2a74.6 74.6 0 1 0 52.2 71.2V0l88 0a121.2 121.2 0 0 0 1.9 22.2h0A122.2 122.2 0 0 0 381 102.4a121.4 121.4 0 0 0 67 20.1z" fill="#ffffff"></path>
								</svg>
							</a>
						</p>
					</div>
				</div>
			</div>
		</div>
		<!-- Top Header end -->

		<!-- Navbar start -->
		<!-- <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
		<div class="container-fluid">

			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
				aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="fa fa-bars"></span> Menu
			</button>
			<div class="collapse navbar-collapse" id="ftco-nav">
				<ul class="navbar-nav m-auto">
					<li class="nav-item {{ request()->is('/') ? 'active' : '' }}"><a href="{{ url('/') }}" class="nav-link">Home</a></li>
					<li class="nav-item {{ request()->is('about') ? 'active' : '' }}"><a href="{{ url('/about') }}" class="nav-link">About</a></li>
					<li class="nav-item {{ request()->is('services') ? 'active' : '' }}"><a href="{{ url('/services') }}" class="nav-link">Services</a></li>
					<li class="nav-item {{ request()->is('blogs') ? 'active' : '' }}"><a href="{{ url('/blogs') }}" class="nav-link">Blogs</a></li>
					<li class="nav-item {{ request()->is('portfolio') ? 'active' : '' }}"><a href="{{ url('/portfolio') }}" class="nav-link">Portfolio</a></li>
					<li class="nav-item {{ request()->is('contact') ? 'active' : '' }}"><a href="{{ url('/contact') }}" class="nav-link">Contact</a></li>
				</ul>
			</div>
		</div>
	</nav> -->
		<!-- Navbar end -->

		<!-- Mega Menu start -->
		<div class="header-mega-menu text-center">
			<div class="container">
				<div class="row v-center">
					<div class="col-lg-12">
						<!-- menu start here -->
						<div class="header-item item-center">
							<div class="menu-overlay"></div>
							<nav>
								<div class="navbar">
									<div class="nav-links">
										<!-- <div class="sidebar-logo">
											<span class="logo-name">Logo</span>
											<i class='bx bx-x'></i>
										</div> -->
										<ul class="links">
											<li><a href="{{ url('/') }}">HOME</a></li>
											<li><a href="{{ url('/about') }}">ABOUT</a></li>
											<li class="position">
												<a href="{{ url('/services') }}">SERVICES</a>
												<i class='fa fa-angle-down'></i>
												<ul class="htmlCss-sub-menu sub-menu">
													<h4><a class="title" href="{{ url('/services') }}">All Services</a></h4>
													@foreach($services as $service)
													<li>
														@if($service->children->count() < 1)
															<a href="{{ url('/service-' . $service->id) }}">{{ $service->title }}</a>
															@endif
															@if($service->children->count() > 0)
															<!-- Show 'More' dropdown only if there are child services -->
													<li class="more">
														<span><a href="{{ url('/service-' . $service->id) }}">{{ $service->title }}</a>
															<i class='fa fa-chevron-right' style="font-size: 12px;"></i>
														</span>
														<ul class="more-sub-menu sub-menu">
															@foreach($service->children as $child)
															<li><a href="{{ url('/service-' . $child->id) }}">{{ $child->title }}</a></li>
															@endforeach
														</ul>
													</li>
													@endif
											</li>
											@endforeach
										</ul>
										</li>
										<li>
											<a href="{{ url('/portfolio') }}">PORTFOLIO</a>
											<i class='fa fa-angle-down'></i>
											<ul class="js-sub-menu sub-menu">
												<div class="book-wrapper">
													@foreach($portfolios->take(12) as $portfolio)
													<a href="{{ url('/portfolio') }}">
														<div class="book-items" data-aos="fade-up" data-aos-duration="800">
															<div class="main-book-wrap">
																<div class="book-cover">
																	<div class="book-inside"></div>
																	<div class="book-image">
																		@if($portfolio->image)
																		<img
																			src="{{ asset('assets/portfolios/' . $portfolio->image) }}"
																			alt="{{ $portfolio->title }}"
																			loading="lazy">
																		@else
																		<img
																			src="{{ asset('images/portfolios/default.jpg') }}"
																			alt="Default image"
																			loading="lazy">
																		@endif
																		<div class="effect"></div>
																		<div class="light"></div>
																	</div>
																</div>
															</div>
														</div>
													</a>
													@endforeach
												</div>
											</ul>
										</li>
										<li><a href="{{ url('/blogs') }}">BLOGS</a></li>
										<li><a href="{{ url('/contact') }}">CONTACT</a></li>
										</ul>
									</div>
									<div class="search-box">
										<i class='bx bx-search'></i>
										<div class="input-box">
											<input type="text" placeholder="Search...">
										</div>
									</div>
								</div>
							</nav>
						</div>
						<!-- menu end here -->
					</div>
				</div>
			</div>
		</div>
		<!-- Mega Menu end -->

	</header>