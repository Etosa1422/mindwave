<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mindwave – Student Community & EdTech Platform</title>
  <meta name="description" content="Mindwave is an innovative platform for Nigerian students—learning, community, loans, marketplace, project help, and more." />

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  
  <!-- AOS Animation Library -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script> 

  <style>
    :root{
      --mw-primary:#1E3A8A; /* Deep Blue */
      --mw-primary-light: #2d4ba0;
      --mw-accent:#F97316;  /* Orange */
      --mw-accent-light: #ff8c3a;
      --mw-white:#FFFFFF;   /* White */
      --mw-muted:#6b7280;   /* Gray-500 */
      --mw-bg:#f8fafc;      /* Slate-50 */
      --mw-card-bg: rgba(255, 255, 255, 0.95);
    }

    html{ scroll-behavior:smooth; }

    body{
      background: var(--mw-bg);
      color:#0f172a; /* slate-900 */
      font-feature-settings: "liga" 1, "kern" 1;
      overflow-x: hidden;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: var(--mw-bg);
    }
    ::-webkit-scrollbar-thumb {
      background: var(--mw-primary);
      border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: var(--mw-accent);
    }

    /* Navbar */
    .navbar{
      background: var(--mw-white);
      box-shadow: 0 6px 20px rgba(2,6,23,.06);
      padding: 0.8rem 0;
      transition: all 0.3s ease;
    }
    .navbar.scrolled {
      padding: 0.5rem 0;
    }
    .navbar .nav-link{
      font-weight:600;
      position: relative;
      padding: 0.5rem 0.8rem !important;
      margin: 0 0.2rem;
      transition: all 0.3s ease;
    }
    .navbar .nav-link::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 2px;
      background: var(--mw-accent);
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }
    .navbar .nav-link:hover::before,
    .navbar .nav-link.active::before {
      width: 80%;
    }
    .navbar .btn-accent{
      background: var(--mw-accent);
      color:#fff;
      border:none;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }
    .navbar .btn-accent::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: var(--mw-accent-light);
      transition: all 0.4s ease;
      z-index: -1;
    }
    .navbar .btn-accent:hover::before {
      left: 0;
    }

    /* Hero */
    .hero{
      position: relative;
      background: radial-gradient(1200px 600px at 80% -20%, rgba(249,115,22,.15), transparent 60%),
                  linear-gradient(135deg, #0b1e63 0%, var(--mw-primary) 55%, #2744aa 100%);
      color: var(--mw-white);
      overflow: hidden;
      padding: 6rem 0;
    }
    .hero .orb{
      position:absolute; 
      inset:auto -10% -40% auto; 
      width:520px; 
      height:520px; 
      border-radius:50%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.25), rgba(255,255,255,0) 60%),
                  radial-gradient(circle at 70% 60%, rgba(249,115,22,.35), rgba(249,115,22,0) 60%);
      filter: blur(6px); 
      opacity:.35;
      animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(5deg); }
    }
    .hero-kicker{
      display:inline-flex; 
      align-items:center; 
      gap:.5rem;
      background: rgba(255,255,255,.12);
      border:1px solid rgba(255,255,255,.2);
      padding:.375rem .75rem; 
      border-radius:999px; 
      font-weight:600;
      backdrop-filter: blur(6px);
      animation: fadeInDown 1s ease;
    }
    .hero-cta .btn{ 
      padding:.8rem 1.1rem; 
      font-weight:700; 
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    .btn-white{ 
      background:#fff; 
      color:#0b1e63; 
      z-index: 1;
    }
    .btn-white::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.8);
      transition: all 0.4s ease;
      z-index: -1;
    }
    .btn-white:hover::before {
      left: 0;
    }
    .btn-outline-white{ 
      border:2px solid #ffffff; 
      color:#fff; 
      background: transparent;
      z-index: 1;
    }
    .btn-outline-white::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: #fff;
      transition: all 0.4s ease;
      z-index: -1;
    }
    .btn-outline-white:hover{ 
      background:#fff; 
      color:#0b1e63; 
    }
    .btn-outline-white:hover::before {
      left: 0;
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes fadeInUp {
      from { 
        opacity: 0;
        transform: translateY(30px);
      }
      to { 
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes fadeInDown {
      from { 
        opacity: 0;
        transform: translateY(-30px);
      }
      to { 
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Sections */
    section{ 
      padding: 100px 0; 
      position: relative;
    }
    .section-title{ 
      font-weight:800; 
      letter-spacing:.2px; 
      position: relative;
      display: inline-block;
    }
    .section-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 60px;
      height: 4px;
      background: var(--mw-accent);
      border-radius: 2px;
    }
    .section-kicker{ 
      color: var(--mw-accent); 
      font-weight:700; 
      text-transform:uppercase; 
      letter-spacing:.12em; 
      display: inline-block;
      margin-bottom: 1rem;
    }

    /* Cards */
    .mw-card{
      background: var(--mw-card-bg); 
      border:1px solid #eaeef3; 
      border-radius:1.25rem;
      box-shadow:0 10px 24px rgba(2,6,23,.06);
      transition: transform .25s ease, box-shadow .25s ease;
      overflow: hidden;
      position: relative;
    }
    .mw-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--mw-primary), var(--mw-accent));
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.3s ease;
    }
    .mw-card:hover::before {
      transform: scaleX(1);
    }
    .mw-card:hover{ 
      transform: translateY(-8px); 
      box-shadow:0 15px 35px rgba(2,6,23,.12); 
    }

    .icon-pill{
      width:56px; 
      height:56px; 
      border-radius:14px; 
      display:grid; 
      place-items:center;
      background: rgba(30,58,138,.08); 
      color: var(--mw-primary);
      transition: all 0.3s ease;
    }
    .mw-card:hover .icon-pill {
      transform: scale(1.1);
      background: rgba(30,58,138,.12);
    }
    .icon-pill.accent{ 
      background: rgba(249,115,22,.12); 
      color: var(--mw-accent);
    }
    .mw-card:hover .icon-pill.accent {
      background: rgba(249,115,22,.18);
    }

    /* Accent Utilities */
    .text-accent{ color: var(--mw-accent) !important; }
    .bg-accent{ background: var(--mw-accent) !important; }
    .bg-primary-mw{ background: var(--mw-primary) !important; }
    .border-accent{ border-color: var(--mw-accent) !important; }

    /* Badge showcase */
    .badge-chip{
      display:inline-flex; 
      align-items:center; 
      gap:.5rem; 
      padding:.35rem .6rem; 
      border-radius:999px;
      border:1px dashed rgba(2,6,23,.12); 
      background:#fff; 
      font-weight:700; 
      font-size:.85rem;
      transition: all 0.3s ease;
    }
    .badge-chip:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .badge-chip .dot{ 
      width:.6rem; 
      height:.6rem; 
      border-radius:50%; 
    }
    .dot-gold{ background:linear-gradient(180deg,#fbbf24,#f59e0b); }
    .dot-silver{ background:linear-gradient(180deg,#cbd5e1,#94a3b8); }
    .dot-bronze{ background:linear-gradient(180deg,#f59e0b,#b45309); }

    /* Timeline */
    .roadmap{ 
      position:relative; 
    }
    .roadmap::before{
      content:""; 
      position:absolute; 
      left:12px; 
      top:0; 
      bottom:0; 
      width:3px; 
      background:linear-gradient(to bottom, var(--mw-accent), rgba(249,115,22,.15));
    }
    .road-step{ 
      position:relative; 
      padding-left:56px; 
      margin-bottom: 2rem;
    }
    .road-step:last-child {
      margin-bottom: 0;
    }
    .road-step .tick{ 
      position:absolute; 
      left:0; 
      width:28px; 
      height:28px; 
      border-radius:50%; 
      background:#fff; 
      border:3px solid var(--mw-accent); 
      display:grid; 
      place-items:center; 
      z-index: 2;
      transition: all 0.3s ease;
    }
    .road-step:hover .tick {
      transform: scale(1.2);
      background: var(--mw-accent);
      color: white;
    }

    /* Footer */
    footer{ 
      background:#0b1e63; 
      color:#e5e7eb; 
      position: relative;
      overflow: hidden;
    }
    footer::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle at center, rgba(255,255,255,0.1) 0%, transparent 70%);
      animation: rotate 20s linear infinite;
    }
    @keyframes rotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    footer a{ 
      color:#fff; 
      text-decoration:none; 
      transition: all 0.3s ease;
      position: relative;
    }
    footer a::before {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 1px;
      background: var(--mw-accent);
      transition: width 0.3s ease;
    }
    footer a:hover::before {
      width: 100%;
    }

    /* Helpers */
    .max-w-2xl{ max-width: 720px; }
    .max-w-3xl{ max-width: 960px; }
    .shadow-soft{ box-shadow:0 8px 20px rgba(2,6,23,.08); }

    /* Particles background */
    .particles-container {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      z-index: 0;
      overflow: hidden;
    }
    .particle {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      animation: float-particle 15s infinite linear;
    }
    @keyframes float-particle {
      0% {
        transform: translateY(0) rotate(0deg);
        opacity: 1;
      }
      100% {
        transform: translateY(-1000px) rotate(720deg);
        opacity: 0;
      }
    }

    /* Loading animation */
    .loading-screen {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--mw-primary);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      transition: opacity 0.5s ease, visibility 0.5s ease;
    }
    .loader {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: inline-block;
      position: relative;
      border: 3px solid;
      border-color: #FFF #FFF transparent;
      box-sizing: border-box;
      animation: rotation 1s linear infinite;
    }
    .loader::after {
      content: '';  
      box-sizing: border-box;
      position: absolute;
      left: 0;
      right: 0;
      top: 0;
      bottom: 0;
      margin: auto;
      border: 3px solid;
      border-color: transparent var(--mw-accent) var(--mw-accent);
      width: 40px;
      height: 40px;
      border-radius: 50%;
      animation: rotationBack 0.5s linear infinite;
      transform-origin: center center;
    }
    @keyframes rotation {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    @keyframes rotationBack {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(-360deg); }
    }

    /* Responsive tweaks */
    @media (max-width: 991.98px){
      .hero h1{ font-size: 2.2rem; }
      section {
        padding: 70px 0;
      }
      .hero {
        padding: 4rem 0;
      }
    }
    @media (max-width: 767.98px) {
      section {
        padding: 60px 0;
      }
      .hero {
        padding: 3rem 0;
      }
    }
  </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#mwNav" data-bs-offset="90" tabindex="0">

  <!-- Loading Screen -->
  <div class="loading-screen">
    <span class="loader"></span>
  </div>

  <!-- Navbar -->
  <nav id="mwNav" class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
        <img src="logo.png" width="100px">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navLinks" aria-controls="navLinks" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navLinks">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#concept">Concept</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#market">Market</a></li>
          <li class="nav-item"><a class="nav-link" href="#business">Business Model</a></li>
          <li class="nav-item"><a class="nav-link" href="#roadmap">Roadmap</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-accent rounded-pill" href="#contact">Get in Touch</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <header id="home" class="hero py-5 py-lg-6">
    <div class="particles-container" id="particles"></div>
    <div class="orb"></div>
    <div class="container py-5">
      <div class="row align-items-center g-4">
        <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
          <span class="hero-kicker mb-3"><i class="bi bi-lightning-charge-fill"></i> One hub for every student need</span>
          <h1 class="display-5 fw-bold mt-2">Empowering Nigeria's Students with <span class="text-warning">Learning</span>, <span class="text-warning">Community</span> & <span class="text-warning">Support</span></h1>
          <p class="lead max-w-2xl mt-3">Mindwave connects students to tutorials, resources, student loans, school updates, a marketplace, forums, and recognition designed mobile first for public schools across Nigeria.</p>
          <div class="hero-cta d-flex gap-2 flex-wrap mt-3">
            <a href="#features" class="btn btn-white rounded-pill"><i class="bi bi-grid"></i> Explore Features</a>
            <a href="#contact" class="btn btn-outline-white rounded-pill"><i class="bi bi-send"></i> Partner with Us</a>
          </div>
          <div class="d-flex align-items-center gap-3 mt-4 small text-white-50">
            <div class="d-flex align-items-center gap-2"><i class="bi bi-shield-check"></i> Secure & compliant</div>
            <div class="d-flex align-items-center gap-2"><i class="bi bi-phone"></i> Mobile first</div>
            <div class="d-flex align-items-center gap-2"><i class="bi bi-people"></i> Community‑driven</div>
          </div>
        </div>
        <div class="col-lg-5" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
          <div class="mw-card p-4 bg-white text-dark shadow-soft">
            <h5 class="fw-bold">At a Glance</h5>
            <div class="row g-3 mt-1">
              <div class="col-6">
                <div class="p-3 rounded-3 border h-100">
                  <div class="icon-pill accent mb-2"><i class="bi bi-play-btn"></i></div>
                  <div class="fw-bold">E‑Learning</div>
                  <div class="text-muted small">One‑time creator videos for deeper understanding.</div>
                </div>
              </div>
              <div class="col-6">
                <div class="p-3 rounded-3 border h-100">
                  <div class="icon-pill accent mb-2"><i class="bi bi-cash-coin"></i></div>
                  <div class="fw-bold">Student Loans</div>
                  <div class="text-muted small">Fees, rent & upkeep—on time.</div>
                </div>
              </div>
              <div class="col-6">
                <div class="p-3 rounded-3 border h-100">
                  <div class="icon-pill accent mb-2"><i class="bi bi-megaphone"></i></div>
                  <div class="fw-bold">School Gist</div>
                  <div class="text-muted small">Updates, news & stories.</div>
                </div>
              </div>
              <div class="col-6">
                <div class="p-3 rounded-3 border h-100">
                  <div class="icon-pill accent mb-2"><i class="bi bi-shop"></i></div>
                  <div class="fw-bold">Marketplace</div>
                  <div class="text-muted small">Past Q&As, notes & handouts.</div>
                </div>
              </div>
            </div>
            <div class="mt-3 small text-muted">Plus: project assistance, lecture notifications, resource library, forums, and recognition badges.</div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Concept / Problem -->
  <section id="concept">
    <div class="container">
      <div class="row align-items-start g-4">
        <div class="col-lg-6" data-aos="fade-right" data-aos-duration="800">
          <span class="section-kicker">Concept</span>
          <h2 class="section-title mt-2">A vibrant community to make public school easier and more enjoyable</h2>
          <p class="lead">Mindwave centralizes resources, people and tools students need to thrive learning content, finance options, materials, and a supportive community.</p>
          <div class="mw-card p-4">
            <h5 class="fw-bold">Problems We're Solving</h5>
            <ul class="mt-3 mb-0 list-unstyled d-grid gap-2">
              <li class="d-flex gap-3"><span class="icon-pill"><i class="bi bi-journals"></i></span><div><strong>Access to materials</strong><br><span class="text-muted">Complete notes, past Q&As, handouts & textbooks in one place.</span></div></li>
              <li class="d-flex gap-3"><span class="icon-pill"><i class="bi bi-wallet2"></i></span><div><strong>Financial barriers</strong><br><span class="text-muted">Timely fees, rent and upkeep support.</span></div></li>
              <li class="d-flex gap-3"><span class="icon-pill"><i class="bi bi-broadcast"></i></span><div><strong>Scattered updates</strong><br><span class="text-muted">Lecture notifications and school news.</span></div></li>
              <li class="d-flex gap-3"><span class="icon-pill"><i class="bi bi-diagram-3"></i></span><div><strong>Weak infrastructure</strong><br><span class="text-muted">Tools that complement public schools.</span></div></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
          <div class="mw-card p-4 h-100">
            <h5 class="fw-bold">Target Audience</h5>
            <p class="mb-0">Students in Nigerian public secondary schools and universities the ones who most need better access to learning, support and community.</p>
            <hr>
            <h5 class="fw-bold">Value in One Glance</h5>
            <div class="row g-3">
              <div class="col-6"><span class="badge-chip"><span class="dot dot-gold"></span> Learning</span></div>
              <div class="col-6"><span class="badge-chip"><span class="dot dot-silver"></span> Finance</span></div>
              <div class="col-6"><span class="badge-chip"><span class="dot dot-bronze"></span> Community</span></div>
              <div class="col-6"><span class="badge-chip"><span class="dot" style="background:var(--mw-accent)"></span> Opportunity</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features -->
  <section id="features" class="bg-white">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
        <span class="section-kicker">Key Features</span>
        <h2 class="section-title mt-2">Built for real student life</h2>
        <p class="max-w-2xl mx-auto">Everything you outlined polished into a cohesive, mobile first product surface that's easy to navigate and scale.</p>
      </div>

      <div class="row g-4">
        <!-- E‑Learning -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800">
          <div class="mw-card h-100 p-4">
            <div class="icon-pill accent mb-3"><i class="bi bi-mortarboard"></i></div>
            <h5 class="fw-bold">E‑Learning (Custom Tutorials)</h5>
            <p class="text-muted">Lecturers/students create focused one‑time videos for deeper understanding. Watch anywhere, anytime.</p>
            <ul class="text-muted small mb-0">
              <li>Creator earnings</li>
              <li>Mobile streaming</li>
              <li>Course mapping</li>
            </ul>
          </div>
        </div>
        <!-- Loans -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
          <div class="mw-card h-100 p-4">
            <div class="icon-pill accent mb-3"><i class="bi bi-cash-coin"></i></div>
            <h5 class="fw-bold">Student Loans</h5>
            <p class="text-muted">Timely fees, rent and upkeep delivered via partner institutions with clear terms and reminders.</p>
            <ul class="text-muted small mb-0">
              <li>Fee deadline coverage</li>
              <li>Housing & upkeep</li>
              <li>Smart repayment reminders</li>
            </ul>
          </div>
        </div>
        <!-- School Gist -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
          <div class="mw-card h-100 p-4">
            <div class="icon-pill accent mb-3"><i class="bi bi-megaphone"></i></div>
            <h5 class="fw-bold">School Gist</h5>
            <p class="text-muted">A social feed for updates, news, achievements and stories across campuses.</p>
            <ul class="text-muted small mb-0">
              <li>Like, comment, share</li>
              <li>Verified notices</li>
              <li>Campus filters</li>
            </ul>
          </div>
        </div>
        <!-- Marketplace -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
          <div class="mw-card h-100 p-4">
            <div class="icon-pill accent mb-3"><i class="bi bi-shop"></i></div>
            <h5 class="fw-bold">Marketplace</h5>
            <p class="text-muted">Buy/sell notes, past questions & answers; lecturers can sell handouts directly.</p>
            <ul class="text-muted small mb-0">
              <li>Escrow & commissions</li>
              <li>Ratings & reviews</li>
              <li>Digital & physical items</li>
            </ul>
          </div>
        </div>
        <!-- Project Assistance -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
          <div class="mw-card h-100 p-4">
            <div class="icon-pill accent mb-3"><i class="bi bi-compass"></i></div>
            <h5 class="fw-bold">Project Assistance</h5>
            <p class="text-muted">Blueprints tailored by topic, department & faculty structure, sources and guidance.</p>
            <ul class="text-muted small mb-0">
              <li>Templates and outlines</li>
              <li>Citation helpers</li>
              <li>Mentor matching</li>
            </ul>
          </div>
        </div>
        <!-- Lecture Notification -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
          <div class="mw-card h-100 p-4">
            <div class="icon-pill accent mb-3"><i class="bi bi-bell"></i></div>
            <h5 class="fw-bold">Lecture Notifications</h5>
            <p class="text-muted">Email/SMS reminders for classes and timetable changes.</p>
            <ul class="text-muted small mb-0">
              <li>Calendar sync</li>
              <li>Absence alerts</li>
              <li>Faculty broadcast</li>
            </ul>
          </div>
        </div>
        <!-- Resource Library -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="600">
          <div class="mw-card h-100 p-4">
            <div class="icon-pill accent mb-3"><i class="bi bi-archive"></i></div>
            <h5 class="fw-bold">Resource Library</h5>
            <p class="text-muted">Past papers, study guides and videos searchable and organized.</p>
            <ul class="text-muted small mb-0">
              <li>Department tagging</li>
              <li>Quality checks</li>
              <li>Download or stream</li>
            </ul>
          </div>
        </div>
        <!-- Discussion Forums -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="700">
          <div class="mw-card h-100 p-4">
            <div class="icon-pill accent mb-3"><i class="bi bi-chat-dots"></i></div>
            <h5 class="fw-bold">Discussion Forums</h5>
            <p class="text-muted">Course‑specific spaces for Q&A, study groups and exam prep.</p>
            <ul class="text-muted small mb-0">
              <li>Upvoted solutions</li>
              <li>Verified answers</li>
              <li>Group DMs</li>
            </ul>
          </div>
        </div>
        <!-- Recognition -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="800">
          <div class="mw-card h-100 p-4">
            <div class="icon-pill accent mb-3"><i class="bi bi-award"></i></div>
            <h5 class="fw-bold">Recognition & Badges</h5>
            <p class="text-muted">Celebrate intellectual, creative and social impact visible badges, challenges & leaderboards.</p>
            <div class="d-flex gap-2 flex-wrap mt-2">
              <span class="badge-chip"><span class="dot dot-gold"></span> Academic</span>
              <span class="badge-chip"><span class="dot dot-silver"></span> Creative</span>
              <span class="badge-chip"><span class="dot dot-bronze"></span> Community</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Market Research -->
  <section id="market">
    <div class="container">
      <div class="row g-4 align-items-stretch">
        <div class="col-lg-7" data-aos="fade-right" data-aos-duration="800">
          <span class="section-kicker">Market Research</span>
          <h2 class="section-title mt-2">Nigeria's growing EdTech opportunity</h2>
          <p class="mb-4">Nigeria has over <strong>27M public school students</strong>. With internet access expanding and digital literacy rising, Mindwave sits at the intersection of need and readiness.</p>
          <div class="mw-card p-4 h-100">
            <div class="row g-4">
              <div class="col-12 col-md-6">
                <div class="p-3 rounded-3 border h-100">
                  <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-globe"></i><strong>Global EdTech</strong></div>
                  <div class="text-muted small">$254.8B (2021) → $605.4B (2027)</div>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="p-3 rounded-3 border h-100">
                  <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-people"></i><strong>Nigeria Students</strong></div>
                  <div class="text-muted small">27M+ in public schools</div>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="p-3 rounded-3 border h-100">
                  <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-wifi"></i><strong>Internet</strong></div>
                  <div class="text-muted small">38% penetration (2024)</div>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="p-3 rounded-3 border h-100">
                  <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-graph-up"></i><strong>1% Capture</strong></div>
                  <div class="text-muted small">≈270,000 users in year 1–2</div>
                </div>
              </div>
            </div>
            <div class="small text-muted mt-3">*Estimates for planning; validate by phase with live data.</div>
          </div>
        </div>
        <div class="col-lg-5" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
          <div class="mw-card h-100 p-4 bg-primary-mw text-white">
            <h5 class="fw-bold">Why Now</h5>
            <ul class="mt-3 mb-0 list-unstyled d-grid gap-2">
              <li class="d-flex gap-3"><span class="icon-pill" style="background:rgba(255,255,255,.15); color:#fff"><i class="bi bi-smartwatch"></i></span>Mobile first habits</li>
              <li class="d-flex gap-3"><span class="icon-pill" style="background:rgba(255,255,255,.15); color:#fff"><i class="bi bi-broadcast"></i></span>Better connectivity</li>
              <li class="d-flex gap-3"><span class="icon-pill" style="background:rgba(255,255,255,.15); color:#fff"><i class="bi bi-bank"></i></span>Fintech rails mature</li>
              <li class="d-flex gap-3"><span class="icon-pill" style="background:rgba(255,255,255,.15); color:#fff"><i class="bi bi-emoji-smile"></i></span>Students seek community</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Business Model -->
  <section id="business" class="bg-white">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
        <span class="section-kicker">Business Model</span>
        <h2 class="section-title mt-2">Diversified, scalable revenue</h2>
        <p class="max-w-2xl mx-auto">Freemium at the core, with premium learning, marketplace commissions, facilitation fees and partnerships.</p>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-duration="800">
          <div class="mw-card p-4 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-gem me-2 text-accent"></i>Subscriptions</h6>
            <p class="text-muted small mb-0">Students (premium), tutors/lecturers listings.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
          <div class="mw-card p-4 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-bag-check me-2 text-accent"></i>Marketplace</h6>
            <p class="text-muted small mb-0">5–10% commissions on digital/physical sales.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
          <div class="mw-card p-4 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-bullseye me-2 text-accent"></i>Advertising</h6>
            <p class="text-muted small mb-0">Targeted placements for student‑relevant brands.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
          <div class="mw-card p-4 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-bank2 me-2 text-accent"></i>Loan Facilitation</h6>
            <p class="text-muted small mb-0">Fees via partner lenders; risk‑aware flow.</p>
          </div>
        </div>
      </div>

      <div class="row g-4 mt-1">
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
          <div class="mw-card p-4 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-bar-chart-line me-2 text-accent"></i>Data Services</h6>
            <p class="text-muted small mb-0">Privacy‑safe insights for publishers/institutions.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
          <div class="mw-card p-4 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-award me-2 text-accent"></i>Certifications</h6>
            <p class="text-muted small mb-0">Paid course tracks & verifiable certs.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="600">
          <div class="mw-card p-4 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-hand-thumbs-up me-2 text-accent"></i>Partnerships</h6>
            <p class="text-muted small mb-0">Scholarships, sponsorships & placements.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="700">
          <div class="mw-card p-4 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-person-workspace me-2 text-accent"></i>Courses</h6>
            <p class="text-muted small mb-0">Industry‑recognized sessions & bootcamps.</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Roadmap -->
  <section id="roadmap" class="bg-white">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
        <span class="section-kicker">Roadmap</span>
        <h2 class="section-title mt-2">From MVP to nationwide rollout</h2>
        <p class="max-w-2xl mx-auto">A pragmatic sequence to validate value, then scale responsibly with partners.</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-8 mx-auto">
          <div class="roadmap d-grid gap-4">
            <div class="road-step" data-aos="fade-right" data-aos-duration="800">
              <div class="tick"><i class="bi bi-1-circle text-accent"></i></div>
              <div class="mw-card p-4">
                <h6 class="fw-bold mb-1">Phase 1 – MVP (0–3 months)</h6>
                <div class="text-muted small">Core features: E‑Learning (upload & stream), Marketplace (digital), Forums, Basic School Gist.</div>
              </div>
            </div>
            <div class="road-step" data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">
              <div class="tick"><i class="bi bi-2-circle text-accent"></i></div>
              <div class="mw-card p-4">
                <h6 class="fw-bold mb-1">Phase 2 – Engagement (3–6 months)</h6>
                <div class="text-muted small">Badges, leaderboards, project assistance, lecture notifications.</div>
              </div>
            </div>
            <div class="road-step" data-aos="fade-right" data-aos-duration="800" data-aos-delay="200">
              <div class="tick"><i class="bi bi-3-circle text-accent"></i></div>
              <div class="mw-card p-4">
                <h6 class="fw-bold mb-1">Phase 3 – Finance (6–9 months)</h6>
                <div class="text-muted small">Student loan partnerships, KYC, disbursement & repayment flows.</div>
              </div>
            </div>
            <div class="road-step" data-aos="fade-left" data-aos-duration="800" data-aos-delay="300">
              <div class="tick"><i class="bi bi-4-circle text-accent"></i></div>
              <div class="mw-card p-4">
                <h6 class="fw-bold mb-1">Phase 4 – Scale (9–18 months)</h6>
                <div class="text-muted small">Campus ambassadors, content library growth, institution integrations.</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Call to Action -->
  <section class="py-5" style="background:linear-gradient(135deg, var(--mw-primary), #2744aa)">
    <div class="container text-center text-white">
      <h3 class="fw-bold" data-aos="fade-up" data-aos-duration="800">Ready to power student success?</h3>
      <p class="mb-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">Let's collaborate on pilots, content partnerships and student finance.</p>
      <a href="#contact" class="btn btn-white rounded-pill" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200"><i class="bi bi-telephone"></i> Talk to the Team</a>
    </div>
  </section>

  <!-- Contact / Footer -->
  <section id="contact" class="bg-white">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-6" data-aos="fade-right" data-aos-duration="800">
          <h2 class="section-title">Contact & Partnerships</h2>
          <p class="text-muted">We welcome universities, public schools, creators and lenders to build with us.</p>
          
          <p class="text-muted">support@mindwaveconnect.com</p>
          <div class="mw-card p-4">
            <form class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" placeholder="Your full name" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="name@example.com" required>
              </div>
              <div class="col-12">
                <label class="form-label">How can we collaborate?</label>
                <select class="form-select" required>
                  <option selected disabled value="">Choose an option…</option>
                  <option>University / School Partnership</option>
                  <option>Content Creator</option>
                  <option>Loan / Fintech Partner</option>
                  <option>Student Ambassador</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Message</label>
                <textarea class="form-control" rows="4" placeholder="Share a few details…"></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn bg-accent text-white fw-bold">Send</button>
              </div>
              
            </form>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
          <div class="mw-card p-4 h-100">
            <h5 class="fw-bold">Quick Facts</h5>
            <ul class="list-unstyled mt-3 d-grid gap-2">
              <li class="d-flex gap-3"><span class="icon-pill"><i class="bi bi-geo-alt"></i></span><div><strong>HQ:</strong> Nigeria (remote‑friendly)</div></li>
              <li class="d-flex gap-3"><span class="icon-pill"><i class="bi bi-phone"></i></span><div><strong>Platform:</strong> Mobile first web & app</div></li>
              <li class="d-flex gap-3"><span class="icon-pill"><i class="bi bi-lock"></i></span><div><strong>Privacy:</strong> Student‑first data practices</div></li>
              <li class="d-flex gap-3"><span class="icon-pill"><i class="bi bi-flag"></i></span><div><strong>Mission:</strong> Make school life easier for everyone</div></li>
            </ul>
            <hr>
            <div>
              <h6 class="fw-bold">Follow</h6>
              <div class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-secondary" href="#"><i class="bi bi-twitter-x"></i></a>
                <a class="btn btn-sm btn-outline-secondary" href="#"><i class="bi bi-linkedin"></i></a>
                <a class="btn btn-sm btn-outline-secondary" href="#"><i class="bi bi-instagram"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <div class="small">© <span id="year"></span> Mindwave. All rights reserved.</div>
      <div class="small">Built with <span class="text-accent">❤</span> for students in Nigeria.</div>
    </div>
  </footer>

  <!-- Back to top -->
  <a href="#home" class="position-fixed bottom-0 end-0 m-3 btn btn-light rounded-circle shadow" aria-label="Back to top" id="backToTop"><i class="bi bi-arrow-up"></i></a>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Initialize AOS animation library
    AOS.init({
      duration: 800,
      once: true,
      offset: 100
    });

    // Update year
    document.getElementById('year').textContent = new Date().getFullYear();

    // Activate ScrollSpy after content loads
    const dataSpyList = [].slice.call(document.querySelectorAll('[data-bs-spy="scroll"]'))
    dataSpyList.forEach(function (dataSpyEl) {
      bootstrap.ScrollSpy.getInstance(dataSpyEl) || new bootstrap.ScrollSpy(dataSpyEl)
    })

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Back to top button
    const backToTopButton = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 300) {
        backToTopButton.style.opacity = '1';
        backToTopButton.style.visibility = 'visible';
      } else {
        backToTopButton.style.opacity = '0';
        backToTopButton.style.visibility = 'hidden';
      }
    });

    // Create particles for hero section
    function createParticles() {
      const container = document.getElementById('particles');
      const particleCount = 30;
      
      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        
        // Random size, position, and animation delay
        const size = Math.random() * 10 + 2;
        const posX = Math.random() * 100;
        const posY = Math.random() * 100;
        const delay = Math.random() * 15;
        const duration = Math.random() * 10 + 15;
        
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        particle.style.left = `${posX}%`;
        particle.style.top = `${posY}%`;
        particle.style.animationDelay = `${delay}s`;
        particle.style.animationDuration = `${duration}s`;
        
        container.appendChild(particle);
      }
    }

    // Loading screen
    window.addEventListener('load', function() {
      const loadingScreen = document.querySelector('.loading-screen');
      setTimeout(() => {
        loadingScreen.style.opacity = '0';
        loadingScreen.style.visibility = 'hidden';
        createParticles(); // Create particles after page loads
      }, 1000);
    });

    // Form submission (demo)
    const contactForm = document.querySelector('form');
    if (contactForm) {
      contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Thank you for your interest! This is a demo form. In a real application, this would connect to a backend service.');
        contactForm.reset();
      });
    }
  </script>
</body>
</html>