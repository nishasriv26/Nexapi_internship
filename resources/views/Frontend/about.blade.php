@extends('Frontend.layouts.main')

@section('main-container')


   <section class="about-banner">
  <div class="gradient-overlay-about"></div>
  <div class="about-text-box">
   
    <div class="about-text">About Us</div>
     <a href="index.html" class="about-home-link">← Home</a>
  </div>
  <svg class="curve-divider" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100">
    <path fill="#ffffff" fill-opacity="1"
      d="M0,0 C360,100 1080,0 1440,100 L1440,0 L0,0 Z"></path>
  </svg>
</section>


<section class="about-container">
  <div class="about-left-image">
    <img src="{{asset('public/Frontend-asset/asset/image/about/about.jpg')}}" alt="About Illustration" />
  </div>
  <div class="about-right card-style">
    <h2>ABOUT THE COMPANY</h2>
    <h4>Empowering Youth Through Future-Ready Skills</h4>
    <p>
      At <strong>Nexapi Training Solutions</strong>, we believe that the future of India lies in the
      digital empowerment of every student. As a leading provider of vocational education and
      skill development, our mission is to bridge the gap between academic knowledge and
      industry-ready skills — especially in the fields of Information Technology and Digital Innovation.
    </p>

    <p>
      We are proud to be aligned with the <strong>National Education Policy (NEP) 2020</strong> and
      actively contribute to the <strong>PM SHRI</strong> (Pradhan Mantri Schools for Rising India) initiative.
      Our programs are designed to transform learners in JNVs, KVs, Government, and Private Schools
      into confident, capable, and career-ready individuals.
    </p>
  </div>
</section>

 
     <!-- Our Mission -->
  <section class="section">
    <div class="section-image">
      <img src="{{asset('public/Frontend-asset/asset/image/mission.png')}}" alt="Mission">
    </div>
    <div class="section-text">
      <h2>Our Mission</h2>
      <p style="color: white;">
      To deliver innovative, practical, and inclusive vocational training that empowers 
      students with 21st-century skills, preparing them for higher education, entrepreneurship,
       and employment in a tech-driven world.      </p>
    </div>
  </section>

  <!-- Our Vision -->
  <section class="section">
    <div class="section-image1">
      <img src="{{asset('public/Frontend-asset/asset/image/vision.png')}}" alt="Vision">
    </div>
    <div class="section-text1">
      <h2>Our Vision</h2>
      <p style="color: white;">To become India’s most trusted partner for school-based vocational training,
         helping schools implement the vision of NEP 2020 through structured, scalable,
          and skill-based learning modules..
      </p>
    </div>
  </section>

<section class="info-section">

  <div class="info-card">
    <h3>💼 What We Do</h3>
    <ul>
      <li>Deliver NSQF-aligned vocational training</li>
      <li>Hybrid online + classroom models</li>
      <li>Project-based creative learning</li>
      <li>Globally relevant digital skills</li>
      <li>Teacher training & certifications</li>
    </ul>
  </div>

  <div class="divider"></div>

  <div class="info-card">
    <h3>🧑‍🎓 Who We Work With</h3>
    <ul>
      <li>Jawahar Navodaya Vidyalayas (JNVs)</li>
      <li>Kendriya Vidyalayas (KVs)</li>
      <li>State-run Government Schools</li>
      <li>CBSE & State Board Private Schools</li>
      <li>NGOs, Skill Councils & CSR Partners</li>
    </ul>
  </div>

  <div class="divider"></div>

  <div class="info-card">
    <h3>📚 Core Training Areas</h3>
    <ul>
      <li>Digital Literacy & Productivity Tools</li>
      <li>Basic & Intermediate Coding</li>
      <li>Cyber Safety & Internet Use</li>
      <li>Emerging Tech: AI, IoT, Cloud, Robotics</li>
      <li>Career & Life Skills</li>
    </ul>
  </div>

  <div class="divider"></div>

  <div class="info-card">
    <h3>✅ Why Choose Nexapi?</h3>
    <ul>
      <li>Aligned with NEP 2020 & PM SHRI</li>
      <li>Custom programs by school type</li>
      <li>Certified trainers & experts</li>
      <li>Real-world student outcomes</li>
      <li>Industry-grade certifications</li>
    </ul>
  </div>
</section>

<section class="timeline-section">
  <h1>Timeline</h1>
  <h2>🚀 Journey Was Started</h2>

  <div class="timeline-wrapper" id="timelineWrapper">
    <div class="timeline" id="timeline">
      <div class="timeline-card">
        <small class="year">2024</small>
        <div class="quarter">Q1</div>
        <h3>Founding & Early Growth</h3>
        <p>Company founded as part of a CEO (Center of Excellence) initiative.</p>
      </div>
      <div class="timeline-card">
        <small class="year">2024</small>
        <div class="quarter">Q2</div>
        <h3>Official Beta Launch</h3>
        <p>Curriculum finalized with key technologies like React, Node.js, APIs, and databases.</p>
      </div>
      <div class="timeline-card">
        <small class="year">2024</small>
        <div class="quarter">Q3</div>
        <h3>Rolling Up Sleeves</h3>
        <p>We expanded training programs by adding modules like Cloud Computing, AI, and DevOps to help students grow technically.</p>
      </div>
      <div class="timeline-card">
        <small class="year">2024</small>
        <div class="quarter">Q4</div>
        <h3>Design Rewards</h3>
        <p>Secured government/private funding through participation in tech innovation challenges and schemes.</p>
      </div>
      <div class="timeline-card">
        <small class="year">2025</small>
        <div class="quarter">Q1–Q2</div>
        <h3>Featured on Envato</h3>
        <p>Launched exclusive corporate upskilling programs for working professionals under global platforms.</p>
      </div>
      <div class="timeline-card">
        <small class="year">2025</small>
        <div class="quarter">2025</div>
        <h3>Future Goals</h3>
        <p>Establish our brand as a recognized tech training hub and expand into freelancing and innovation services.</p>
      </div>
    </div>
  </div>

  <!-- Optional: SVG bottom decoration -->
  <div class="svg-curve">
    <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
      <path d="M0,30 C480,100 960,0 1440,70 L1440,100 L0,100 Z" fill="#e1e9ed" />
    </svg>
  </div>
</section>


<div class="job-list">
  <div class="job-card">
    <div class="job-info">
      <h3><i class="fas fa-code"></i> Software Engineer</h3>
      <p class="job-meta">
        <span class="badge">Full-time</span>
        <span><i class="fas fa-map-marker-alt"></i> London, UK</span>
      </p>
    </div>
    <button class="apply-btn">Apply Now</button>
  </div>
  <div class="job-card">
    <div class="job-info">
      <h3><i class="fas fa-pencil-ruler"></i> Product Designer</h3>
      <p class="job-meta">
        <span class="badge">Full-time</span>
        <span><i class="fas fa-map-marker-alt"></i> Newark, NJ</span>
      </p>
    </div>
    <button class="apply-btn">Apply Now</button>
  </div>
  <div class="job-card">
    <div class="job-info">
      <h3><i class="fas fa-laptop-code"></i> Junior Frontend Developer</h3>
      <p class="job-meta">
        <span class="badge">Full-time</span>
        <span><i class="fas fa-map-marker-alt"></i> Brooklyn, NY</span>
      </p>
    </div>
    <button class="apply-btn">Apply Now</button>
  </div>
  <div class="job-card">
    <div class="job-info">
      <h3><i class="fas fa-pen-nib"></i> Junior Copywriter</h3>
      <p class="job-meta">
        <span class="badge">Full-time</span>
        <span><i class="fas fa-map-marker-alt"></i> London, UK</span>
      </p>
    </div>
    <button class="apply-btn">Apply Now</button>
  </div>
  <div class="job-card">
    <div class="job-info">
      <h3><i class="fas fa-coins"></i> Finance Executive</h3>
      <p class="job-meta">
        <span class="badge">Full-time</span>
        <span><i class="fas fa-map-marker-alt"></i> Newark, NJ</span>
      </p>
    </div>
    <button class="apply-btn">Apply Now</button>
  </div>

</div>

@endsection



