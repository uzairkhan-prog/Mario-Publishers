@extends('layouts.master')

@section('content')

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_5.jpg');" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-9 ftco-animate mb-0 text-center">
				<p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span>Portfolio <i class="fa fa-chevron-right"></i></span></p>
				<h1 class="mb-0 bread">Portfolio</h1>
			</div>
		</div>
	</div>
</section>

<section class="gray-bg py-5 portfolio mobile-view-tab">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-7 text-center" data-aos="fade-down">
				<div class="section-title">
					<h2>Explore the World of</h2>
					<h2 class="main-heading">Book Publishing</h2>
					<div class="divider mx-auto my-4" data-aos="zoom-in" data-aos-delay="100"></div>
					<p>Join a community of authors and publishers. Discover insights on manuscript preparation, cover design, and marketing strategies to make your book a success. Start your journey towards publishing greatness today!</p>
				</div>
			</div>
		</div>

		<div class="row tab-list" data-aos="fade-up">
			<div class="topic">Book BESTSELLERS</div>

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

<section class="section-padding features pt-5 bg-white portfolio" id="section_3">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 col-12 text-center mb-4" data-aos="fade-down">
				<div class="section-title mb-0">
					<h2>Our Creative</h2>
					<h1 class="main-heading">Successful Creation</h1>
					<div class="divider mx-auto my-4" data-aos="zoom-in" data-aos-delay="100"></div>
				</div>
			</div>
			<div class="book-wrapper">
				@foreach($portfolios as $portfolio)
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
				@endforeach
			</div>
			<!-- Pagination Links -->
			<div class="pagination-wrapper">
				{{ $portfolios->links('pagination::bootstrap-4') }}
			</div>
		</div>
	</div>
</section>

@endsection