@extends('layouts.master')

@section('content')



<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_5.jpg');"
  data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate mb-0 text-center">
        <p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ url('/') }}">Home <i
                class="fa fa-chevron-right"></i></a></span> <span>Contact Us <i
              class="fa fa-chevron-right"></i></span></p>
        <h1 class="mb-0 bread">Contact Us</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12">
        <div class="wrapper px-md-4">
          <div class="row mb-5">
            <div class="col-md-4">
              <div class="dbox w-100 text-center">
                <div class="icon d-flex align-items-center justify-content-center">
                  <span class="fa fa-map-marker"></span>
                </div>
                <div class="text">
                  <p><span>Address:</span> White Plains, NY, USA</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="dbox w-100 text-center">
                <div class="icon d-flex align-items-center justify-content-center">
                  <span class="fa fa-phone"></span>
                </div>
                <div class="text">
                  <p><span>Phone:</span> <a href="tel://9142000157">(914) 200-0157</a></p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="dbox w-100 text-center">
                <div class="icon d-flex align-items-center justify-content-center">
                  <span class="fa fa-paper-plane"></span>
                </div>
                <div class="text">
                  <p><span>Email:</span> <a href="mailto:info@mariopublishers.com">info@mariopublishers.com</a></p>
                </div>
              </div>
            </div>
          </div>
          <div class="row no-gutters">
            <div class="col-md-7">
              <div class="contact-wrap w-100 py-3 px-5">
                <h3 class="mb-4">Contact Us</h3>
                <form id="contact-form" class="contactForm" method="post" action="{{ route('client.store') }}" enctype="multipart/form-data">
                  @csrf
                  <div class="row">
                    <div class="col-md-12">
                      <div class="alert alert-success contact_msg" style="display: none" role="alert">
                        Your message was sent successfully.
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="label" for="name">Full Name <span style="color: red;">*</span></label>
                        <input name="name" id="name" type="text" class="form-control" placeholder="Your Full Name" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="label" for="email">Email Address <span style="color: red;">*</span></label>
                        <input name="email" id="email" type="email" class="form-control" placeholder="Your Email Address" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="label" for="phone">Phone Number <span style="color: red;">*</span></label>
                        <input name="phone" id="phone" type="text" class="form-control" placeholder="Your Phone Number" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="label" for="subject">Subject <span style="color: grey;">(Optional)</span></label>
                        <input name="subject" id="subject" type="text" class="form-control" placeholder="Your Query Topic">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label class="label" for="service">Select Services <span style="color: grey;">(Optional)</span></label>
                        <div id="service" style="border: none; padding: 0;">
                          @foreach ($services as $service)
                          <label style="display: inline-block; margin-right: 15px; color: rgba(0, 0, 0, 0.7);">
                            <input type="checkbox" name="service[]" value="{{ $service->title }}"> {{ $service->title }}
                          </label>
                          @endforeach
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label class="label" for="message">Message <span style="color: grey;">(Optional)</span></label>
                        <textarea name="message" class="form-control" id="message" cols="30" rows="4" placeholder="Message"></textarea>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="label" for="document">Upload Document <span style="color: grey;">(Optional)</span></label>
                        <input name="document" id="document" type="file" class="form-control" accept=".pdf,.doc,.docx">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group text-right pt-4">
                        <input name="submit" type="submit" value="Send Message" class="btn btn-primary rounded">
                        <div class="submitting"></div>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <div class="col-md-5 order-md-first align-items-stretch" style="background-image: url(images/about-1.jpg);background-size: cover;background-repeat: no-repeat;background-position: center center;border-radius: 30px 0 0 30px;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="google-map">
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4001.228858941179!2d-73.76975858769804!3d41.03096051790748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c2943714c7740d%3A0xec77640a020a7be7!2s65%20Court%20St%2C%20White%20Plains%2C%20NY%2010601%2C%20USA!5e1!3m2!1sen!2s!4v1738608812645!5m2!1sen!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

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
          document.querySelector('.contact_msg').style.display = 'block';
          document.querySelector('.contact_msg').textContent = 'Your message was sent successfully.';
          this.reset(); // Reset form fields
        } else {
          console.error('Form submission error:', data.message);
        }
      })
      .catch(error => console.error('Error:', error));
  });
</script>

@endsection