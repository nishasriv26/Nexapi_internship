@extends('Frontend.layouts.main')

@section('main-container')

<!-- Contact Section with Heading -->
<section class="contact">
  <div class="bg-layer"></div>
  <div class="content">
    <h1>Contact Us</h1>
    <nav class="breadcrumb">
      <a href="index.html">Home</a> / <span>Contact</span>
    </nav>
  </div>
</section>


<div class="get-in-touch-wrapper">
  <div class="get-in-touch-text">
    Get in touch with us
  </div>
  <svg class="background-svg" viewBox="0 0 1440 320">
    <path fill="#0b1a3c" fill-opacity="0.3"
      d="M0,160L48,176C96,192,192,224,288,224C384,224,480,192,576,186.7C672,181,768,203,864,213.3C960,224,1056,224,1152,202.7C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
    </path>
  </svg>
</div>


<section class="contact-section">
  <div class="contact-container">
    
    <!-- LEFT SIDE: Contact Info -->
    <div class="contact-left">
      <h2>CONTACT US</h2>
      <h3>We'd love to hear from you.</h3>
      <p>While we're good with smoke signals, there are easier ways to get in touch.</p>

      <div class="divider"></div>

      <div class="contact-info">
        <p><strong>Address:</strong><br />C-4 Office No-S-A1 Sector -63, Noida, India</p>
        <p><strong>Phone:</strong><br />9808504655, 9717763279</p>
        <p><strong>Landline:</strong><br />0120-4730853</p>
        <p><strong>Email:</strong><br />info@nexapi.online</p>
      </div>

      <div class="social-icons">
        <span><i class="fab fa-facebook-f"></i></span>
        <span><i class="fab fa-twitter"></i></span>
        <span><i class="fab fa-linkedin-in"></i></span>
        <span><i class="fab fa-instagram"></i></span>
      </div>
    </div>

    <!-- RIGHT SIDE: Contact Form -->
    <div class="contact-right">
      <h2>Have any question?</h2>
      <form>
        <input type="text" placeholder="Full Name" required />
        <input type="email" placeholder="Your Email" required />
        <input type="tel" placeholder="Phone Number" required />
        <select required>
          <option value="">Your Inquiry About</option>
          <option value="services">Services</option>
          <option value="pricing">Pricing</option>
          <option value="partnership">Partnership</option>
        </select>
        <textarea placeholder="Message..." rows="6"></textarea>
        <button type="submit">Send your Request</button>
      </form>
    </div>

  </div>
</section>

<!-- Contact Demo Section -->
<section class="contact-demo-section">
  <div class="contact-demo-header">
    <h1>Book a Demo!</h1>
    <p>We will contact you within 24h after receiving your request.</p>
  </div>

  <div class="contact-demo-card-container">
    <!-- Phone -->
    <div class="contact-demo-card">
      <div class="contact-demo-icon contact-demo-phone">
        <i class="fa-solid fa-phone"></i>
      </div>
      <div class="contact-demo-text">
        <h3>Call & WhatsApp</h3>
        <p>+91 98765 43210</p>
        <p>+91 98765 43210</p>
      </div>
    </div>

    <!-- Email -->
    <div class="contact-demo-card">
      <div class="contact-demo-icon contact-demo-email">
        <i class="fa-solid fa-envelope"></i>
      </div>
      <div class="contact-demo-text">
        <h3>Email</h3>
        <p>info@nexapi.com</p>
        <p>support@nexapi.com</p>
      </div>
    </div>

    <!-- Location -->
    <div class="contact-demo-card">
      <div class="contact-demo-icon contact-demo-location">
        <i class="fa-solid fa-location-dot"></i>
      </div>
      <div class="contact-demo-text">
        <h3>Visit Us</h3>
        <p>C-4, Office No-S-A1</p>
        <p>Sector -63, Noida, India</p>
      </div>
    </div>
  </div>
</section>








<section>
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3500.117171527576!2d77.41410297495877!3d28.686141381645143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cf1e2bd8a5fb9%3A0xb402bbe58513c4d7!2sEternity%20Global%20Technology%20Solution%20LLP!5e0!3m2!1sen!2sin!4v1749266920699!5m2!1sen!2sin"
        width="100%"
        height="450"
        style="border: 0"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>
    </section>


@endsection
  