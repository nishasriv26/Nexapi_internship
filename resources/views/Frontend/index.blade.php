@extends('Frontend.layouts.main')

@section('main-container')




<div class="floating-icons-container-home">
  <div class="gradient-overlay-home "></div>

  <!-- Right Image -->
  <img src="{{asset('public/Frontend-asset/asset/image/adversting-removebg-preview.png')}}" class="side-image-right-image-home" alt="Right Illustration">

  <!-- Center Content -->
  <div class="center-content">
    <div class="title">
      Offer The 
      <span class="highlight">Best Training</span> <br>
      With <span class="highlight">Nexapi</span><br>
      <span class="subtitle">Center of Excellence</span>
    </div>
  </div>

  <div class="rotating-icons">
  <img src="https://cdn-icons-png.flaticon.com/512/5968/5968350.png" class="icon" alt="Python" />
  <img src="https://cdn-icons-png.flaticon.com/512/5968/5968292.png" class="icon" alt="JavaScript" />
  <img src="https://cdn-icons-png.flaticon.com/512/5968/5968282.png" class="icon" alt="Java" />
  <img src="https://cdn-icons-png.flaticon.com/512/732/732212.png" class="icon" alt="HTML" />
  <img src="https://cdn-icons-png.flaticon.com/512/732/732190.png" class="icon" alt="CSS" />
  <img src="https://cdn-icons-png.flaticon.com/512/919/919836.png" class="icon" alt="Django" />
  <img src="https://cdn-icons-png.flaticon.com/512/6132/6132222.png" class="icon" alt="C++" />
  <img src="https://cdn-icons-png.flaticon.com/512/919/919830.png" class="icon" alt="PHP" />
</div>

</div>


<section class="coex-section">
  <div class="coex-header">
    <h2>Center Of Excellence</h2>
    <a href="#">See All Features</a>
  </div>

  <div class="coex-grid">
    <div class="coex-card">
      <i class="fas fa-chart-line"></i>
      <h3>CRM Management</h3>
      <p>Generate, Manage, and Convert leads into Customers.</p>
    </div>

    <div class="coex-card">
      <i class="fas fa-search"></i>
      <h3>SEO</h3>
      <p>Improving your website's visibility on search engines.</p>
    </div>

    <div class="coex-card">
      <i class="fas fa-bullhorn"></i>
      <h3>Social Media</h3>
      <p>Marketing products and services via social platforms.</p>
    </div>

    <div class="coex-card">
      <i class="fab fa-android"></i>
      <h3>Android Apps</h3>
      <p>Developing apps for Android smartphones and tablets.</p>
    </div>

    <div class="coex-card">
      <i class="fab fa-apple"></i>
      <h3>iOS Apps</h3>
      <p>Creating polished and smooth iOS mobile applications.</p>
    </div>

    <div class="coex-card">
      <i class="fab fa-react"></i>
      <h3>React</h3>
      <p>Build interactive UI components with JavaScript.</p>
    </div>

    <div class="coex-card">
      <i class="fab fa-angular"></i>
      <h3>Angular</h3>
      <p>Dynamic SPAs using Angular framework.</p>
    </div>

    <div class="coex-card">
      <i class="fas fa-image"></i>
      <h3>Photoshop</h3>
      <p>Professional photo editing and design skills.</p>
    </div>
  </div>
</section>





  <!------------------- about-us  ----------------------->

  <section class="about-us">
  <div class="svg-bg">
    <!-- Decorative SVG shape (optional) -->
    <svg viewBox="0 0 1440 320"><path fill="#eaf4ff" fill-opacity="1" d="M0,224L48,213.3C96,203,192,181,288,192C384,203,480,245,576,240C672,235,768,181,864,160C960,139,1056,149,1152,160C1248,171,1344,181,1392,186.7L1440,192L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path></svg>
  </div>

  <div class="container">
    <div style="width: 100%;">
  <h1 class="section-title-about-header">About Us</h1>
</div>

    <div class="about-content">
      <div class="image-container-about">
        <img src="{{asset('public/Frontend-asset/asset/image/img-about.jpg')}}" alt="CoE Image">
      </div>
      <div class="text-container">
        <h2>First Choice For COE Anywhere</h2>
        <p>
          A First Choice Center of Excellence (CoE) is a strategic initiative aimed at building a specialized, high-performing team or unit focused on a particular domain of expertise. As the first CoE within an organization, it plays a key role in shaping future centers and fostering ongoing improvement and innovation.
        </p>
        <div class="features-grid">
          <div class="feature-item"><i class="fa-solid fa-circle-check"></i><strong>Innovation & Agility</strong></div>
          <div class="feature-item"><i class="fa-solid fa-circle-check"></i> <strong>Strategic Alignment</strong></div>
          <div class="feature-item"><i class="fa-solid fa-circle-check"></i> <strong>Focused Expertise</strong></div>
          <div class="feature-item"><i class="fa-solid fa-circle-check"></i> <strong>Quality Assurance</strong></div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="counter-section-enhanced">
  <!-- Decorative SVG Wave Background -->
  <svg class="wave-bg" viewBox="0 0 1440 320">
    <path fill="#e0f1ff" fill-opacity="1" d="M0,96L60,117.3C120,139,240,181,360,186.7C480,192,600,160,720,154.7C840,149,960,171,1080,192C1200,213,1320,235,1380,245.3L1440,256L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
  </svg>

  <div class="counter-box">
    <i class="fas fa-briefcase"></i>
    <div class="counter-number" data-target="1">0+</div>
    <div class="counter-text">Years<br>Of Experience</div>
  </div>

  <div class="counter-box">
    <i class="fas fa-chart-line"></i>
    <div class="counter-number" data-target="52">0%</div>
    <div class="counter-text">Year on<br>Year Growth</div>
  </div>

  <div class="counter-box">
    <i class="fas fa-globe-asia"></i>
    <div class="counter-number" data-target="1">0+</div>
    <div class="counter-text">Countries<br>Of Operation</div>
  </div>
</section>






<section class="certification-section-premium" id="certSection">
  <!-- Decorative SVG -->
  <svg class="cert-svg-shape" viewBox="0 0 500 150" preserveAspectRatio="none">
    <path d="M0.00,49.98 C150.00,150.00 349.85,-50.00 500.00,49.98 L500.00,150.00 L0.00,150.00 Z"
      style="stroke: none; fill: #dcefff;"></path>
  </svg>

  <div class="cert-container">
    <div class="cert-left">
      <h2><i class="fas fa-award"></i> Certified By Nexapi</h2>
      <p>
        Gain industry-recognized credentials backed by real-world knowledge.  
        Nexapi certification proves your excellence, passion, and expertise.  
        Step forward confidently into the professional world with proof of your mastery.
      </p>
      <a href="#" class="cert-btn">Download Sample</a>
    </div>

    <div class="cert-right">
      <div class="glass-card">
        <div class="cert-ribbon">Official</div>
        <img src="{{asset('public/Frontend-asset/asset/image/certificate.webp')}}" alt="Certificate" />
      </div>
    </div>
  </div>
</section>



<section class="testimonial-glass-section">
  <h1 class="testimonial-title-h1 ">Testimonial !</h1>
  <h2 class="testimonial-title">What Our Students Say</h2>

  <div class="swiper testimonial-swiper">
    <div class="swiper-wrapper">
      <!-- Slide 1 -->
      <div class="swiper-slide testimonial-glass-card">
        <p>"The team at Nexapi helped me transform my career!"</p>
        <div class="testimonial-person">
          <img src="{{asset('public/Frontend-asset/asset/image/team/boy.png')}} alt="Person">
          <div>
            <h4>Sanjeev Kumar</h4>
            <span>Web Developer</span>
            <div class="rating">★★★★★</div>
          </div>
        </div>
      </div>
      <!-- Slide 2 -->
      <div class="swiper-slide testimonial-glass-card">
        <p>"Amazing guidance, quality learning environment!"</p>
        <div class="testimonial-person">
          <img src="{{asset('public/Frontend-asset/asset/image/team/boy.png')}}" alt="Person">
          <div>
            <h4>Priya Sharma</h4>
            <span>Python Learner</span>
            <div class="rating">★★★★★</div>
          </div>
        </div>
      </div>
      <!-- Slide 3 -->
      <div class="swiper-slide testimonial-glass-card">
        <p>"Great courses and amazing team. Highly recommended!"</p>
        <div class="testimonial-person">
          <img src="{{asset('public/Frontend-asset/asset/image/team/boy.png')}}" alt="Person">
          <div>
            <h4>Amit Singh</h4>
            <span>React Intern</span>
            <div class="rating">★★★★☆</div>
          </div>
        </div>
      </div>
      <div class="swiper-slide testimonial-glass-card">
        <p>"Great courses and amazing team. Highly recommended!"</p>
        <div class="testimonial-person">
          <img src="{{asset('public/Frontend-asset/asset/image/team/boy.png')}}" alt="Person">
          <div>
            <h4>Amit Singh</h4>
            <span>React Intern</span>
            <div class="rating">★★★★☆</div>
          </div>
        </div>
      </div>
      <div class="swiper-slide testimonial-glass-card">
        <p>"Great courses and amazing team. Highly recommended!"</p>
        <div class="testimonial-person">
          <img src="{{asset('public/Frontend-asset/asset/image/team/boy.png')}}" alt="Person">
          <div>
            <h4>Amit Singh</h4>
            <span>React Intern</span>
            <div class="rating">★★★★☆</div>
          </div>
        </div>
      </div>
      <div class="swiper-slide testimonial-glass-card">
        <p>"Great courses and amazing team. Highly recommended!"</p>
        <div class="testimonial-person">
          <img src="{{asset('public/Frontend-asset/asset/image/team/boy.png')}}" alt="Person">
          <div>
            <h4>Amit Singh</h4>
            <span>React Intern</span>
            <div class="rating">★★★★☆</div>
          </div>
        </div>
      </div>
      <div class="swiper-slide testimonial-glass-card">
        <p>"Great courses and amazing team. Highly recommended!"</p>
        <div class="testimonial-person">
          <img src="{{asset('public/Frontend-asset/asset/image/team/boy.png')}}" alt="Person">
          <div>
            <h4>Amit Singh</h4>
            <span>React Intern</span>
            <div class="rating">★★★★☆</div>
          </div>
        </div>
      </div>
    </div>
    <!-- Navigation -->
    <div class="swiper-pagination"></div>
  </div>
</section>



<!-- =======================
     ENHANCED FULL-WIDTH FAQ SECTION
======================= -->
<section class="faq-section">
  <svg class="faq-bg" viewBox="0 0 1440 320">
    <path fill="#dceeff" fill-opacity="1"
      d="M0,128L48,160C96,192,192,256,288,272C384,288,480,256,576,229.3C672,203,768,181,864,176C960,171,1056,181,1152,197.3C1248,213,1344,235,1392,245.3L1440,256L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z">
    </path>
  </svg>

  <div class="faq-container">
    <div class="faq-header">
      <h2>Frequently Asked Questions</h2>
      <p>Find quick answers to the most common queries about Nexapi</p>
    </div>

    <div class="faq-list">
      <div class="faq-card">
        <div class="faq-question">
          <h3>What is Nexapi?</h3>
        </div>
        <div class="faq-answer">
          Nexapi is an innovative platform recognized globally for tech solutions and excellence.
        </div>
      </div>

      <div class="faq-card">
        <div class="faq-question">
          <h3>How do I get started?</h3>
        </div>
        <div class="faq-answer">
          Start by signing up, exploring our tools, and accessing our comprehensive documentation.
        </div>
      </div>

      <div class="faq-card">
        <div class="faq-question">
          <h3>Do you offer customer support?</h3>
        </div>
        <div class="faq-answer">
          Yes, 24/7 chat and email support is available for all our customers worldwide.
        </div>
      </div>

      <div class="faq-card">
        <div class="faq-question">
          <h3>Is Nexapi suitable for startups?</h3>
        </div>
        <div class="faq-answer">
          Absolutely. We have tailored solutions for startups, SMEs, and large enterprises.
        </div>
      </div>
    </div>
  </div>
</section>





<section class="featured-section">
  <svg class="featured-bg-svg" viewBox="0 0 1440 320">
    <path fill="#e0ecff" fill-opacity="1" d="M0,64L48,90.7C96,117,192,171,288,181.3C384,192,480,160,576,154.7C672,149,768,171,864,160C960,149,1056,107,1152,90.7C1248,75,1344,85,1392,90.7L1440,96L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path>
  </svg>

  <h1>Featured</h1>
  <h2>In All Over the World</h2>
  <p>Nexapi’s innovative solutions have been recognized by institutions and media across the globe for enabling Centers of Excellence and vocational excellence.</p>
  <button>Explore All</button>

  <!-- Floating logos -->
  <div class="logos">
    <div class="logo logo1"><img src="{{asset('public/Frontend-asset/asset/image/1.png')}}" alt="AWS"></div>
    <div class="logo logo2"><img src="{{asset('public/Frontend-asset/asset/image/n.png')}}" alt="Netflix"></div>
    <div class="logo logo3"><img src="{{asset('public/Frontend-asset/asset/image/drive.png')}}" alt="Google Drive"></div>
    <div class="logo logo4"><img src="{{asset('public/Frontend-asset/asset/image/slack.png')}}" alt="Slack"></div>
    <div class="logo logo5"><img src="{{asset('public/Frontend-asset/asset/image/notion.png')}}" alt="Notion"></div>
    <div class="logo logo6"><img src="{{asset('public/Frontend-asset/asset/image/Dropbox.png')}}" alt="Dropbox"></div>
  </div>
</section>


@endsection


 