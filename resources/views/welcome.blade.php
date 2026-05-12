<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Aryunnisa Aulia Putri</title>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Playfair+Display:wght@900&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ================= TEMA COKELAT ABU (GREIGE) ================= */
        :root {
            --bg-muda: #E6E2DD;
            --bg-gelap: #D4CDC6;
            --teks-utama: #403B37;
            --aksen: #8C827A;
            --garis: #59524C;
        }

        body {
            background-color: var(--bg-muda);
            font-family: 'Poppins', sans-serif;
            color: var(--teks-utama);
            overflow-x: hidden;
        }

        /* ================= STYLING NAVBAR BRUTALISM ================= */
        .custom-navbar {
            background-color: var(--bg-muda);
            border-bottom: 2px solid var(--garis);
            padding: 15px 0;
            font-family: 'Bebas Neue', sans-serif;
            letter-spacing: 1px;
            font-size: 1.3rem;
            z-index: 1000; /* Biar selalu di paling depan/atas */
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            color: var(--teks-utama) !important;
            font-size: 1.8rem;
            letter-spacing: 0;
        }

        .nav-link {
            color: var(--teks-utama) !important;
            margin: 0 15px;
            transition: all 0.3s;
        }

        .nav-link:hover {
            color: var(--aksen) !important;
            transform: translateY(-2px);
        }

        /* Tombol Brutalism dengan efek bayangan solid */
        .btn-brutal {
            background-color: transparent;
            border: 2px solid var(--garis);
            color: var(--teks-utama);
            border-radius: 50px;
            padding: 5px 25px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 3px 3px 0px var(--garis); /* Bayangan kaku ala brutalism */
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-brutal:hover {
            background-color: var(--teks-utama);
            color: var(--bg-muda);
            box-shadow: 0px 0px 0px var(--garis); /* Bayangan hilang pas di-klik/hover */
            transform: translate(3px, 3px); /* Tombol seakan tertekan */
        }

        /* ================= STYLING HERO SECTION ================= */
        .hero-section {
            background: linear-gradient(180deg, var(--bg-muda) 0%, var(--bg-gelap) 100%);
            position: relative;
            padding-top: 2rem;
            padding-bottom: 12rem;
            min-height: 100vh;
        }

        .hero-meta-text {
            font-size: 0.9rem;
            letter-spacing: 1px;
            font-weight: 500;
        }

        .hero-welcome-marquee {
            width: 100%;
            overflow: hidden;
            white-space: nowrap;
            margin-top: -1.5rem;
            margin-bottom: 3rem;
            color: var(--teks-utama);
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 1.1rem;
            padding: 5px 0;
            border-top: 1px solid var(--garis);
            border-bottom: 1px solid var(--garis);
        }

        .hero-welcome-content {
            display: inline-block;
            animation: scroll-left 15s linear infinite;
        }

        .heart-icon {
            color: #C9A7A1;
            margin: 0 10px;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: calc(10vw + 1rem);
            line-height: 1;
            margin: 3rem 0;
            color: var(--teks-utama);
        }

        .marquee-wrapper {
            width: 100%;
            overflow: hidden;
            background-color: var(--teks-utama);
            color: var(--bg-muda);
            padding: 12px 0;
            border-top: 2px solid var(--garis);
            border-bottom: 2px solid var(--garis);
            white-space: nowrap;
            position: relative;
            z-index: 20;
        }

        .marquee-content {
            display: inline-block;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            letter-spacing: 3px;
            animation: scroll-left 20s linear infinite;
        }

        @keyframes scroll-left {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .marquee-icon {
            color: var(--aksen);
            margin: 0 20px;
        }

        .sparkle-icon {
            color: var(--aksen);
        }

        .character-container {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50%;
            max-width: 300px;
            z-index: 10;
        }

        .character-static {
            width: 100%;
            height: 350px;
            /* Ini cara Laravel manggil gambar di folder public */
            background-image: url("{{ asset('assets/character/mecf.png') }}");
            background-size: contain;
            background-position: bottom center;
            background-repeat: no-repeat;
        }

        .blink-animation {
            width: 100%;
            height: 300px;
            background-image: url('https://via.placeholder.com/450x300/8C827A/E6E2DD?text=Mata+Buka');
            background-size: cover;
            background-position: bottom;
            background-repeat: no-repeat;
            animation: blink-eye 4s infinite;
        }

        @keyframes blink-eye {
            0%, 1.8%, 2.2%, 100% {
                background-image: url('https://via.placeholder.com/450x300/8C827A/E6E2DD?text=Mata+Buka');
            }
            2% {
                background-image: url('https://via.placeholder.com/450x300/8C827A/E6E2DD?text=Mata+Tutup');
            }
        }

        .hero-footer {
            position: absolute;
            bottom: 2rem;
            width: 100%;
            padding: 0 3rem;
        }

        /* ================= STYLING ABOUT ME SECTION ================= */
        .about-section {
            background-color: var(--bg-muda);
            padding: 5rem 0;
            border-top: 2px solid var(--garis);
        }

        .heading-bebas {
            font-family: 'Bebas Neue', sans-serif;
            color: var(--teks-utama);
            letter-spacing: 1px;
            font-size: 2.5rem;
        }

        .photo-blob {
            background-color: var(--aksen);
            border-radius: 40px 100px 40px 40px;
            padding: 20px;
            position: relative;
            overflow: hidden;
            border: 2px solid var(--garis);
            box-shadow: 4px 4px 0px var(--garis);
        }

        .photo-blob img {
            width: 100%;
            position: relative;
            z-index: 2;
        }

        .pill-interest {
            border: 1.5px solid var(--garis);
            border-radius: 50px;
            padding: 5px 15px;
            display: inline-block;
            margin: 5px 5px 5px 0;
            font-weight: 500;
            font-size: 0.9rem;
            color: var(--teks-utama);
            background-color: transparent;
            transition: all 0.3s;
        }

        .pill-interest:hover {
            background-color: var(--teks-utama);
            color: var(--bg-muda);
        }

        .about-hr {
            border-top: 2px solid var(--garis);
            opacity: 1;
        }
        /* ================= AKSEN WARNA LOGO FLUTTER ================= */
        .fa-flutter {
            transition: color 0.3s ease;
        }

        /* Kasih warna biru khas Flutter pas di-hover */
        .fa-flutter:hover {
            color: #40D0FD !important; /* Warna biru muda Flutter */
        }

        /* ================= STYLING PROJECTS SECTION ================= */
        .project-section {
            background-color: var(--bg-gelap);
            padding: 5rem 0;
            border-top: 2px solid var(--garis);
        }

        .project-card {
            background-color: var(--bg-muda);
            border: 2px solid var(--garis);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            box-shadow: 6px 6px 0px var(--garis);
        }

        .project-card:hover {
            transform: translate(-4px, -4px);
            box-shadow: 10px 10px 0px var(--garis);
        }

        .project-img {
            height: 200px;
            object-fit: cover;
            border-bottom: 2px solid var(--garis);
            background-color: var(--aksen);
        }

        .project-tag {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 50px;
            border: 1px solid var(--garis);
            background-color: #C9A7A1; /* Warna pink soft tadi */
            margin-bottom: 10px;
            display: inline-block;
        }

    </style>
</head>
<body>

    <section class="hero-section text-center">

<nav class="navbar navbar-expand-lg custom-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">ARYUNNISA.</a>

            <button class="navbar-toggler rounded-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border: 2px solid var(--garis);">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">ABOUT</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#projects">PROJECTS</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a href="#" class="btn-brutal">RESUME <span class="sparkle-icon" style="color: inherit;">✦</span></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

        <div class="container relative mt-5">
            <div class="hero-meta-text my-2 d-inline-block">
            </div>

            <h1 class="hero-title my-6">PORTFOLIO</h1>

            <div class="hero-welcome-marquee">
                <div class="hero-welcome-content">
                    Welcome to my Portfolio! <span class="heart-icon">💕</span>
                    Welcome to my Portfolio! <span class="heart-icon">💕</span>
                    Welcome to my Portfolio! <span class="heart-icon">💕</span>
                    Welcome to my Portfolio! <span class="heart-icon">💕</span>
                    Welcome to my Portfolio! <span class="heart-icon">💕</span>
                    Welcome to my Portfolio! <span class="heart-icon">💕</span>
                    Welcome to my Portfolio! <span class="heart-icon">💕</span>
                    Welcome to my Portfolio! <span class="heart-icon">💕</span>
                </div>
            </div>
        </div>

        <div class="character-container">
            <div class="character-static"></div>
        </div>

        <div class="hero-footer d-flex justify-content-between align-items-center d-none d-md-flex">
            <div class="hero-meta-text">aryuaulia@gmail.com</div>
            <div class="hero-meta-text px-4 py-1 border border-dark rounded-pill" style="border-color: var(--garis) !important;">WELCOME</div>
            <div class="hero-meta-text"><a href="https://github.com/aryunnisa" target="_blank" class="text-decoration-none text-dark">GitHub</a></div>
        </div>

    </section>

    <div class="marquee-wrapper">
        <div class="marquee-content">
            INFORMATICS STUDENT <span class="marquee-icon">✦</span>
            WEB DEVELOPER <span class="marquee-icon">✦</span>
            UI/UX ENTHUSIAST <span class="marquee-icon">✦</span>
            OPEN FOR OPPORTUNITIES <span class="marquee-icon">✦</span>

            INFORMATICS STUDENT <span class="marquee-icon">✦</span>
            WEB DEVELOPER <span class="marquee-icon">✦</span>
            UI/UX ENTHUSIAST <span class="marquee-icon">✦</span>
            OPEN FOR OPPORTUNITIES <span class="marquee-icon">✦</span>
        </div>
    </div>

    <section class="about-section" id="about">
        <div class="container">
            <div class="row">
                <div class="col-md-4 pe-md-5 mb-5 mb-md-0">

                    <div class="photo-blob mb-5">
                        <img src="{{ asset('assets/img/mecf.png') }}" alt="Flutter">                    </div>

                    <h2 class="heading-bebas mb-3">CONTACT <span class="sparkle-icon">✦</span></h2>
                    <ul class="list-unstyled mb-5 text-start">
                        <li class="mb-2"><i class="fa-solid fa-calendar me-2"></i> 01 - 01 - 2004</li>
                        <li class="mb-2"><i class="fa-solid fa-envelope me-2"></i> aryuaulia@gmail.com</li>
                        <li class="mb-2"><i class="fa-brands fa-github me-2"></i> github.com/aryunnisa</li>
                    </ul>

                    <h2 class="heading-bebas mb-3">TECHNICAL SKILLS <span class="sparkle-icon">✦</span></h2>
                    <div class="d-flex gap-3 mb-5 fs-1">
                        <i class="fa-brands fa-php" title="PHP"></i>
                        <i class="fa-solid fa-database" title="MySQL"></i>
                        <i class="fa-brands fa-bootstrap" title="Bootstrap"></i>
                        <i class="fa-brands fa-laravel" title="Laravel"></i>
                        <i class="fa-brands fa-flutter" title="Flutter"></i>
                    </div>

                    <h2 class="heading-bebas mb-3">INTERESTS <span class="sparkle-icon">✦</span></h2>
                    <div class="text-start">
                        <span class="pill-interest">Web Development</span>
                        <span class="pill-interest">Mobile Apps</span>
                        <span class="pill-interest">UI/UX Design</span>
                        <span class="pill-interest">Video Editing</span>
                    </div>

                </div>

                <div class="col-md-8 ps-md-4 text-start">

                    <h1 class="heading-bebas mb-3" style="font-size: 3.5rem;">ABOUT ME <span class="sparkle-icon">✦</span></h1>
                    <p class="lead mb-4" style="font-size: 1.1rem; line-height: 1.8;">
                        Halo! Aku mahasiswa Informatika yang fokus di Web & Mobile Development.
                        Aku antusias merancang website yang rapi menggunakan Laravel serta membangun
                        aplikasi mobile fungsional menggunakan Flutter. Aku percaya bahwa kombinasi antara
                        logika pemrograman yang kuat dan desain yang user-friendly adalah kunci aplikasi sukses.
                    </p>
                    <hr class="about-hr mb-5">

                    <h2 class="heading-bebas mb-4">EDUCATION <span class="sparkle-icon">✦</span></h2>
                    <div class="row mb-5">
                        <div class="col-sm-3 fw-bold mb-2">2023 - now</div>
                        <div class="col-sm-9">
                            <strong>S1 Informatika</strong><br>
                            Institut Teknologi Tangerang Selatan <br>
                            Tangsel, Indonesia
                        </div>
                    </div>

                    <h2 class="heading-bebas mb-4">EXPERIENCE & PROJECTS <span class="sparkle-icon">✦</span></h2>

                    <div class="row mb-4">
                        <div class="col-sm-3 fw-bold mb-2">April 2026</div>
                        <div class="col-sm-9">
                            <strong>Solo Project - Flutter Dhikr App</strong><br>
                            Membangun aplikasi mobile offline menggunakan Flutter untuk membantu pengguna mengelola catatan dhikr harian dengan antarmuka yang tenang dan bersih.
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-sm-3 fw-bold mb-2">Jan 2026</div>
                        <div class="col-sm-9">
                            <strong>Team Leader - Student Grade Management System</strong><br>
                            Memimpin Team 6 dalam merancang sistem manajemen nilai menggunakan konsep Object-Oriented Programming (OOP) yang diimplementasikan pada framework Flutter/Dart.
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-sm-3 fw-bold mb-2">Feb 2025</div>
                        <div class="col-sm-9">
                            <strong>Fullstack Developer - "my-blog"</strong><br>
                            Membangun sistem blog dinamis menggunakan PHP Native dan MySQL, mencakup fitur manajemen konten dan integrasi database.
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="project-section" id="projects">
        <div class="container">
            <h1 class="heading-bebas text-center mb-5" style="font-size: 4rem;">SELECTED PROJECTS <span class="sparkle-icon">✦</span></h1>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="project-card">
                        <div class="project-img d-flex align-items-center justify-content-center text-white">
                             <i class="fa-solid fa-code fa-3x"></i>
                        </div>
                        <div class="p-4">
                            <span class="project-tag">Web Development</span>
                            <h4 class="fw-bold">My-Blog System</h4>
                            <p class="text-muted small">CMS sederhana menggunakan PHP Native & MySQL untuk manajemen artikel.</p>
                            <a href="#" class="btn-brutal py-1 px-3" style="font-size: 0.8rem;">VIEW DETAILS</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="project-card">
                        <div class="project-img d-flex align-items-center justify-content-center text-white">
                             <i class="fa-solid fa-pen-nib fa-3x"></i>
                        </div>
                        <div class="p-4">
                            <span class="project-tag">UI/UX Design</span>
                            <h4 class="fw-bold">TaskFlow: LMS</h4>
                            <p class="text-muted small">Desain antarmuka aplikasi manajemen tugas akademik dengan tema minimalis.</p>
                            <a href="#" class="btn-brutal py-1 px-3" style="font-size: 0.8rem;">VIEW DETAILS</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="project-card">
                        <div class="project-img d-flex align-items-center justify-content-center text-white">
                             <i class="fa-solid fa-mobile-screen fa-3x"></i>
                        </div>
                        <div class="p-4">
                            <span class="project-tag">Mobile App</span>
                            <h4 class="fw-bold">Dhikr App</h4>
                            <p class="text-muted small">Aplikasi mobile buatan sendiri menggunakan Flutter untuk pencatatan dhikr harian.</p>
                            <a href="#" class="btn-brutal py-1 px-3" style="font-size: 0.8rem;">VIEW DETAILS</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
