<?php
// safaroute.php (single file, professional UI)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SafeRoute</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
       .cta-section {
      background: linear-gradient(90deg, #0d6efd, #6f42c1);
      color: #fff;
      text-align: center;
      padding: 80px 20px;
    }
    .cta-section h2 {
      font-size: 2.2rem;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .cta-section p {
      font-size: 1.1rem;
      margin-bottom: 30px;
    }
    .cta-btn {
      background: #fff;
      color: #6f42c1;
      font-weight: 600;
      border-radius: 50px;
      padding: 12px 30px;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }
    .cta-btn:hover {
      background: #f1f1f1;
      color: #0d6efd;
      transform: translateY(-3px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
      .feature-card {
      border: none;
      border-radius: 15px;
      padding: 30px 20px;
      height: 100%;
      background-color: rgba(245, 245, 245, 0.437);
      box-shadow: 0 10px 15px rgba(0,0,0,0.05);
      text-align: center;
      transition: all 0.3s ease;
    }
    .feature-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .feature-icon {
      font-size: 1rem;   /* Bigger icon */
      border-radius: 15px;
      padding: 18px;
      margin-bottom: 20px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #fff;
    }
    .icon-blue { background: #0d6efd; }
    .icon-purple { background: #6f42c1; }
    .icon-indigo { background: #6610f2; }
    .icon-orange { background: #fd7e14; }
    .feature-card h5 {
      font-weight: 600;
      margin-bottom: 12px;
      font-size: 1.2rem;
    }
    .feature-card p {
      font-size: 0.95rem;
      color: #555;
      margin: 0;
    }
    header {
      text-align: center;
      margin-bottom: 2rem;
      animation: fadeIn 1s ease-in-out;
    }
    header h1 {
      font-weight: 700;
      font-size: 2.6rem;
      background: linear-gradient(90deg, #4facfe, #6a11cb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    header p {
      font-size: 1.1rem;
      color: #444;
      max-width: 650px;
      margin: 0 auto;
    }
    .tagline {
      display: inline-block;
      background: #ede7f6;
      color: #6a11cb;
      font-weight: 500;
      margin-top: 70px;
      padding: .4rem 1rem;
      border-radius: 20px;
      font-size: .9rem;
      margin-bottom: 1rem;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 28px rgba(0,0,0,.2);
    }
    .card h4 {
      font-weight: 600;
    }
    .nav-tabs {
      border: none;
      justify-content: center;
    }
    .nav-tabs .nav-link {
      border: none;
      font-weight: 500;
      color: #555;
      transition: 0.3s;
    }
    .nav-tabs .nav-link.active {
      color: #fff;
      background: linear-gradient(90deg, #4facfe, #6a11cb);
      border-radius: 20px;
      padding: .4rem 1.2rem;
    }
    .btn {
      border-radius: 30px;
      transition: all 0.3s ease;
    }
    .btn:hover {
      transform: scale(1.03);
    }
    footer {
      text-align: center;
      font-size: .9rem;
      color: #666;
      margin-top: 2rem;
    }
    footer i {
      color: #0d6efd;
    }
    @keyframes fadeIn {
      from {opacity:0; transform: translateY(-20px);}
      to {opacity:1; transform: translateY(0);}
    }
     section {
      padding: 80px 0;
    }
    .section-title {
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 40px;
      text-align: center;
      color: #333;
    }
    /* Feature Cards */
    .feature-card {
      transition: all 0.3s ease;
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      text-align: center;
    }
    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .feature-icon {
  
      margin-bottom: 15px;
    }
    /* Testimonial Cards */
    .testimonial-card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      padding: 25px;
      background-color: white;
      transition: all 0.3s ease;
    }
    .testimonial-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .testimonial-stars {
      color: #ffc107;
      margin-bottom: 15px;
    }
    .testimonial-footer {
      margin-top: 15px;
      font-size: 0.9rem;
      color: #666;
    }
  </style>
</head>
<body>

  <!-- Hero Section -->
  <header>
    <div class="tagline">⭐ Trusted by 50,000+ women worldwide</div>
    <h1>Navigate with <span>Confidence</span></h1>
    <p>SafeRoute uses AI-powered safety analysis to recommend the most secure routes, not just the fastest ones. Travel confidently with real-time protection.</p>
  </header>

  <!-- Login/SignUp Card -->
  <div class="container d-flex justify-content-center">
    <div class="card p-4" style="max-width: 440px; width: 100%;">
      <div class="text-center mb-3">
        <div class="bg-gradient d-inline-flex align-items-center justify-content-center rounded-circle text-white" 
             style="width:65px;height:65px;background: linear-gradient(90deg, #4facfe, #6a11cb);">
          <i class="bi bi-shield-lock-fill fs-2"></i>
        </div>
        <h4 class="mt-3">Welcome to SafeRoute</h4>
        <p class="text-muted">Your safety is our priority</p>
      </div>

      <!-- Tabs -->
      <ul class="nav nav-tabs mb-3" id="authTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="signin-tab" data-bs-toggle="tab" data-bs-target="#signin" type="button" role="tab">Sign In</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup" type="button" role="tab">Sign Up</button>
        </li>
      </ul>

      <div class="tab-content" id="authTabContent">
        <!-- Sign In Form -->
        <div class="tab-pane fade show active" id="signin" role="tabpanel">
          <form>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" placeholder="Enter your email">
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" placeholder="Enter your password">
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-primary w-50">Sign In</button>
            </div>
          </form>
        </div>

        <!-- Sign Up Form -->
        <div class="tab-pane fade" id="signup" role="tabpanel">
          <form>
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" placeholder="Enter your name">
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" placeholder="Enter your email">
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" placeholder="Create a password">
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-primary w-50">Sign Up</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
   <div class="container text-center mt-3">
      <p>✅ Free to use &nbsp; ✅ Privacy focused &nbsp; ✅ 24/7 support</p>
    </div>
  <!-- Features Section -->
   <div class="d-flex justify-content-center mb-2 rounded-5 border-black">
   <span class="border border-dark rounded-5 p-1 px-3 mt-5"> Feature </span>
   </div>
 <section class="py-5">
  <div class="container">
    <div class="row g-4">
      
      <!-- Card 1 -->
      <div class="col-md-6 col-lg-3">
        <div class="feature-card h-100">
          <div class="feature-icon icon-blue">
            <i class="bi bi-shield-lock-fill"></i>
          </div>
          <h5>Smart Safety Scoring</h5>
          <p>AI analyzes crime data, lighting conditions, crowd density, and more to score route safety in real-time.</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6 col-lg-3">
        <div class="feature-card h-100">
          <div class="feature-icon icon-purple">
            <i class="bi bi-geo-alt-fill"></i>
          </div>
          <h5>Live Location Sharing</h5>
          <p>Share your journey with trusted contacts and receive automatic check-ins for peace of mind.</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-6 col-lg-3">
        <div class="feature-card h-100">
          <div class="feature-icon icon-indigo">
            <i class="bi bi-people-fill"></i>
          </div>
          <h5>Emergency Network</h5>
          <p>Instant SOS alerts to emergency contacts and local authorities with one-tap activation.</p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-6 col-lg-3">
        <div class="feature-card h-100">
          <div class="feature-icon icon-orange">
            <i class="bi bi-exclamation-triangle-fill"></i>
          </div>
          <h5>Community Reporting</h5>
          <p>Help improve safety for everyone by reporting incidents and unsafe areas anonymously.</p>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- Testimonials Section -->

  <section id="testimonials" class="bg-light">
         <div class="d-flex justify-content-center mb-5 rounded-5 border-black">
   <span class="border border-dark rounded-5 p-1 px-3"> Testimonials </span>
   </div>
    <div class="container">
      <h2 class="section-title">What Our Clients Say</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="testimonial-card">
            <div class="testimonial-stars">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star"></i>
            </div>
            <p>"This service is amazing. It has really simplified my daily tasks!"</p>
            <div class="testimonial-footer">
              <strong>Amit Sharma</strong><br>
              Pune, India
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial-card">
            <div class="testimonial-stars">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
            <p>"Outstanding features and excellent support. Highly recommended!"</p>
            <div class="testimonial-footer">
              <strong>Priya Verma</strong><br>
              Mumbai, India
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial-card">
            <div class="testimonial-stars">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-half"></i>
              <i class="bi bi-star"></i>
            </div>
            <p>"Good experience overall, though I’d like to see more customization options."</p>
            <div class="testimonial-footer">
              <strong>Rohit Singh</strong><br>
              Delhi, India
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
    <section class="cta-section">
    <div class="container">
      <h2>Ready to Navigate Safely?</h2>
      <p>Join thousands of women who trust SafeRoute for their daily journeys. Start your safer navigation experience today.</p>
      <a href="#" class="cta-btn">Get Started Free →</a>
    </div>
  </section>
  <!-- Footer -->
  <footer class="mt-4">
   
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
