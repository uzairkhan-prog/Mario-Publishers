@extends('layouts.master')

@section('content')

<section class="hero-wrap" data-stellar-background-ratio="0.5">
	<video autoplay muted loop playsinline class="video-background">
		<source src="images/banner-videos/Mario%20Banner%20Dance.mp4" type="video/mp4">
		Your browser does not support the video tag.
	</video>
	<!-- <div class="overlay"></div> -->
	<div class="container">
		<div class="row no-gutters slider-text align-items-center">
			<div class="col-md-8 ftco-animate d-flex align-items-end">
				<div class="text w-100">
					<h2>Your Gateway to Exceptional</h2>
					<h1 class="mb-4">Book Publishing!</h1>
					<p class="mb-4">Our goal is to help you create a polished book that resonates with readers and stands out in the market.</p>
					<p>
						<a href="{{ url('/portfolio') }}" class="btn btn-primary py-3 px-4 btn-custom">View All Books</a>
						<a href="{{ url('/services') }}" class="btn btn-white py-3 px-4 btn-custom">Explore Now</a>
					</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section ftco-no-pt mt-5 mt-md-0 border-top border-danger">
	<div class="container">
		<div class="row">

			@foreach($services->take(4) as $index => $service)
			<div class="col-md-3 d-flex align-items-stretch ftco-animate">
				<div class="services-2 text-center">
					@if($service->image)
					<img src="{{ asset('images/services/' . $service->image) }}" class="custom-block-image img-fluid" alt="{{ $service->title }}">
					@else
					<img src="{{ asset('images/services/default.jpg') }}" class="custom-block-image img-fluid" alt="Default image">
					@endif
					<h2><a href="{{ url('/service-' . $service->id) }}">{{ $service->title }}</a></h2>
					<!-- <p>{{ Str::limit($service->summary, 30) }}</p> -->
				</div>
			</div>
			@endforeach

		</div>
	</div>
</section>

<section class="ftco-counter ftco-section ftco-no-pt ftco-no-pb img bg-green" id="section-counter">
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-lg-4 justify-content-center counter-wrap ftco-animate">
				<div class="block-18 py-4 mb-4">
					<div class="text align-items-center">
						<strong class="number" data-number="10">10</strong>
						<i class="fa fa-plus"></i>
						<span>Years Of Experience</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-4 justify-content-center counter-wrap ftco-animate">
				<div class="block-18 py-4 mb-4">
					<div class="text align-items-center">
						<strong class="number" data-number="65000">65000</strong>
						<i class="fa fa-plus"></i>
						<span>ACTIVE READERS</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-4 justify-content-center counter-wrap ftco-animate">
				<div class="block-18 py-4 mb-4">
					<div class="text align-items-center">
						<strong class="number" data-number="3000">3000</strong>
						<i class="fa fa-plus"></i>
						<span>Books Written</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="gray-bg mobile-view-tab">
	<div class="container">

		<div class="row tab-list" data-aos="fade-up">
			<div class="topic">BESTSELLERS</div>

			<div class="content">
				<input type="radio" name="slider" id="fiction">
				<input type="radio" name="slider" id="non-fiction">
				<input type="radio" name="slider" id="beauty">
				<input type="radio" name="slider" id="bussiness">
				<input type="radio" name="slider" checked id="fantasy">

				<div class="list">
					<label for="fiction" class="fiction">
						<span>Fiction</span>
					</label>
					<label for="non-fiction" class="non-fiction">
						<span>Non Fiction</span>
					</label>
					<label for="beauty" class="beauty">
						<span>Beauty</span>
					</label>
					<label for="bussiness" class="bussiness">
						<span>Business</span>
					</label>
					<label for="fantasy" class="fantasy">
						<span>Children</span>
					</label>
					<div class="slider"></div>
				</div>

				<div class="text-content">
					<div class="fiction text" data-aos="zoom-in" data-aos-delay="100">
						<div class="title">Fiction</div>
						<img src="images/books/Fiction/Fiction_1.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/Fiction/Fiction_2.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/Fiction/Fiction_3.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>Explore captivating worlds through our fiction books, where expertly crafted characters and immersive plots take readers on unforgettable journeys, blending creativity with compelling storytelling to engage and inspire.</p>
					</div>
					<div class="non-fiction text" data-aos="zoom-in" data-aos-delay="100">
						<div class="title">Non Fiction</div>
						<img src="images/books/Non-Fiction/Non_fiction_1.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/Non-Fiction/Non_fiction_2.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/Non-Fiction/Non_fiction_3.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>From insightful biographies to thought-provoking narratives, our non-fiction books offer valuable knowledge, practical advice, and real-world inspiration, delivering expert content that educates and empowers readers.</p>
					</div>
					<div class="beauty text" data-aos="zoom-in" data-aos-delay="100">
						<div class="title">Beauty</div>
						<img src="images/books/Beauty/Beauty_1.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/Beauty/Beauty_2.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/Beauty/Beauty_3.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>The art of beauty through our collection of carefully curated books. Each book is designed to inspire confidence, enhance your well-being, and celebrate the essence of personal beauty.</p>
					</div>
					<div class="bussiness text" data-aos="zoom-in" data-aos-delay="100">
						<div class="title">Business</div>
						<img src="images/books/Bussiness/Business_1.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/Bussiness/Business_2.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/Bussiness/Business_3.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>Discover the potential for success with our business books, packed with proven strategies, innovative ideas, and expert advice, helping entrepreneurs and professionals navigate challenges and achieve their goals.</p>
					</div>
					<div class="fantasy text" data-aos="zoom-in" data-aos-delay="100">
						<div class="title">Children</div>
						<img src="images/books/children/children_1.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/children/children_2.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="images/books/children/children_3.jpg" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>Introduce young readers to exciting adventures and valuable lessons through our children’s books, designed to foster curiosity, imagination, and learning, while nurturing a lifelong love for reading.</p>
					</div>
				</div>
			</div>
		</div>

	</div>
</section>

<section class="gray-bg zoom-images-section py-5">
	<div id="zoom-images"></div>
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
			@foreach($services->take(6) as $index => $service)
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
						<p class="description">{{ Str::limit($service->summary, 90) }}</p>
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
		<div class="col-lg-12">
			<div class="text-center pt-5">
				<a href="{{ url('/services') }}" class="btn btn-white py-3 px-5 btn-custom">All Services</a>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section custom-about custom-bg">
	<div class="container">
		<div class="contentLeft">
			<div class="row">
				<div class="imgWrapper popp-zoom-img">
					<img src="{{ asset('images/about/banner-about-1.jpg') }}" alt="About Us" loading="lazy">
				</div>
				<div class="imgWrapper popp-zoom-img">
					<img src="{{ asset('images/about/banner-about-2.jpg') }}" alt="About Us" loading="lazy">
				</div>
				<div class="imgWrapper popp-zoom-img">
					<img src="{{ asset('images/about/banner-about-3.jpg') }}" alt="About Us" loading="lazy">
				</div>
				<div class="imgWrapper popp-zoom-img">
					<img src="{{ asset('images/about/banner-about-4.jpg') }}" alt="About Us" loading="lazy">
				</div>
			</div>
		</div>
		<div class="contentRight">
			<div class="content">
				<h4>Welcome To Mario Publishers Company</h4>
				<!-- <h3>Crafted by Authors, for Authors</h3> -->
				<p>At Mario Publishers, we are dedicated to turning your ideas into professionally published books. Our team provides expert services in writing, design, and marketing, tailored to bring your vision to life.</p>
				<p>We offer a complete range of publishing services, including writing, editing, and formatting. Our goal is to help you create a polished book that resonates with readers and stands out in the market.</p>
				<p>With a focus on quality and creativity, we ensure each book we publish gets the attention it deserves. We work closely with authors to make their stories shine through expert craftsmanship.</p>
				<p>We also understand the importance of reaching the right audience. Through targeted marketing strategies and innovative book trailers, we help promote your book and expand its presence in the market.</p>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section ftco-no-pt bg-white">
	<div class="container px-md-4">
		<div class="row justify-content-center py-5 mb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<span class="subheading">Books</span>
				<h2>New Release</h2>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 col-lg-4 d-flex">
				<div class="book-wrap popp-zoom-img d-lg-flex">
					<div class="img d-flex justify-content-end" style="background-size: cover; background-image: url(images/books/1.jpg);">
						<div class="in-text">
							<a href="#" class="icon d-flex align-items-center justify-content-center"
								data-toggle="tooltip" data-placement="left" title="Quick View">
								<span class="flaticon-search"></span>
							</a>
						</div>
					</div>
					<div class="text p-4">
						<h2><a href="#">legende Paul Thibault</a></h2>
						<span class="position">By Annie Bacon</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-4 d-flex">
				<div class="book-wrap popp-zoom-img d-lg-flex">
					<div class="img d-flex justify-content-end" style="background-size: cover; background-image: url(images/books/2.jpg);">
						<div class="in-text">
							<a href="#" class="icon d-flex align-items-center justify-content-center"
								data-toggle="tooltip" data-placement="left" title="Quick View">
								<span class="flaticon-search"></span>
							</a>
						</div>
					</div>
					<div class="text p-4">
						<h2><a href="#">I Am Diosa</a></h2>
						<span class="position">By Christine Gutierrez</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-4 d-flex">
				<div class="book-wrap popp-zoom-img d-lg-flex">
					<div class="img d-flex justify-content-end" style="background-size: cover; background-image: url(images/books/3.jpg);">
						<div class="in-text">
							<a href="#" class="icon d-flex align-items-center justify-content-center"
								data-toggle="tooltip" data-placement="left" title="Quick View">
								<span class="flaticon-search"></span>
							</a>
						</div>
					</div>
					<div class="text p-4">
						<h2><a href="#">A Garden to Save the Birds</a></h2>
						<span class="position">By Wendy McClure</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-4 d-flex">
				<div class="book-wrap popp-zoom-img d-lg-flex">
					<div class="img d-flex justify-content-end" style="background-size: cover; background-image: url(images/books/4.jpg);">
						<div class="in-text">
							<a href="#" class="icon d-flex align-items-center justify-content-center"
								data-toggle="tooltip" data-placement="left" title="Quick View">
								<span class="flaticon-search"></span>
							</a>
						</div>
					</div>
					<div class="text p-4 order-md-first">
						<h2><a href="#">The Highly Paid Expert</a></h2>
						<span class="position">By Debbie Allen</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-4 d-flex">
				<div class="book-wrap popp-zoom-img d-lg-flex">
					<div class="img d-flex justify-content-end" style="background-size: cover; background-image: url(images/books/5.jpg);">
						<div class="in-text">
							<a href="#" class="icon d-flex align-items-center justify-content-center"
								data-toggle="tooltip" data-placement="left" title="Quick View">
								<span class="flaticon-search"></span>
							</a>
						</div>
					</div>
					<div class="text p-4 order-md-first">
						<h2><a href="#">The Trouble with Good Ideas</a></h2>
						<span class="position">By Amanda Panitch</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-4 d-flex">
				<div class="book-wrap popp-zoom-img d-lg-flex">
					<div class="img d-flex justify-content-end" style="background-size: cover; background-image: url(images/books/6.jpg);">
						<div class="in-text">
							<a href="#" class="icon d-flex align-items-center justify-content-center"
								data-toggle="tooltip" data-placement="left" title="Quick View">
								<span class="flaticon-search"></span>
							</a>
						</div>
					</div>
					<div class="text p-4 order-md-first">
						<h2><a href="#">No One Man Should Have All That Power</a></h2>
						<span class="position">By Amos Barshad</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- <section class="ftco-section testimony-section ftco-no-pb">
	<div class="img img-bg border" style="background-image: url(images/bg_4.jpg);"></div>
	<div class="overlay"></div>
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
				<span class="subheading">Testimonial</span>
				<h2 class="mb-3">Kinds Words From Clients</h2>
			</div>
		</div>
		<div class="row ftco-animate">
			<div class="col-md-12">
				<div class="carousel-testimony owl-carousel ftco-owl">
					<div class="item">
						<div class="testimony-wrap py-4">
							<div class="icon d-flex align-items-center justify-content-center"><span
									class="fa fa-quote-left"></div>
							<div class="text">
								<p class="mb-4">"Working with Mario Publishers has been an absolute pleasure. Their attention to detail and dedication to my vision were exceptional. Highly recommend!"
								</p>
								<div class="d-flex align-items-center">
									<div class="user-img" style="background-image: url(images/testimonial/1.jpg)"></div>
									<div class="pl-3">
										<p class="name">Sarah M.</p>
										<span class="position">Author of The Hidden Truth</span>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="item">
						<div class="testimony-wrap py-4">
							<div class="icon d-flex align-items-center justify-content-center"><span
									class="fa fa-quote-left"></div>
							<div class="text">
								<p class="mb-4">"I couldn't have asked for a better publishing partner. Mario Publishers not only provided high-quality services but also worked closely with me to ensure my book was polished and ready for the market."</p>
								<div class="d-flex align-items-center">
									<div class="user-img" style="background-image: url(images/testimonial/2.jpg)"></div>
									<div class="pl-3">
										<p class="name">Amanda P.</p>
										<span class="position">The Trouble with Good Ideas</span>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="item">
						<div class="testimony-wrap py-4">
							<div class="icon d-flex align-items-center justify-content-center"><span
									class="fa fa-quote-left"></div>
							<div class="text">
								<p class="mb-4">"Mario Publishers made the entire publishing process seamless. The team’s expertise in marketing also helped my book reach a much wider audience. Truly a fantastic experience!"</p>
								<div class="d-flex align-items-center">
									<div class="user-img" style="background-image: url(images/testimonial/6.jpg)"></div>
									<div class="pl-3">
										<p class="name">Christine G.</p>
										<span class="position">I am Diosa</span>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="item">
						<div class="testimony-wrap py-4">
							<div class="icon d-flex align-items-center justify-content-center"><span
									class="fa fa-quote-left"></div>
							<div class="text">
								<p class="mb-4">"The team at Mario Publishers brought my vision of Legende Paul Thibault to life in ways I never imagined. I’m proud to have partnered with them!"</p>
								<div class="d-flex align-items-center">
									<div class="user-img" style="background-image: url(images/testimonial/4.jpg)"></div>
									<div class="pl-3">
										<p class="name">Annie B.</p>
										<span class="position">Author of Legende Paul Thibault</span>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="item">
						<div class="testimony-wrap py-4">
							<div class="icon d-flex align-items-center justify-content-center"><span
									class="fa fa-quote-left"></div>
							<div class="text">
								<p class="mb-4">"Mario Publishers made the entire publishing experience smooth and enjoyable. Their professional approach and marketing support helped my message resonate with readers."</p>
								<div class="d-flex align-items-center">
									<div class="user-img" style="background-image: url(images/testimonial/5.jpg)"></div>
									<div class="pl-3">
										<p class="name">Amos B.</p>
										<span class="position">Author of A Garden to Save the Birds</span>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="item">
						<div class="testimony-wrap py-4">
							<div class="icon d-flex align-items-center justify-content-center"><span
									class="fa fa-quote-left"></div>
							<div class="text">
								<p class="mb-4">"I’m beyond grateful for the exceptional service provided by Mario Publishers. Their attention to detail and creative approach made all the difference."</p>
								<div class="d-flex align-items-center">
									<div class="user-img" style="background-image: url(images/testimonial/3.jpg)"></div>
									<div class="pl-3">
										<p class="name">Wendy M.C.</p>
										<span class="position">Author of No One Man Should Have All Power</span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section> -->

<section class="bg-theme-color">
	<div class="container-fluid base-template">
		<div class="wrapper base-template__wrapper">

			<div class="base-template__content">
				<div class="horizontal-ticker">

					<!-- Horizontal Ticker: Slider RTL -->

					<div id="horizontal-ticker-rtl" class="swiper horizontal-ticker__slider">
						<div class="swiper-wrapper">

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/1.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/1.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/2.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/2.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/3.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/3.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/4.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/4.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/5.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/5.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/6.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/6.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/7.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/7.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/8.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/8.jpg') }}" alt="Auth Images">
							</div>

						</div>
					</div>

					<!-- Horizontal Ticker: Slider LTR -->

					<div id="horizontal-ticker-ltr" class="swiper horizontal-ticker__slider">
						<div class="swiper-wrapper">

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/9.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/9.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/10.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/10.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/11.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/11.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/12.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/12.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/13.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/13.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/14.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/14.jpg') }}" alt="Auth Images">
							</div>

							<div class="swiper-slide horizontal-ticker__slide">
								<img src="{{ asset('images/testimonial/15.jpg') }}" alt="Auth Images">
								<img src="{{ asset('images/testimonial/15.jpg') }}" alt="Auth Images">
							</div>

						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section bg-light">
	<div class="container">
		<div class="row justify-content-center mb-5">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<span class="subheading">Blog</span>
				<h2>Recent Blog</h2>
			</div>
		</div>
		<div class="row d-flex">
			@foreach($blogs->take(3) as $blog)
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
	</div>
</section>

<script>
	document.addEventListener('DOMContentLoaded', () => {
		const quickViewModal = document.getElementById('quickViewModal');
		quickViewModal.addEventListener('show.bs.modal', function(event) {
			const button = event.relatedTarget; // Button that triggered the modal
			const title = button.getAttribute('data-title');
			const author = button.getAttribute('data-author');
			const image = button.getAttribute('data-image');

			// Update modal content
			document.getElementById('quickViewTitle').textContent = title;
			document.getElementById('quickViewAuthor').textContent = author;
			document.getElementById('quickViewImage').setAttribute('src', image);
		});
	});

	document.addEventListener("DOMContentLoaded", function() {
		const swiper = new Swiper(".swiper-container", {
			loop: true,
			autoplay: {
				delay: 1500,
				disableOnInteraction: true
			},
			keyboard: {
				enabled: true,
				onlyInViewport: true
			},
			navigation: {
				nextEl: ".swiper-button-next",
				prevEl: ".swiper-button-prev"
			},
			effect: "slide"
		});
	});

	/* Start Custom Fly Zoom Images JS */
	const IMAGES = [{
			"name": "Amazon",
			"url": "{{ asset('images/publihsers-logos/Amazon.png') }}"
		},
		{
			"name": "Apple Books",
			"url": "{{ asset('images/publihsers-logos/Apple-Books.png') }}"
		},
		{
			"name": "Baker & Taylor",
			"url": "{{ asset('images/publihsers-logos/Baker-and-Taylor.png') }}"
		},
		{
			"name": "Barnes & Noble",
			"url": "{{ asset('images/publihsers-logos/Barnes-and-Noble.png') }}"
		},
		{
			"name": "Blooms Burry",
			"url": "{{ asset('images/publihsers-logos/blooms-burry.png') }}"
		},
		{
			"name": "Borrow Box",
			"url": "{{ asset('images/publihsers-logos/Borrow-Box.png') }}"
		},
		{
			"name": "Clud Library",
			"url": "{{ asset('images/publihsers-logos/Clud-Library.png') }}"
		},
		{
			"name": "Create Space",
			"url": "{{ asset('images/publihsers-logos/Create-Space.png') }}"
		},
		{
			"name": "Evarand",
			"url": "{{ asset('images/publihsers-logos/Evarand.png') }}"
		},
		{
			"name": "HOOPLA",
			"url": "{{ asset('images/publihsers-logos/HOOPLA.png') }}"
		},
		{
			"name": "Ingram Spark",
			"url": "{{ asset('images/publihsers-logos/Ingram-Spark.png') }}"
		},
		{
			"name": "Kobo",
			"url": "{{ asset('images/publihsers-logos/Kobo.png') }}"
		},
		{
			"name": "ll",
			"url": "{{ asset('images/publihsers-logos/ll.png') }}"
		},
		{
			"name": "LuLu",
			"url": "{{ asset('images/publihsers-logos/LuLu.png') }}"
		},
		{
			"name": "Palace Marketplace",
			"url": "{{ asset('images/publihsers-logos/Palace-Marketplace.png') }}"
		},
		{
			"name": "Rakuten Boko",
			"url": "{{ asset('images/publihsers-logos/Rakuten-Boko.png') }}"
		},
		{
			"name": "Scribo",
			"url": "{{ asset('images/publihsers-logos/Scribo.png') }}"
		},
		{
			"name": "Smashwords",
			"url": "{{ asset('images/publihsers-logos/Smashwords.png') }}"
		},
		{
			"name": "tolino",
			"url": "{{ asset('images/publihsers-logos/tolino.png') }}"
		},
		{
			"name": "Vivlio",
			"url": "{{ asset('images/publihsers-logos/Vivlio.png') }}"
		}
	];

	const OFFSET_CENTER = 300; // distance from center for inistal image position
	const OFFSET_CORNER = 300; // offset from corners
	const MAX_IMAGES = 15;
	const MIN_SCALE = 5;
	const MAX_SCALE = 50;
	const MIN_SPEED = 5000;
	const MAX_SPEED = 10000;
	const IMAGE_START_DELAY = 0;
	const IMAGE_CREATION_INTERVAL = 100;

	const imagesWrapperEl = document.querySelector("#zoom-images");
	const displayedIMAGES = new Set();

	// utility - get random number between range
	function getRandomNumber(min, max) {
		return Math.floor(Math.random() * (max - min + 1)) + min;
	}

	function calculateDistance(x1, y1, x2, y2) {
		return Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2));
	}

	function getNearestEdge(x, y) {
		const edges = [{
				x: 0,
				y: y
			}, // Left edge
			{
				x: window.innerWidth,
				y: y
			}, // Right edge
			{
				x: x,
				y: 0
			}, // Top edge
			{
				x: x,
				y: window.innerHeight
			} // Bottom edge
		];

		let minDistance = Infinity;
		let nearestEdge = null;

		edges.forEach(edge => {
			const distance = calculateDistance(x, y, edge.x, edge.y);
			if (distance < minDistance) {
				minDistance = distance;
				nearestEdge = edge;
			}
		});

		return nearestEdge;
	}


	function createRandomImage() {
		const randomNumber = getRandomNumber(0, IMAGES.length - 1);
		const currentImage = IMAGES[randomNumber];

		// don't include currentImage if it is already being displayed - try again
		if (displayedIMAGES.has(currentImage)) {
			//createRandomImage()
			return;
		}

		if (displayedIMAGES.size > MAX_IMAGES) {
			//return;
		}

		const img = new Image();
		// Add a unique identifier to prevent caching
		img.src = `${currentImage.url}?+${Date.now()}`;
		img.alt = currentImage.name;

		// Add the currentImage to the set of displayed IMAGES to ensure that it isn't repeated whilst visible
		displayedIMAGES.add(currentImage);

		// Generate random start position within the central section of the viewport
		const offsetX = getRandomNumber(-OFFSET_CENTER, OFFSET_CENTER);
		const offsetY = getRandomNumber(-OFFSET_CENTER, OFFSET_CENTER);


		// Calculate nearest edge based on initial position
		const nearestEdge = getNearestEdge(offsetX, offsetY);
		const destinationLeft = nearestEdge.x + getRandomNumber(-OFFSET_CORNER, OFFSET_CORNER);
		const destinationTop = nearestEdge.y + getRandomNumber(-OFFSET_CORNER, OFFSET_CORNER);

		// Add custom properties with units
		img.style.setProperty('--start-x', `${offsetX}%`);
		img.style.setProperty('--start-y', `${offsetY}%`);
		img.style.setProperty('--destination-left', `${destinationLeft}px`);
		img.style.setProperty('--destination-top', `${destinationTop}px`);

		// Generate random scale within the defined range
		const scale = getRandomNumber(MIN_SCALE, MAX_SCALE);
		img.style.setProperty('--scale', `${scale}%`);

		// random animation speed
		const randomSpeed = getRandomNumber(MIN_SPEED, MAX_SPEED);
		img.style.setProperty('--speed', `${randomSpeed}ms`);

		// Append the image to the wrapper
		imagesWrapperEl.appendChild(img);

		// Listen for animation iteration event
		img.addEventListener('animationiteration', function animationIterationHandler() {
			// Remove the image
			imagesWrapperEl.removeChild(img);

			// Remove the currentImage from the set of displayed IMAGES so that it can be used again
			displayedIMAGES.delete(currentImage);
		});
	}

	// Schedule continuous creation of new images
	setInterval(createRandomImage, IMAGE_CREATION_INTERVAL);
	/* End Custom Fly Zoom Images JS */

	// Start Custom Search Zoom Images JS Wait for the DOM to load
	document.addEventListener("DOMContentLoaded", function() {
		// Create the popup container
		const popup = document.createElement("div");
		popup.style.position = "fixed";
		popup.style.top = "0";
		popup.style.left = "0";
		popup.style.width = "100%";
		popup.style.height = "100%";
		popup.style.backgroundColor = "rgba(0, 0, 0, 0.8)";
		popup.style.display = "none";
		popup.style.justifyContent = "center";
		popup.style.alignItems = "center";
		popup.style.zIndex = "1000";

		// Create the popup image
		const popupImage = document.createElement("img");
		popupImage.style.maxWidth = "80%";
		popupImage.style.maxHeight = "80%";
		popup.appendChild(popupImage);

		// Create the close button
		const closeButton = document.createElement("button");
		closeButton.innerText = "✖";
		closeButton.style.position = "absolute";
		closeButton.style.top = "20px";
		closeButton.style.right = "20px";
		closeButton.style.fontSize = "24px";
		closeButton.style.backgroundColor = "transparent";
		closeButton.style.color = "white";
		closeButton.style.border = "none";
		closeButton.style.cursor = "pointer";
		closeButton.style.zIndex = "1001";
		popup.appendChild(closeButton);

		// Append the popup to the body
		document.body.appendChild(popup);

		// Close the popup when clicking the close button
		closeButton.addEventListener("click", function() {
			popup.style.display = "none";
		});

		// Add event listener to close the popup when clicking outside the image
		popup.addEventListener("click", function(e) {
			if (e.target === popup) {
				popup.style.display = "none";
			}
		});

		// Add event listeners to the images inside the .imgWrapper
		const imageWrappers = document.querySelectorAll(".imgWrapper img");
		imageWrappers.forEach(function(image) {
			image.addEventListener("click", function() {
				// Show the popup with the clicked image's src
				popupImage.src = image.src;
				popup.style.display = "flex";
			});
		});
	});

	document.addEventListener("DOMContentLoaded", function() {
		// Create the popup container
		const popup = document.createElement("div");
		popup.style.position = "fixed";
		popup.style.top = "0";
		popup.style.left = "0";
		popup.style.width = "100%";
		popup.style.height = "100%";
		popup.style.backgroundColor = "rgba(0, 0, 0, 0.8)";
		popup.style.display = "none";
		popup.style.justifyContent = "center";
		popup.style.alignItems = "center";
		popup.style.zIndex = "1000";

		// Create the popup image
		const popupImage = document.createElement("img");
		popupImage.style.maxWidth = "80%";
		popupImage.style.maxHeight = "80%";
		popup.appendChild(popupImage);

		// Create the close button
		const closeButton = document.createElement("button");
		closeButton.innerText = "✖";
		closeButton.style.position = "absolute";
		closeButton.style.top = "20px";
		closeButton.style.right = "20px";
		closeButton.style.fontSize = "24px";
		closeButton.style.backgroundColor = "transparent";
		closeButton.style.color = "white";
		closeButton.style.border = "none";
		closeButton.style.cursor = "pointer";
		closeButton.style.zIndex = "1001";
		popup.appendChild(closeButton);

		// Append the popup to the body
		document.body.appendChild(popup);

		// Close the popup when clicking the close button
		closeButton.addEventListener("click", function() {
			popup.style.display = "none";
		});

		// Add event listener to close the popup when clicking outside the image
		popup.addEventListener("click", function(e) {
			if (e.target === popup) {
				popup.style.display = "none";
			}
		});

		// Add event listeners to the search icons
		const searchIcons = document.querySelectorAll(".popp-zoom-img .icon");
		searchIcons.forEach(function(icon) {
			icon.addEventListener("click", function(e) {
				e.preventDefault();

				// Get the background image of the popp-zoom-img
				const bookWrap = icon.closest(".popp-zoom-img").querySelector(".img");
				const bgImage = bookWrap.style.backgroundImage;

				// Extract the URL from the background-image style
				const imageUrl = bgImage.slice(5, -2); // Removes 'url("")'

				// Show the popup with the image
				popupImage.src = imageUrl;
				popup.style.display = "flex";
			});
		});
	});
	// End Custom Search Zoom Images JS Wait for the DOM to load
</script>

@endsection