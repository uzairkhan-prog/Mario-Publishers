@extends('layouts.master')

@section('content')

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_5.jpg');" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-9 ftco-animate mb-0 text-center">
				<p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span>About us <i class="fa fa-chevron-right"></i></span></p>
				<h1 class="mb-0 bread">About Us</h1>
			</div>
		</div>
	</div>
</section>

<!-- <section class="ftco-section">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-10">
				<div class="heading-section text-center ftco-animate pb-4">
					<span class="subheading">Welcome to Book Mario Publishers Company</span>
					<h2>Your Partner in Crafting Literary Masterpieces</h2>
				</div>
				<p>Far beyond the distractions of daily life, nestled in a serene haven of creativity, lies Book Mario Publishers Company. Here, ideas take shape, stories find their voice, and manuscripts transform into enduring works of art.</p>
				<blockquote class="blockquote my-5">
					<span class="fa fa-quote-left"></span>
					<h3>At the heart of this creative journey is a small, inspiring stream called Duden, symbolic of the continuous flow of imagination and innovation. In this literary paradise, every word finds its place, and every story is nurtured with care.</h3>
				</blockquote>
				<p>As authors, we know the value of good friends, great books, and the peace that comes with achieving your dreams. Whether you're beginning your journey or revisiting the skyline of your creative ambitions, Book Mario Publishers Company is here to guide you. Together, let's bring your stories to life and make an impact on the literary world.</p>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section custom-bg">
	<div class="container">
		<div class="row">
			<div class="col-md-6 img img-3 d-flex justify-content-center align-items-center"
				style="background-image: url(images/about-1.jpg);border-radius: 50%;">
			</div>
			<div class="col-md-6 wrap-about pl-md-5 ftco-animate py-5">
				<div class="heading-section">
					<span class="subheading">Welcome To Mario Publishers Company</span>
					<h3 class="mb-4">Crafted by Authors, for Authors</h3>

					<p>Mario Publishers Company is dedicated to empowering authors by providing the tools, guidance, and expertise needed to bring their stories to life.</p>
					<p>Nestled in a serene corner of creativity, where ideas flow like the gentle river Duden, we strive to transform your manuscripts into masterpieces. Our mission is to create a haven for authors, offering unwavering support from the first draft to the final page.</p>
					<p>Every story has its journey. Along the way, you may encounter challenges and revisions, but we believe that every word you write brings you closer to your dream. Let Mario Publishers Company be your trusted partner as you embark on this rewarding adventure of storytelling.</p>
					<a href="{{ url('/about') }}" class="btn btn-primary btn-custom">
						About Us
						<span class="fa fa-arrow-right"></span>
					</a>
				</div>
			</div>
		</div>
	</div>
</section> -->

<section class="ftco-section custom-about bg-white">
	<div class="container">
		<div class="contentLeft">
			<div class="row">
				<div class="imgWrapper">
					<img src="{{ asset('images/about/banner-about-1.jpg') }}" alt="About Us" loading="lazy">
				</div>
				<div class="imgWrapper">
					<img src="{{ asset('images/about/banner-about-2.jpg') }}" alt="About Us" loading="lazy">
				</div>
				<div class="imgWrapper">
					<img src="{{ asset('images/about/banner-about-3.jpg') }}" alt="About Us" loading="lazy">
				</div>
				<div class="imgWrapper">
					<img src="{{ asset('images/about/banner-about-4.jpg') }}" alt="About Us" loading="lazy">
				</div>
			</div>
		</div>
		<div class="contentRight">
			<div class="content">
				<h4>Welcome To Mario Publishers Company</h4>
				<h3>Crafted by Authors, for Authors</h3>
				<p>Mario Publishers Company is dedicated to empowering authors by providing the tools, guidance, and expertise needed to bring their stories to life.</p>
				<p>Nestled in a serene corner of creativity, where ideas flow like the gentle river Duden, we strive to transform your manuscripts into masterpieces. Our mission is to create a haven for authors, offering unwavering support from the first draft to the final page.</p>
				<p>Every story has its journey. Along the way, you may encounter challenges and revisions, but we believe that every word you write brings you closer to your dream. Let Mario Publishers Company be your trusted partner as you embark on this rewarding adventure of storytelling.</p>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section pt-3 custom-hanging-character-bg">
	<!--[ About Author ]-->
	<div class='aboutAuthor'>
		<div class='aboutCont'>
			<h1 class="text-white">Mario Publishers</h1>
		</div>
	</div>
	<div class="timeline">
		<ul>
			<li>
				<div>
					<time>Our Beginning</time>Mario Publishers started with a simple goal: to help authors share their stories with the world. We are passionate about bringing unique ideas and voices to life through the power of books.
				</div>
			</li>
			<li>
				<div>
					<time>Supporting Authors</time>We believe every story matters. Our team works closely with writers to guide them through the publishing process and help them reach readers everywhere.
				</div>
			</li>
			<li>
				<div>
					<time>Focus on Quality</time>From editing to design, we make sure every book we publish is the best it can be. Our focus on quality ensures that every story stands out and leaves a lasting impression.
				</div>
			</li>
			<li>
				<div>
					<time>Building Connections</time>We aim to bring authors and readers together. Through our work, we create a space where stories connect people and inspire communities around the world.
				</div>
			</li>
			<li>
				<div>
					<time>Looking Ahead</time>At Mario Publishers, we are committed to growing and evolving with the industry. Our goal is to continue helping writers achieve their dreams and shaping the future of publishing.
				</div>
			</li>
		</ul>
	</div>
</section>

<section class="bg-white">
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

@endsection