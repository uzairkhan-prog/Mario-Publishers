<!--Hero area end-->
<div class="hero_area">
	<svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
		viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
		<defs>
			<path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
		</defs>
		<g class="parallax">
			<use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(255,255,255,0.7" />
			<use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.5)" />
			<use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.3)" />
			<use xlink:href="#gentle-wave" x="48" y="7" fill="#fff" />
		</g>
	</svg>
</div>
<!--Hero area end-->

<section class="ftco-section bg-white pb-3 pt-0">
	<div class="container marquee-container">
		<div class="marquee">
			<div class="marquee__group">
				<img src='images/about/1.png' alt='about' class="img-fluid">
				<img src='images/about/2.png' alt='about' class="img-fluid">
				<img src='images/about/3.png' alt='about' class="img-fluid">
				<img src='images/about/4.png' alt='about' class="img-fluid">
				<img src='images/about/5.png' alt='about' class="img-fluid">
				<img src='images/about/6.png' alt='about' class="img-fluid">
			</div>
		</div>
	</div>
</section>

<!-- footer Start -->
<footer class="ftco-footer">
	<div class="container">
		<div class="row">
			<div class="col-sm-12 col-md">
				<div class="ftco-footer-widget">
					<a class="navbar-brand" href="{{ url('/') }}">
						<img src="{{ asset('images/logo/Logo.png') }}" class="img-fluid" alt="Logo">
					</a>
					<p>Turning your Ideas into professionally Published Books.</p>
					<ul class="ftco-footer-social list-unstyled mt-2 ml-2">
						<li class="ftco-animate"><a href="https://www.facebook.com/people/Mario-Publishers/61571149905021/" target="_blank"><span class="fa fa-facebook"></span></a></li>
						<li class="ftco-animate"><a href="https://www.instagram.com/mario_publishers/?fbclid=IwZXh0bgNhZW0CMTEAAR0YeKDzy5_s436FqeMhFOfSH9V-k_A0qc61PT9JIjSsEuuMIVfpHdSjD_Q_aem__PM0PZATe7a6s7J1RMVoaw" target="_blank"><span class="fa fa-instagram"></span></a></li>
						<li class="ftco-animate">
							<a href="https://www.tiktok.com/@mariopublishers" target="_blank">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="position: absolute;top: 50%;left: 50%;transform: translate(-50%, -50%);" height="20">
									<path d="M448 209.9a210.1 210.1 0 0 1 -122.8-39.3V349.4A162.6 162.6 0 1 1 185 188.3V278.2a74.6 74.6 0 1 0 52.2 71.2V0l88 0a121.2 121.2 0 0 0 1.9 22.2h0A122.2 122.2 0 0 0 381 102.4a121.4 121.4 0 0 0 67 20.1z" fill="#777"></path>
								</svg>
							</a>
						</li>
					</ul>
				</div>
			</div>
			<div class="col-sm-12 col-md">
				<div class="ftco-footer-widget mb-4 ml-md-4">
					<h2 class="ftco-heading-2">Quick Links</h2>
					<ul class="list-unstyled">
						<li><a href="{{ url('/') }}"><span class="fa fa-chevron-right mr-2"></span>Home</a></li>
						<li><a href="{{ url('/about') }}"><span class="fa fa-chevron-right mr-2"></span>About</a></li>
						<li><a href="{{ url('/blogs') }}"><span class="fa fa-chevron-right mr-2"></span>Blogs</a></li>
						<li><a href="{{ url('/portfolio') }}"><span class="fa fa-chevron-right mr-2"></span>Portfolio</a></li>
						<li><a href="{{ url('/terms-conditions') }}"><span class="fa fa-chevron-right mr-2"></span>Terms & Conditions</a></li>
						<li><a href="{{ url('/privacy-policy') }}"><span class="fa fa-chevron-right mr-2"></span>Privacy Policy</a></li>
					</ul>
				</div>
			</div>
			<div class="col-sm-12 col-md">
				<div class="ftco-footer-widget mb-4 ml-md-4">
					<h2 class="ftco-heading-2">Services</h2>
					<ul class="list-unstyled">
						@foreach($services->take(6) as $service)
						<li><a href="{{ url('/service-' . $service->id) }}"><span class="fa fa-chevron-right mr-2"></span>{{ $service->title }}</a></li>
						@endforeach
					</ul>
				</div>
			</div>
			<div class="col-sm-12 col-md">
				<div class="ftco-footer-widget mb-4">
					<h2 class="ftco-heading-2">Get a Quote</h2>
					<div class="block-23 mb-3">
						<ul>
							<li class="m-0">
								<span class="icon fa fa-map marker"></span>
								<span class="text">65 Court St, White Plains, NY 10601, USA</span>
							</li>
							<li class="mt-3 m-0">
								<a href="tel:9142000157">
									<span class="icon fa fa-phone"></span>
									<span class="text">(914) 200-0157</span>
								</a>
							</li>
							<li class="m-0">
								<a href="mailto:info@mariopublishers.com">
									<span class="icon fa fa-paper-plane pr-4"></span>
									<span class="text">info@mariopublishers.com</span>
								</a>
							</li>
							<li>
								<img src="images/payment-logo/1.png" alt="about" class="img-fluid">
								<img src="images/payment-logo/2.png" alt="about" class="img-fluid">
								<img src="images/payment-logo/3.png" alt="about" class="img-fluid">
								<img src="images/payment-logo/4.png" alt="about" class="img-fluid">
								<img src="images/payment-logo/5.png" alt="about" class="img-fluid">
								<img src="images/payment-logo/6.png" alt="about" class="img-fluid">
								<img src="images/payment-logo/7.png" alt="about" class="img-fluid">
								<img src="images/payment-logo/8.png" alt="about" class="img-fluid">
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>
<div class="container-fluid px-0 py-3" style="background: #E52E26;">
	<div class="container">
		<div class="row">
			<div class="col-md-12">

				<p class="mb-0" style="text-align: center;color: rgb(255 255 255);">
					<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
					Copyright &copy;
					<script>
						document.write(new Date().getFullYear());
					</script> All rights reserved | <i class="fa fa-heart color-danger" aria-hidden="true" style="color: #f6bf2f;"></i> <a
						href="{{ url('/') }}" target="_blank" style="color: #f6bf2f;font-weight: 600;">Mario Publishers</a>
					<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
				</p>
			</div>
		</div>
	</div>
</div>

<!-- Pre loader -->
<div id="ftco-loader" class="show fullscreen">
	<img src="{{ asset('images/logo/pre loader.gif') }}" alt="Loader" />
</div>

<!-- Essential Scripts
    =====================================-->
<script src="{{ asset('plugins/jquery/jquery.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/bootstrap.min.js') }}"></script>
<script src="{{ asset('plugins/slick-carousel/slick/slick.min.js') }}"></script>
<script src="{{ asset('plugins/shuffle/shuffle.min.js') }}"></script>

<!-- Google Map -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAkeLMlsiwzp6b3Gnaxd86lvakimwGA6UA"></script>
<script src="{{ asset('plugins/google-map/gmap.js') }}"></script>

<script src="{{ asset('js/script.js') }}"></script>
<script src="{{ asset('js/mega-menu.js') }}"></script>
<script src="{{ asset('js/animation.js') }}"></script>

<!-- Linking SwiperJS slider-section -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- Linking custom slider-section -->
<script src="{{ asset('js/slider-section.js') }}"></script>

<!-- Google Map -->
<script src="{{ asset('js/jquery.min.js') }}" defer></script>
<script src="{{ asset('js/jquery-migrate-3.0.1.min.js') }}" defer></script>
<script src="{{ asset('js/popper.min.js') }}" defer></script>
<script src="{{ asset('js/bootstrap.min.js') }}" defer></script>
<script src="{{ asset('js/jquery.easing.1.3.js') }}" defer></script>
<script src="{{ asset('js/jquery.waypoints.min.js') }}" defer></script>
<script src="{{ asset('js/jquery.stellar.min.js') }}" defer></script>
<script src="{{ asset('js/owl.carousel.min.js') }}" defer></script>
<script src="{{ asset('js/jquery.magnific-popup.min.js') }}" defer></script>
<script src="{{ asset('js/jquery.animateNumber.min.js') }}" defer></script>
<script src="{{ asset('js/scrollax.min.js') }}" defer></script>
<script src="{{ asset('js/google-map.js') }}" defer></script>
<script src="{{ asset('js/main.js') }}" defer></script>
<script src="{{ asset('js/mega-menu.js') }}" defer></script>
<script src="{{ asset('js/custom.js') }}" defer></script>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js" defer></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false" defer></script>

<script>
	document.addEventListener("DOMContentLoaded", () => {
		const isDesktop = () => window.innerWidth > 767.9;

		let gap = 15;

		if (isDesktop()) gap = 0.0285 * window.innerWidth;

		const sliders = [];

		["#horizontal-ticker-rtl", "#horizontal-ticker-ltr"].forEach(
			(query, index) => {
				sliders.push(
					new Swiper(query, {
						loop: true,
						slidesPerView: "auto",
						spaceBetween: gap,
						speed: 8000,
						allowTouchMove: false,
						autoplay: {
							delay: 0,
							reverseDirection: index,
							disableOnInteraction: false
						}
					})
				);
			}
		);

		window.addEventListener("resize", () => {
			isDesktop() ? (gap = 0.0285 * window.innerWidth) : (gap = 15);

			sliders.forEach((slider) => {
				slider.params.spaceBetween = gap;
				slider.update();
			});
		});
	});
</script>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
	var Tawk_API = Tawk_API || {},
		Tawk_LoadStart = new Date();
	(function() {
		var s1 = document.createElement("script"),
			s0 = document.getElementsByTagName("script")[0];
		s1.async = true;
		s1.src = 'https://embed.tawk.to/67815ef1af5bfec1dbe9d8ed/1ih8llp03';
		s1.charset = 'UTF-8';
		s1.setAttribute('crossorigin', '*');
		s0.parentNode.insertBefore(s1, s0);
	})();
</script>
<!--End of Tawk.to Script-->

<script>
	window.onload = function() {
		document.querySelector('.logo').classList.add('animate');
	};
</script>

</body>

</html>