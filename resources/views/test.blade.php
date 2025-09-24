@extends('layouts.master')

@section('content')

<!-- Slider Start -->
<section class="banner" data-aos="fade-up">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 col-md-12 col-xl-7" data-aos="slide-up">
				<div class="block">
					<div class="divider mb-3"></div>
					<span class="text-uppercase text-sm letter-spacing">Book Publishing Solution</span>
					<h1 class="mb-3 mt-3">Share Your Story</h1>
					<h2 class="mb-3 mt-3 theme-color-orange">with the World!</h2>
					
					<p class="mb-4 pr-5">Avail Professional Help on All Book Writing and Publishing Services.</p>
					<div class="btn-container" data-aos="zoom-in">
						<a href="contact.html" target="_blank" class="btn btn-main-2 btn-icon btn-round-full">Contact Us <i class="icofont-simple-right ml-2"></i></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- <section class="features">
    <div class="container">
        <div class="row">
            @foreach($services as $service)
                <div class="col-lg-4 col-md-6 mb-5">
                    <a href="{{ url('/service-' . $service->id) }}" class="text-decoration-none">
                        <div class="feature-item text-center p-4 bg-white rounded shadow">
                            <div class="feature-icon mb-4">
                                @if($service->image)
                                    <img src="{{ asset('assets/services/' . $service->image) }}" alt="{{ $service->title }}" class="img-fluid rounded" style="width: 150px; height: 120px; object-fit: contain;">
                                @else
                                    <img src="{{ asset('images/services/default.jpg') }}" alt="Default image" class="img-fluid rounded" style="width: 150px; height: 120px; object-fit: contain;">
                                @endif
                            </div>
                            <span class="text-muted">{{ $service->service_type }}</span>
                            <h4 class="mb-3 text-primary">{{ $service->title }}</h4>
                            <p class="mb-4 text-dark">{{ $service->summary }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="btn-container text-center">
            <a href="{{ url('/services') }}" class="btn btn-main-2 btn-icon btn-round-full">All Services <i class="icofont-simple-right ml-2"></i></a>
        </div>
    </div>
</section> -->

<section class="section-padding features" id="section_3">
	<div class="container">
		<div class="row">

			<div class="col-lg-12 col-12 text-center mb-4">
				<h2 class="theme-color-orange">Services</h2>
				<div class="divider mx-auto my-4"></div>
			</div>

            @foreach($services as $service)
				<div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
					<div class="custom-block-wrap my-3">
						<a href="{{ url('/service-' . $service->id) }}">
							@if($service->image)
								<img src="{{ asset('assets/services/' . $service->image) }}" class="custom-block-image img-fluid" alt="{{ $service->title }}">
							@else
								<img src="{{ asset('images/services/default.jpg') }}" class="custom-block-image img-fluid" alt="Default image">
							@endif

							<div class="custom-block">
								<div class="custom-block-body">
									<h5 class="mb-3">{{ $service->title }}</h5>

									<p>{{ Str::limit($service->summary, 60) }}</p>

								</div>

								<div class="custom-btn btn">Read More</div>
							</div>
						</a>
					</div>
				</div>
            @endforeach

		</div>

		<!-- More Services Button -->
		<div class="btn-container text-center pt-5">
			<a href="{{ url('/services') }}" class="btn btn-main-2 btn-main-3 btn-icon btn-round-full px-5 py-3">All Services <i class="icofont-simple-right ml-2"></i></a>
		</div>
	</div>
</section>

<section class="section about">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-4 col-sm-6">
				<div class="about-img">
					<img src="images/about/img-1.jpg" alt="" class="img-fluid">
					<img src="images/about/img-2.jpg" alt="" class="img-fluid mt-4">
				</div>
			</div>
			<div class="col-lg-4 col-sm-6">
				<div class="about-img mt-4 mt-lg-0">
					<img src="images/about/img-3.jpg" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-4">
				<div class="about-content pl-4 mt-4 mt-lg-0">
					<h2 class="title-color">Become a Best Seller Today!</h2>
					<p class="mt-4 mb-5">Our extensive range of book writing and marketing services is designed to be your compass on the path to book writing success. Our comprehensive suite of services extends beyond the final sentence, guiding you through the intricacies of the publishing and marketing processes as well.</p>

					<a href="contact.html" class="btn btn-main-2 btn-round-full btn-icon">Get A Quote<i class="icofont-simple-right ml-3"></i></a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta position-relative">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="counter-stat">
                        <i class="icofont-users-alt-2"></i> <!-- Changed to Users icon -->
                        <span class="h3 counter" data-count="1000">0</span>+
                        <p>Clients Worked With</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="counter-stat">
                        <i class="icofont-checked"></i> <!-- Changed to Checked icon -->
                        <span class="h3 counter" data-count="7000">0</span>+
                        <p>Completed Projects</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="counter-stat">
                        <i class="icofont-document-folder"></i> <!-- Changed to Document Folder icon -->
                        <span class="h3 counter" data-count="250">0</span>+
                        <p>Words Written</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section service gray-bg">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-7 text-center">
				<div class="section-title">
					<h2>Explore the World of</h2>
					<h2 class="theme-color-orange">Book Publishing</h2>
					<div class="divider mx-auto my-4"></div>
					<p>Join a community of authors and publishers. Discover insights on manuscript preparation, cover design, and marketing strategies to make your book a success. Start your journey towards publishing greatness today!</p>
            	</div>
			</div>
		</div>

		<div class="row tab-list">
			<div class="topic">Book BESTSELLERS</div>

			<div class="content">
				<input type="radio" name="slider" checked id="fiction">
				<input type="radio" name="slider" id="non-fiction">
				<input type="radio" name="slider" id="biography">
				<input type="radio" name="slider" id="children-book">
				<input type="radio" name="slider" id="autobiography">

				<div class="list">
					<label for="fiction" class="fiction">
						<span>Fiction</span>
					</label>
					<label for="non-fiction" class="non-fiction">
						<span>Non Fiction</span>
					</label>
					<label for="biography" class="biography">
						<span>Biography</span>
					</label>
					<label for="children-book" class="children-book">
						<span>Children Book</span>
					</label>
					<label for="autobiography" class="autobiography">
						<span>Autobiography</span>
					</label>
					<div class="slider"></div>
				</div>

				<div class="text-content">
					<div class="fiction text">
						<div class="title">Fiction</div>
						<img src="https://penguinpublishers.net/assets/images/books/fiction/01.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/fiction/02.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/fiction/03.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/fiction/04.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/fiction/05.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/fiction/06.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>Immerse yourself in a universe of narratives crafted to entertain, educate, and inspire. Whether you’re looking for thrillers, heartfelt memoirs, or stories for young readers, there’s a story waiting for you here.</p>
					</div>
					<div class="non-fiction text">
						<div class="title">Non Fiction</div>
						<img src="https://penguinpublishers.net/assets/images/books/non-fiction/01.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/non-fiction/02.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/non-fiction/03.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/non-fiction/04.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/non-fiction/05.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/non-fiction/06.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>Discover stories that transport you to new worlds, enrich your mind, and touch your heart. From gripping novels to insightful biographies, there’s something for every reader.</p>
					</div>
					<div class="biography text">
						<div class="title">Biography</div>
						<img src="https://penguinpublishers.net/assets/images/books/biography/01.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/biography/02.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/biography/03.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/biography/04.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/biography/05.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/biography/06.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>Immerse yourself in books that bring inspiration, knowledge, and joy. From biographies of remarkable lives to enchanting stories for every reader, find your next great read here.</p>
					</div>
					<div class="children-book text">
						<div class="title">Children Book</div>
						<img src="https://penguinpublishers.net/assets/images/books/children/01.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/children/02.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/children/03.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/children/04.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/children/05.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/children/06.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>Delve into a world of imagination and wonder. Our collection of children’s books is filled with stories that spark creativity, inspire dreams, and create lasting memories for young readers.</p>
					</div>
					<div class="autobiography text">
						<div class="title">Autobiography</div>
						<img src="https://penguinpublishers.net/assets/images/books/auto-biography/01.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/auto-biography/02.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/auto-biography/03.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/auto-biography/04.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/auto-biography/05.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<img src="https://penguinpublishers.net/assets/images/books/auto-biography/06.html" alt="Book 1" class="tab-image shadow-lg p-2 bg-white rounded">
						<p>Explore the personal stories of individuals who’ve shaped the world. From inspirational autobiographies to powerful memoirs, these books offer a glimpse into remarkable lives and unforgettable experiences.</p>
					</div>
				</div>
			</div>
		</div>

	</div>
</section>

<section class="section">
	<div class="container swiper">

		<div class="text-center mb-4">
			<h2 class="theme-color-orange">Blogs</h2>
			<div class="divider mx-auto my-4"></div>
		</div>

		<div class="card-wrapper">
		<!-- Card slides container -->
		<ul class="card-list swiper-wrapper">
			@foreach($blogs as $blog)
				<li class="card-item swiper-slide">
					<a href="{{ url('/blog-' . $blog->id) }}" class="card-link">
						@if($blog->image)
							<img src="{{ asset('assets/blogs/' . $blog->image) }}" class="card-image" alt="{{ $blog->title }}">
						@else
							<img src="{{ asset('images/services/default.jpg') }}" class="card-image" alt="Default image">
						@endif
						<p class="badge badge-developer">Blog</p>
						<h2 class="card-title">{{ $blog->title }}</h2>
						<button class="card-button material-symbols-rounded">arrow_forward</button>
					</a>
				</li>
            @endforeach
		</ul>

		<!-- Pagination -->
		<div class="swiper-pagination"></div>

		<!-- Navigation Buttons -->
		<div class="swiper-slide-button swiper-button-prev"></div>
		<div class="swiper-slide-button swiper-button-next"></div>
		</div>
	</div>
</section>

<!-- <section class="section appoinment">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6 ">
				<div class="appoinment-content">
					<img src="images/about/contact-home.jpg" alt="" class="img-fluid">
					<div class="emergency rounded">
						<h2 class="text-lg"><i class="icofont-phone-circle text-lg"></i>+23 345 67980</h2>
					</div>
				</div>
			</div>
			<div class="col-lg-6 col-md-10 ">
				<div class="appoinment-wrap mt-5 mt-lg-0">
					<h2 class="mb-2 title-color">Let's Talk ABOUT YOUR BOOK</h2>
					<p class="mb-4">If you have any query or want to share your idea with us, feel free to get in touch with our expert team of writers.</p>
					
					<form id="contact-form" class="contact__form appoinment-form" method="post" action="{{ route('client.store') }}" enctype="multipart/form-data">
						@csrf
						<div class="row">
							<div class="col-12">
								<div class="alert alert-success contact__msg" style="display: none" role="alert">
									Your message was sent successfully.
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-lg-6">
								<div class="form-group">
									<label for="name">Name</label>
									<input name="name" id="name" type="text" class="form-control" placeholder="Your Full Name" required>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<label for="email">Email Address</label>
									<input name="email" id="email" type="email" class="form-control" placeholder="Your Email Address" required>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<label for="subject">Query Topic</label>
									<input name="subject" id="subject" type="text" class="form-control" placeholder="Your Query Topic" required>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<label for="phone">Phone Number</label>
									<input name="phone" id="phone" type="text" class="form-control" placeholder="Your Phone Number" required>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<label for="service">Select a Service</label>
									<select name="service" id="service" class="form-control" required>
										<option value="" disabled selected>Select a Service</option>
										@foreach ($services as $service)
											<option value="{{ $service->title }}">{{ $service->title }}</option>
										@endforeach
									</select>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<label for="document">Upload Document</label>
									<input name="document" id="document" type="file" class="form-control" accept=".pdf,.doc,.docx" required>
								</div>
							</div>
						</div>

						<div class="form-group-2 mb-4">
							<label for="message">Message</label>
							<textarea name="message" id="message" class="form-control" rows="8" placeholder="Your Message" required></textarea>
						</div>

						<div class="text-center">
							<input class="btn btn-main btn-round-full" name="submit" type="submit" value="Send Message">
						</div>
					</form>
            	</div>
			</div>
		</div>
	</div>
</section> -->

<section class="section testimonial-2 gray-bg">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-7">
				<div class="section-title text-center">
					<h2>Our Satisfied Clients</h2>
					<div class="divider mx-auto my-4"></div>
					<p>Discover more about bringing your story to life. We handle the complex steps of book publishing, ensuring your work reaches readers with quality and care. Let us navigate the process so you can focus on what matters most: your voice and vision.</p>
				</div>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-12 testimonial-wrap-2">
				<div class="testimonial-block style-2  gray-bg">
					<i class="icofont-quote-right"></i>

					<div class="testimonial-thumb">
						<img src="images/team/test-thumb1.jpg" alt="" class="img-fluid">
					</div>

					<div class="client-info ">
						<h4>Amazing Service!</h4>
						<span>Kent Cooper</span>
						<p>
						 	Amazing services! They immediately assigned their best ghostwriter to the project when I
						   placed my order. She kept me well informed, and I am impressed with their
						   professionalism. They even assisted me in creating the book cover, which was amazing!
						   Kudos!
					   </p>
					</div>
				</div>

				<div class="testimonial-block style-2  gray-bg">
					<div class="testimonial-thumb">
						<img src="images/team/test-thumb2.jpg" alt="" class="img-fluid">
					</div>

					<div class="client-info">
						<h4>Fantastic Service!</h4>
						<span>Miriam Martinez</span>
						<p>
							I have enjoyed working on my books with Emerging Ghostwriters, they have provided the
							amazing and fantastic service.
							<br><br>
							I am grateful for their guidance as I navigate the publication process.
						</p>
					</div>
					
					<i class="icofont-quote-right"></i>
				</div>

				<div class="testimonial-block style-2  gray-bg">
					<div class="testimonial-thumb">
						<img src="images/team/test-thumb3.jpg" alt="" class="img-fluid">
					</div>

					<div class="client-info">
						<h4>Good Service!</h4>
						<span>Tom E.Pelton</span>
						<p>
							A fantastic ghostwriting service is Emerging Ghostwriters. Everything reflects their
							level of professionalism, from the salesperson's demeanor to the manner they uphold
							their rules. My book's material sounds exciting and tends to draw readers in. I would
							undoubtedly return.
						</p>
					</div>
					
					<i class="icofont-quote-right"></i>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="section clients">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-7">
				<div class="section-title text-center">
					<h2>Get Published on</h2>
					<h2 class="theme-color-orange">Major Platforms!</h2>
					<div class="divider mx-auto my-4"></div>
					<p>Let’s help your voice reach a wider audience. Discover how we can turn your ideas into impactful content featured on top platforms. With proven strategies, connections, and an experienced team, we’re here to elevate your story and make it stand out. Don’t miss the chance to expand your reach and gain credibility where it matters most.</p>
				</div>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row clients-logo">
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/1.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/2.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/3.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/4.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/5.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/6.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/3.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/4.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/5.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/6.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/7.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/8.png" alt="" class="img-fluid">
				</div>
			</div>
			<div class="col-lg-2">
				<div class="client-thumb">
					<img src="images/about/9.png" alt="" class="img-fluid">
				</div>
			</div>
		</div>
	</div>
</section>

<script>
  document.getElementById('contact-form').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent the form from reloading the page

    let formData = new FormData(this);

    fetch("{{ route('client.store') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
          if (data.success) {
              document.querySelector('.contact__msg').style.display = 'block';
              document.querySelector('.contact__msg').textContent = 'Your message was sent successfully.';
              this.reset(); // Reset form fields
          } else {
              console.error('Form submission error:', data.message);
          }
      })
      .catch(error => console.error('Error:', error));
  });
</script>

@endsection