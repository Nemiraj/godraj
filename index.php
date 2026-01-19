<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Godrej Parkshire Hoskote - Premium 2 & 3 BHK Apartments in East Bangalore.">
    <title>Godrej Parkshire | Hoskote, Bangalore | Official Pre-Launch</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Premium Real Estate Palette */
            --primary-dark: #0b1a30; /* Deep Royal Navy */
            --primary-gold: #c5a059; /* Muted Premium Gold */
            --primary-gold-hover: #b08d4b;
            --text-body: #5a5a5a;
            --text-heading: #1a1a1a;
            --bg-light: #f9f9f9;
            --nav-height: 85px;
        }

        body {
            font-family: 'Lato', sans-serif;
            color: var(--text-body);
            overflow-x: hidden;
            padding-bottom: 60px; /* Space for mobile sticky footer */
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: var(--text-heading);
        }

        /* --- GLOBAL UTILITIES --- */
        .text-gold { color: var(--primary-gold) !important; }
        .bg-gold { background-color: var(--primary-gold) !important; color: white; }
        
        .btn-gold {
            background-color: var(--primary-gold);
            color: #fff;
            border: 1px solid var(--primary-gold);
            text-transform: uppercase;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 12px 30px;
            border-radius: 0;
            transition: all 0.3s ease;
        }
        .btn-gold:hover {
            background-color: var(--primary-gold-hover);
            border-color: var(--primary-gold-hover);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.3);
        }

        .section-padding { padding: 80px 0; }
        
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-header h2 { 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            font-size: 2.2rem;
            margin-bottom: 15px;
        }
        .section-header .line {
            width: 80px;
            height: 3px;
            background: var(--primary-gold);
            margin: 0 auto;
        }

        /* --- NAVIGATION --- */
        .navbar {
            height: var(--nav-height);
            transition: all 0.4s ease;
            background: transparent;
            padding: 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .navbar.scrolled {
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border-bottom: none;
            height: 75px;
        }
        
        /* Logo Handling */
        .navbar-brand img { height: 45px; transition: 0.3s; }
        .logo-dark { display: none; } /* Default hidden */
        .navbar.scrolled .logo-white { display: none; }
        .navbar.scrolled .logo-dark { display: block; }

        /* Nav Links */
        .nav-link {
            color: #fff !important;
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin: 0 12px;
            position: relative;
            padding-bottom: 5px;
        }
        .navbar.scrolled .nav-link { color: var(--primary-dark) !important; }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-gold);
            transition: 0.3s;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }

        .btn-nav-enquire {
            background: var(--primary-gold);
            color: #fff !important;
            padding: 10px 25px;
            border-radius: 0;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
        }
        .btn-nav-enquire:hover { background: var(--primary-gold-hover); }

        /* Hamburger */
        .navbar-toggler { border: none; padding: 0; }
        .navbar-toggler:focus { box-shadow: none; }
        .fa-bars { font-size: 26px; color: #fff; }
        .navbar.scrolled .fa-bars { color: var(--primary-dark); }

        /* --- HERO SECTION --- */
        .hero-section {
            position: relative;
            /* Using a high-quality Unsplash architectural image */
            background: url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: var(--nav-height);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(11, 26, 48, 0.9) 0%, rgba(11, 26, 48, 0.7) 50%, rgba(11, 26, 48, 0.3) 100%);
            z-index: 1;
        }

        .hero-section .container { position: relative; z-index: 2; }

        .hero-points li {
            margin-bottom: 12px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
        }
        .hero-points li i { color: var(--primary-gold); margin-right: 10px; }

        .hero-badge {
            background: rgba(255,255,255,0.1);
            border: 1px solid var(--primary-gold);
            color: #fff;
            padding: 8px 16px;
            font-size: 0.85rem;
            letter-spacing: 1px;
            backdrop-filter: blur(5px);
        }

        /* Enquiry Form Card */
        .enquiry-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 4px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .enquiry-card h4 { color: var(--primary-dark); font-weight: 800; text-transform: uppercase; letter-spacing: 1px; font-size: 1.2rem; }
        .enquiry-card .form-control {
            background: #f4f4f4;
            border: 1px solid #e0e0e0;
            border-radius: 0;
            padding: 12px;
            font-size: 14px;
        }
        .enquiry-card .form-control:focus {
            background: #fff;
            border-color: var(--primary-gold);
            box-shadow: none;
        }
        .consent-text { color: #666; font-size: 0.75rem; margin-top: 10px; display: block; line-height: 1.4; }

        /* --- OVERVIEW --- */
        .overview-box {
            background: #fff;
            padding: 50px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            margin-top: -100px;
            position: relative;
            z-index: 10;
            border-bottom: 4px solid var(--primary-gold);
        }

        /* --- PRICING --- */
        .price-card {
            border: 1px solid #eee;
            padding: 40px 30px;
            transition: 0.4s;
            background: #fff;
            height: 100%;
            position: relative;
        }
        .price-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-gold);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .price-tag {
            font-size: 32px;
            color: var(--primary-dark);
            font-weight: 700;
            margin: 20px 0;
        }
        .price-tag span { font-size: 16px; color: #888; font-weight: 400; }
        .bestseller-badge {
            background: var(--primary-gold);
            color: #fff;
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            padding: 5px 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* --- AMENITIES --- */
        .amenity-item {
            padding: 25px;
            text-align: center;
            border: 1px solid #f0f0f0;
            background: #fff;
            transition: 0.3s;
            height: 100%;
        }
        .amenity-item:hover { border-color: var(--primary-gold); box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .amenity-icon { font-size: 35px; color: var(--primary-gold); margin-bottom: 15px; }

        /* --- FLOOR PLAN BLUR --- */
        .blur-overlay-container {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            border: 1px solid #ddd;
        }
        .blur-img { filter: blur(5px); transition: 0.4s ease; width: 100%; height: auto; }
        .blur-overlay-container:hover .blur-img { filter: blur(3px); transform: scale(1.03); }
        
        .blur-content {
            position: absolute;
            inset: 0;
            background: rgba(14, 29, 52, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        /* --- MOBILE DRAWER --- */
        .offcanvas { width: 280px !important; }
        .mobile-menu-link {
            display: block;
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            text-transform: uppercase;
            font-size: 14px;
        }
        .mobile-menu-link:hover, .mobile-menu-link.active { color: var(--primary-gold); background: #fafafa; }

        /* --- MOBILE STICKY FOOTER --- */
        .mobile-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #fff;
            display: flex;
            z-index: 1050;
            box-shadow: 0 -4px 15px rgba(0,0,0,0.1);
        }
        .mobile-footer a {
            flex: 1;
            text-align: center;
            padding: 15px;
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 13px;
        }
        .mf-brochure { background: #fff; color: var(--primary-dark); }
        .mf-call { background: var(--primary-dark); color: #fff; }
        
        @media (min-width: 992px) {
            .mobile-footer { display: none; }
            body { padding-bottom: 0; }
        }

        /* --- MODAL --- */
        .modal-content { border-radius: 0; border: none; }
        .modal-header { background: var(--primary-dark); color: #fff; border-radius: 0; padding: 20px; }
        .btn-close { filter: invert(1); opacity: 0.8; }
        .form-floating > .form-control:focus ~ label { color: var(--primary-gold); }
        .form-control:focus { border-color: var(--primary-gold); box-shadow: none; }

        /* --- GALLERY GRID --- */
        .gallery-img { width: 100%; height: 250px; object-fit: cover; transition: 0.3s; cursor: pointer; }
        .gallery-img:hover { opacity: 0.9; }
        .navbar-brand img {
    height: 45px;
    transition: opacity 0.3s ease, transform 0.3s ease;
}

/* Default: Transparent Navbar */
.logo-white {
    display: block;
}

.logo-dark {
    display: none;
}

/* On Scroll */
/* Navbar Base */
#mainNav {
  padding: 15px 0;
  transition: all 0.3s ease;
  background: transparent;
}

/* Logo */
.navbar-brand img {
  height: 45px;
  transition: opacity 0.3s ease;
}

.logo-dark {
  display: none;
}

/* Nav Links */
.navbar-nav .nav-link {
  color: #fff;
  font-weight: 500;
  padding: 8px 14px;
  transition: color 0.3s ease;
}

.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active {
  color: #d4af37;
}

/* Enquire Button */
.btn-nav-enquire {
  background: #d4af37;
  color: #000;
  font-weight: 600;
  padding: 8px 18px;
  border-radius: 0;
  border: none;
}

.btn-nav-enquire:hover {
  background: #c19b2c;
  color: #000;
}

/* Scrolled Navbar */
#mainNav.scrolled {
  background: #ffffff;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

#mainNav.scrolled .nav-link {
  color: #333;
}

#mainNav.scrolled .nav-link:hover,
#mainNav.scrolled .nav-link.active {
  color: #d4af37;
}

#mainNav.scrolled .logo-white {
  display: none;
}

#mainNav.scrolled .logo-dark {
  display: block;
}



    </style>
    <script>
  window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  });
</script>

</head>
<body data-bs-spy="scroll" data-bs-target="#desktop-nav" data-bs-offset="100">

    <!-- HEADER -->
    <nav class="navbar navbar-expand-lg fixed-top navbar-dark" id="mainNav">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="#home">
      <img src="asstets/colored-logo.png" alt="Godrej Logo White" class="logo-white">
      <img src="asstets/project_logo.png" alt="Godrej Logo Dark" class="logo-dark">
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Desktop Menu -->
    <div class="collapse navbar-collapse justify-content-end" id="desktop-nav">
      <ul class="navbar-nav align-items-center gap-lg-2">
        <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#overview">Overview</a></li>
        <li class="nav-item"><a class="nav-link" href="#pricing">Price</a></li>
        <li class="nav-item"><a class="nav-link" href="#amenities">Amenities</a></li>
        <li class="nav-item"><a class="nav-link" href="#floorplan">Plans</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#location">Location</a></li>

        <li class="nav-item ms-lg-3">
          <button class="btn btn-nav-enquire" data-bs-toggle="modal" data-bs-target="#enquireModal">
            <i class="fas fa-download me-2"></i> Brochure
          </button>
        </li>
      </ul>
    </div>

  </div>
</nav>

    <!-- MOBILE DRAWER MENU -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" style="color:var(--primary-dark)">MENU</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" style="filter:none"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column">
            <a href="#home" class="mobile-menu-link active" onclick="closeDrawer()">Home</a>
            <a href="#overview" class="mobile-menu-link" onclick="closeDrawer()">Overview</a>
            <a href="#pricing" class="mobile-menu-link" onclick="closeDrawer()">Price List</a>
            <a href="#amenities" class="mobile-menu-link" onclick="closeDrawer()">Amenities</a>
            <a href="#floorplan" class="mobile-menu-link" onclick="closeDrawer()">Floor Plans</a>
            <a href="#gallery" class="mobile-menu-link" onclick="closeDrawer()">Gallery</a>
            <a href="#location" class="mobile-menu-link" onclick="closeDrawer()">Location</a>
            
            <div class="p-4 mt-auto bg-light text-center border-top">
                <a href="tel:+919999999999" class="btn btn-dark w-100 rounded-0 mb-3"><i class="fas fa-phone me-2"></i> +91 99999 99999</a>
                <p class="small text-muted mb-0">RERA No: PRM/KA/RERA/1251/446/PR/123456</p>
            </div>
        </div>
    </div>

    <!-- HERO SECTION -->
    <section id="home" class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="row align-items-center justify-content-between">

                <!-- LEFT CONTENT -->
                <div class="col-lg-7 text-white mb-5 mb-lg-0">
                    <p class="text-uppercase fw-bold text-gold ls-2 mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i> Hoskote, East Bangalore
                    </p>
                    <h1 class="display-3 fw-bold mb-3 text-uppercase">Godrej Parkshire</h1>
                    <p class="lead mb-4">Discover a life of green luxury in the heart of the growth corridor.</p>

                    <ul class="list-unstyled hero-points mb-4">
                        <li><i class="fas fa-check-circle"></i> Pay 10% Now + No EMI till Possession*</li>
                        <li><i class="fas fa-check-circle"></i> 14 Acres | 80% Open Spaces</li>
                        <li><i class="fas fa-check-circle"></i> 2 & 3 BHK Premium Apartments</li>
                    </ul>

                    <div class="d-flex gap-3 flex-wrap mb-4">
                        <span class="hero-badge">Launch Offer</span>
                        <span class="hero-badge bg-gold border-0 text-dark fw-bold">Starting ₹ 64.99 Lakhs*</span>
                    </div>

                    <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#enquireModal">
                        Download Brochure <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>

                <!-- RIGHT FORM (High Conversion) -->
                <div class="col-lg-4">
                    <div class="enquiry-card">
                        <h4 class="text-center mb-4">Expression of Interest</h4>
                        <form onsubmit="event.preventDefault(); alert('Thank you! Details submitted.');">
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Name*" required>
                            </div>
                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">+91</span>
                                    <input type="tel" class="form-control border-start-0" placeholder="Mobile Number*" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Email Address">
                            </div>
                            <button type="submit" class="btn btn-dark w-100 rounded-0 py-2 text-uppercase fw-bold">
                                Get Instant Callback
                            </button>
                            <label class="consent-text text-center">
                                <input type="checkbox" checked required>
                                I authorize Godrej Properties to contact me via Call, SMS, Email or WhatsApp.
                            </label>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- OVERVIEW SECTION -->
    <section id="overview" class="section-padding bg-light pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="overview-box text-center">
                        <h2 class="mb-3">ELEVATE YOUR LIFESTYLE</h2>
                        <div class="line mx-auto mb-4"></div>
                        <p class="text-secondary lh-lg mb-5 lead fs-6">
                            Godrej Parkshire at Hoskote is a landmark residential project in East Bangalore offering a perfect blend of luxury and nature. 
                            Strategically located on Old Madras Road, it ensures seamless connectivity to Whitefield, CBD, and the International Airport. 
                            Experience world-class living with 50+ lifestyle amenities designed for all age groups.
                        </p>
                        
                        <div class="row g-4">
                            <div class="col-md-4 border-end">
                                <h3 class="fw-bold text-gold display-5">14</h3>
                                <p class="text-uppercase fw-bold text-muted small">Acres of Land</p>
                            </div>
                            <div class="col-md-4 border-end">
                                <h3 class="fw-bold text-gold display-5">80%</h3>
                                <p class="text-uppercase fw-bold text-muted small">Open Space</p>
                            </div>
                            <div class="col-md-4">
                                <h3 class="fw-bold text-gold display-5">1100+</h3>
                                <p class="text-uppercase fw-bold text-muted small">Happy Families</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING SECTION -->
    <section id="pricing" class="section-padding">
        <div class="container">
            <div class="section-header">
                <h2>Price List</h2>
                <div class="line"></div>
                <p class="text-muted">Pre-launch prices valid for first 50 bookings only</p>
            </div>
            
            <div class="row justify-content-center g-4">
                <!-- Pricing Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="price-card text-center">
                        <h4 class="mb-2">2 BHK Comfort</h4>
                        <p class="text-muted small border-bottom pb-3 mb-3">950 - 1050 Sq.ft</p>
                        <div class="price-tag">₹ 64.99 <span>Lakhs*</span></div>
                        <button class="btn btn-outline-dark w-100 rounded-0" data-bs-toggle="modal" data-bs-target="#enquireModal">
                            Request Cost Sheet
                        </button>
                    </div>
                </div>
                <!-- Pricing Card 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="price-card text-center" style="border-top: 4px solid var(--primary-gold);">
                        <div class="bestseller-badge">Trending</div>
                        <h4 class="mb-2">2.5 BHK Premium</h4>
                        <p class="text-muted small border-bottom pb-3 mb-3">1150 - 1250 Sq.ft</p>
                        <div class="price-tag">₹ 79.99 <span>Lakhs*</span></div>
                        <button class="btn btn-dark w-100 rounded-0" data-bs-toggle="modal" data-bs-target="#enquireModal">
                            Request Cost Sheet
                        </button>
                    </div>
                </div>
                <!-- Pricing Card 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="price-card text-center">
                        <h4 class="mb-2">3 BHK Luxury</h4>
                        <p class="text-muted small border-bottom pb-3 mb-3">1450 - 1600 Sq.ft</p>
                        <div class="price-tag">₹ 95.99 <span>Lakhs*</span></div>
                        <button class="btn btn-outline-dark w-100 rounded-0" data-bs-toggle="modal" data-bs-target="#enquireModal">
                            Request Cost Sheet
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AMENITIES SECTION -->
    <section id="amenities" class="section-padding bg-light">
        <div class="container">
            <div class="section-header">
                <h2>World Class Amenities</h2>
                <div class="line"></div>
                <p class="text-muted">Over 50+ Lifestyle Amenities</p>
            </div>
            
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="amenity-item">
                        <i class="fas fa-swimming-pool amenity-icon"></i>
                        <h6 class="text-uppercase fw-bold small">Swimming Pool</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="amenity-item">
                        <i class="fas fa-dumbbell amenity-icon"></i>
                        <h6 class="text-uppercase fw-bold small">Gymnasium</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="amenity-item">
                        <i class="fas fa-tree amenity-icon"></i>
                        <h6 class="text-uppercase fw-bold small">Pet Park</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="amenity-item">
                        <i class="fas fa-child amenity-icon"></i>
                        <h6 class="text-uppercase fw-bold small">Kids Play Area</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="amenity-item">
                        <i class="fas fa-running amenity-icon"></i>
                        <h6 class="text-uppercase fw-bold small">Jogging Track</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="amenity-item">
                        <i class="fas fa-spa amenity-icon"></i>
                        <h6 class="text-uppercase fw-bold small">Yoga Deck</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="amenity-item">
                        <i class="fas fa-table-tennis amenity-icon"></i>
                        <h6 class="text-uppercase fw-bold small">Indoor Games</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="amenity-item">
                        <i class="fas fa-car amenity-icon"></i>
                        <h6 class="text-uppercase fw-bold small">EV Charging</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FLOOR PLANS (BLURRED) -->
    <section id="floorplan" class="section-padding">
        <div class="container">
            <div class="section-header">
                <h2>Master & Floor Plans</h2>
                <div class="line"></div>
            </div>

            <div class="row g-4">
                <!-- Master Plan -->
                <div class="col-md-4">
                    <div class="blur-overlay-container shadow-sm" data-bs-toggle="modal" data-bs-target="#enquireModal">
                        <img src="https://godrejsbangalore.com/godrej-hoskote/img/floor-plans/floorplan-zoom-3.webp" alt="Master Plan" class="img-fluid blur-img">
                        <div class="blur-content">
                            <button class="btn btn-gold btn-sm rounded-pill px-4">
                                <i class="fas fa-lock me-2"></i> View Master Plan
                            </button>
                        </div>
                    </div>
                    <h5 class="text-center mt-3 fs-6 text-uppercase">Master Plan</h5>
                </div>

                <!-- 2 BHK Plan -->
                <div class="col-md-4">
                    <div class="blur-overlay-container shadow-sm" data-bs-toggle="modal" data-bs-target="#enquireModal">
                        <img src="https://godrejsbangalore.com/godrej-hoskote/img/floor-plans/floorplan-zoom-1.webp" alt="2 BHK Floor Plan" class="img-fluid blur-img">
                        <div class="blur-content">
                            <button class="btn btn-gold btn-sm rounded-pill px-4">
                                <i class="fas fa-lock me-2"></i> View 2 BHK Plan
                            </button>
                        </div>
                    </div>
                    <h5 class="text-center mt-3 fs-6 text-uppercase">2 BHK Unit</h5>
                </div>

                <!-- 3 BHK Plan -->
                <div class="col-md-4">
                    <div class="blur-overlay-container shadow-sm" data-bs-toggle="modal" data-bs-target="#enquireModal">
                        <img src="https://godrejsbangalore.com/godrej-hoskote/img/floor-plans/floorplan-zoom-1.webp" alt="3 BHK Floor Plan" class="img-fluid blur-img">
                        <div class="blur-content">
                            <button class="btn btn-gold btn-sm rounded-pill px-4">
                                <i class="fas fa-lock me-2"></i> View 3 BHK Plan
                            </button>
                        </div>
                    </div>
                    <h5 class="text-center mt-3 fs-6 text-uppercase">3 BHK Unit</h5>
                </div>
            </div>
        </div>
    </section>

    <!-- GALLERY -->
 <section id="gallery" class="section-padding bg-light">
  <div class="container">
    <div class="section-header">
      <h2>Project Gallery</h2>
      <div class="line"></div>
    </div>

    <div class="row g-3">
      <!-- Large Image -->
      <div class="col-md-8">
        <img
          src="asstets/banner.webp"
          alt="Project Exterior View"
          class="img-fluid w-100 rounded shadow-sm gallery-img"
          style="height: 515px; object-fit: cover;"
        >
      </div>

      <!-- Side Images -->
      <div class="col-md-4">
        <div class="d-flex flex-column gap-3 h-100">
          <img
            src="asstets/gallery-3.webp"
            alt="Project Interior View"
            class="img-fluid rounded shadow-sm gallery-img flex-grow-1"
            style="object-fit: cover;"
          >
          <img
            src="asstets/gallery-min-1.webp"
            alt="Project Amenities"
            class="img-fluid rounded shadow-sm gallery-img flex-grow-1"
            style="object-fit: cover;"
          >
        </div>
      </div>
    </div>
  </div>
</section>


    <!-- LOCATION -->
    <section id="location" class="section-padding">
  <div class="container">
    <div class="section-header text-center">
      <h2>Strategic Location</h2>
      <div class="line"></div>
      <p class="text-muted">Located on Bangalore – Chennai Highway (OMR)</p>
    </div>

    <div class="row align-items-center">
      <!-- LEFT CONTENT -->
      <div class="col-lg-6 mb-4 mb-lg-0">
        <ul class="list-unstyled lh-lg fs-5">
          <li class="mb-3">
            <i class="fas fa-check-circle text-gold me-3"></i>
            <strong>05 Mins</strong> from Orion Uptown Mall
          </li>
          <li class="mb-3">
            <i class="fas fa-check-circle text-gold me-3"></i>
            <strong>15 Mins</strong> from Whitefield Metro Station
          </li>
          <li class="mb-3">
            <i class="fas fa-check-circle text-gold me-3"></i>
            <strong>20 Mins</strong> from ITPL & Tech Parks
          </li>
          <li class="mb-3">
            <i class="fas fa-check-circle text-gold me-3"></i>
            <strong>30 Mins</strong> from International Airport
          </li>
          <li class="mb-3">
            <i class="fas fa-check-circle text-gold me-3"></i>
            Top International Schools nearby
          </li>
        </ul>

        <!-- MAP BUTTON -->
        <a
          href="https://maps.app.goo.gl/7EZh2vqV9bRrecKT7"
          target="_blank"
          class="btn btn-dark rounded-0 mt-3 px-4 py-2"
        >
          <i class="fas fa-map-marked-alt me-2"></i>
          Get Detailed Directions
        </a>
      </div>

      <!-- RIGHT MAP -->
      <div class="col-lg-6">
        <div class="ratio ratio-16x9 border">
          <iframe
            src="https://www.google.com/maps?q=13.0916,77.7865&output=embed"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Godrej Hoskote Location Map"
          ></iframe>
        </div>
      </div>
    </div>
  </div>
</section>


    <!-- FOOTER -->
    <footer class="bg-dark text-white py-5" style="background-color: #111 !important;">
        <div class="container text-center">
            <img src="https://placehold.co/150x45/transparent/white?text=GODREJ+PROPERTIES" alt="Logo" class="mb-4 opacity-75">
            <div class="row justify-content-center">
                <div class="col-md-8">
                     <p class="small text-secondary mb-4" style="font-size: 0.75rem; line-height: 1.8;">
                        <strong>Disclaimer:</strong> This website is for information purposes only and is not the official website. 
                        The content does not constitute an offer to avail of any service. Prices mentioned are subject to change without notice 
                        and properties mentioned are subject to availability. Images for representation purposes only. 
                        RERA No: PRM/KA/RERA/1251/446/PR/123456.
                    </p>
                </div>
            </div>
           
            <div class="border-top border-secondary pt-4 mt-2">
                <p class="mb-0 small text-muted">&copy; 2024 Godrej Parkshire Hoskote. All Rights Reserved. | <a href="#" class="text-muted text-decoration-none">Privacy Policy</a></p>
            </div>
        </div>
    </footer>

    <!-- MOBILE STICKY FOOTER -->
    <div class="mobile-footer">
        <a href="#" class="mf-brochure border-end" data-bs-toggle="modal" data-bs-target="#enquireModal">
            <i class="fas fa-file-pdf me-2"></i> Brochure
        </a>
        <a href="tel:+919999999999" class="mf-call">
            <i class="fas fa-phone-volume me-2"></i> Call Now
        </a>
    </div>

    <!-- MODAL POPUP -->
    <div class="modal fade" id="enquireModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-6 text-uppercase ls-1">Enquire Now</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <img src="https://placehold.co/120x35/transparent/0b1a30?text=GODREJ+PARKSHIRE" class="mb-2">
                        <p class="small text-muted">Register to get Price Sheet & Floor Plans on WhatsApp</p>
                    </div>
                    <form onsubmit="event.preventDefault(); alert('Thank you! Details submitted.');">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="mName" placeholder="Name" required>
                            <label for="mName">Full Name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="tel" class="form-control" id="mPhone" placeholder="Phone" required>
                            <label for="mPhone">Mobile Number</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="mEmail" placeholder="Email">
                            <label for="mEmail">Email Address</label>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold">Check Availability</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // 1. Sticky Header Logic & Active State
        window.addEventListener('scroll', function() {
            var navbar = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // 2. Close Mobile Drawer on Link Click
        function closeDrawer() {
            var offcanvasElement = document.getElementById('mobileMenu');
            var offcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement);
            if (offcanvas) {
                offcanvas.hide();
            }
        }

        // 3. Auto Popup after 15 seconds (Less intrusive)
        setTimeout(function() {
            // Check if modal is already open
            var myModalEl = document.getElementById('enquireModal');
            if (!myModalEl.classList.contains('show')) {
                var myModal = new bootstrap.Modal(myModalEl);
                myModal.show();
            }
        }, 15000);

        // 4. Smooth Scroll Offset Fix for CSS Scroll Behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    const headerOffset = 80;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
    
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: "smooth"
                    });
                }
            });
        });
    </script>
</body>
</html>