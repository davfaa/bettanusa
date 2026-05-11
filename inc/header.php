<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Betta Nusantara - Premium Betta Fish Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/images/logo.png">
    <link rel="stylesheet" href="assets/images/logo.png">
    <style>
        body {
            background: linear-gradient(135deg, #a2d4f7 0%, #0e5ba7 100%) no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .navbar-aquatic {
            background: #fff !important;
            border-radius: 0 0 18px 18px;
            box-shadow: 0 2px 12px rgba(14,91,167,0.08);
            border: 1px solid #e0f7fa;
        }
        .navbar.sticky {
            position: sticky;
            top: 0;
            z-index: 1050;
            box-shadow: 0 4px 16px rgba(14,91,167,0.12);
            animation: stickyFadeIn 0.4s;
        }
        @keyframes stickyFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .navbar-brand { 
            font-weight: bold;
            letter-spacing: 2px;
            color: #0e5ba7;
            display: flex;
            align-items: center;    
        }
        .navbar-brand img {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            object-fit: contain;
            display: block;
        }
        .navbar-brand span, .navbar-tagline {
            color: #0e5ba7 !important;
            font-weight: 600;
            letter-spacing: 1.1px;
        }
        .navbar-tagline {
            color: #3ec6e0 !important;
            font-size: 0.98rem;
            font-weight: 500;
            margin-left: 0;
            letter-spacing: 0.2px;
            line-height: 1.2;
        }
        .nav-link {
            color: #0e5ba7 !important;
            font-weight: 500;
            border-radius: 16px;
            padding: 0.45rem 1.1rem;
            margin: 0 2px;
            transition: background 0.18s, color 0.18s;
        }
        .nav-link.active, .nav-link:hover, .nav-link:focus {
            color: #fff !important;
            background: #3ec6e0 !important;
            text-shadow: none;
        }
        .nav-link .badge {
            background: #e53935;
            font-size: 0.65em;
            margin-left: 4px;
        }
        .dropdown-menu {
            background: #fff;
            border-radius: 0.6rem;
            min-width: 150px;
            box-shadow: 0 2px 12px #e0f7fa;
            border: 1px solid #e0f7fa;
        }
        .dropdown-item:focus, .dropdown-item:hover {
            background: #3ec6e0;
            color: #fff;
        }
        .search-icon-btn {
            background: none;
            border: none;
            color: #0e5ba7;
            font-size: 1.2rem;
            margin-left: 8px;
            transition: color 0.18s;
        }
        .search-icon-btn:hover, .search-icon-btn:focus {
            color: #3ec6e0;
        }
        .btn-maroon {
            background: #0e5ba7 !important;
            color: #fff !important;
            border: none;
            font-weight: 600;
            letter-spacing: 0.02em;
            border-radius: 24px;
            box-shadow: 0 1px 4px #e0f7fa;
            transition: background 0.18s, box-shadow 0.18s;
            padding: 7px 22px;
            font-size: 1.01rem;
        }
        .btn-maroon:hover, .btn-maroon:focus {
            background: #3ec6e0 !important;
            color: #fff !important;
            box-shadow: 0 2px 8px #3ec6e0;
        }
        .aquatic-bubbles {
            position: relative;
            height: 100px;
            overflow: hidden;
            pointer-events: none;
        }
        .aquatic-bubbles span {
            position: absolute;
            bottom: 0;
            background: rgba(62,198,224,0.18);
            border-radius: 50%;
            animation: bubble 6s infinite;
        }
        @keyframes bubble {
            0% { transform: translateY(0) scale(1); opacity: 0.7; }
            70% { opacity: 1; }
            100% { transform: translateY(-100px) scale(0.7); opacity: 0; }
        }
        @media (max-width: 767px) {
            .navbar-brand img { width:32px; height:32px; }
            .navbar-tagline { font-size:0.92rem; }
            .navbar { font-size: 0.97rem; }
        }
    </style>
</head>
<body<?php if(basename($_SERVER['PHP_SELF'])=='about.php') echo ' class="about-page"'; ?>>
    <nav class="navbar navbar-expand-lg navbar-aquatic sticky" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php" style="font-size:1.25rem; font-weight:700; letter-spacing:1.2px; color:#0e5ba7;">
                <img src="assets/images/logo.png" alt="Betta Nusantara Logo" style="width:48px;height:48px;object-fit:contain;display:block;">
                <div class="d-flex flex-column align-items-start justify-content-center" style="line-height:1.1;">
                    <span style="color:#0e5ba7;font-weight:700;font-size:1.13rem;letter-spacing:1.2px;">Betta Nusantara</span>
                    <span class="navbar-tagline" style="color:#3ec6e0;font-size:0.98rem;font-weight:500;letter-spacing:0.2px;line-height:1.2;margin-left:0;">Premium Betta Fish Supplies</span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="moreDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">More</a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="moreDropdown">
                            <li><a class="dropdown-item" href="faq.php">FAQ <span class="badge">New</span></a></li>
                            <li><a class="dropdown-item" href="https://wa.me/6285129781951">Contact</a></li>
                        </ul>
                    </li>
                    <li class="nav-item d-none d-lg-block">
                        <form class="d-flex" action="products.php" method="get" role="search">
                            <button class="search-icon-btn" type="submit" aria-label="Cari produk">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.415l-3.85-3.85zm-5.242 1.106a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/>
                                </svg>
                            </button>
                        </form>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="admin/admin_login.php" class="btn btn-maroon d-flex align-items-center gap-2 shadow" style="border-radius:30px;font-weight:600;padding:7px 26px 7px 26px;letter-spacing:0.03em;font-size:1.08rem;box-shadow:0 2px 8px #3ec6e0;transition:background 0.18s,box-shadow 0.18s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M3 2a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3zm0-1h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2z"/><path d="M8 5a.5.5 0 0 1 .5.5v2.793l1.146 1.147a.5.5 0 0 1-.708.708l-1.5-1.5A.5.5 0 0 1 7.5 8V5.5A.5.5 0 0 1 8 5z"/></svg>
                            Admin Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="aquatic-bubbles">
        <span style="left:10%; animation-delay:0s; width:18px; height:18px;"></span>
        <span style="left:25%; animation-delay:2s; width:12px; height:12px;"></span>
        <span style="left:40%; animation-delay:4s; width:22px; height:22px;"></span>
        <span style="left:60%; animation-delay:1s; width:16px; height:16px;"></span>
        <span style="left:80%; animation-delay:3s; width:20px; height:20px;"></span>
    </div>
    <script>
    // Sticky navbar shadow on scroll
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.navbar');
        if(window.scrollY > 10) {
            nav.classList.add('sticky');
        } else {
            nav.classList.remove('sticky');
        }
    });
    </script>
    <style>
    /* Navbar & header aquatic theme */
    .navbar-aquatic {
        background: #fff !important;
        border-radius: 0 0 18px 18px;
        box-shadow: 0 2px 12px rgba(14,91,167,0.08);
        border: 1px solid #e0f7fa;
    }
    .navbar {
        font-family: 'Segoe UI', Arial, sans-serif;
        font-size: 1.04rem;
        padding-top: 0.4rem;
        padding-bottom: 0.4rem;
    }
    .navbar-brand img {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        object-fit: contain;
        display: block;
    }
    .navbar-brand span, .navbar-tagline {
        color: #0e5ba7 !important;
        font-weight: 600;
        letter-spacing: 1.1px;
    }
    .navbar-tagline {
        color: #3ec6e0 !important;
        font-size: 0.98rem;
        font-weight: 500;
        margin-left: 0;
        letter-spacing: 0.2px;
        line-height: 1.2;
    }
    .nav-link {
        color: #0e5ba7 !important;
        font-weight: 500;
        border-radius: 16px;
        padding: 0.45rem 1.1rem;
        margin: 0 2px;
        transition: background 0.18s, color 0.18s;
    }
    .nav-link.active, .nav-link:hover, .nav-link:focus {
        color: #fff !important;
        background: #3ec6e0 !important;
        text-shadow: none;
    }
    .dropdown-menu {
        background: #fff;
        border-radius: 0.6rem;
        min-width: 150px;
        box-shadow: 0 2px 12px #e0f7fa;
        border: 1px solid #e0f7fa;
    }
    .dropdown-item:focus, .dropdown-item:hover {
        background: #3ec6e0;
        color: #fff;
    }
    .search-icon-btn {
        background: none;
        border: none;
        color: #0e5ba7;
        font-size: 1.2rem;
        margin-left: 8px;
        transition: color 0.18s;
    }
    .search-icon-btn:hover, .search-icon-btn:focus {
        color: #3ec6e0;
    }
    .btn-maroon {
        background: #0e5ba7 !important;
        color: #fff !important;
        border: none;
        font-weight: 600;
        letter-spacing: 0.02em;
        border-radius: 24px;
        box-shadow: 0 1px 4px #e0f7fa;
        transition: background 0.18s, box-shadow 0.18s;
        padding: 7px 22px;
        font-size: 1.01rem;
    }
    .btn-maroon:hover, .btn-maroon:focus {
        background: #3ec6e0 !important;
        color: #fff !important;
        box-shadow: 0 2px 8px #3ec6e0;
    }
    .aquatic-bubbles {
        position: relative;
        height: 100px;
        overflow: hidden;
        pointer-events: none;
    }
    .aquatic-bubbles span {
        position: absolute;
        bottom: 0;
        background: rgba(62,198,224,0.18);
        border-radius: 50%;
        animation: bubble 6s infinite;
    }
    @keyframes bubble {
        0% { transform: translateY(0) scale(1); opacity: 0.7; }
        70% { opacity: 1; }
        100% { transform: translateY(-100px) scale(0.7); opacity: 0; }
    }
    @media (max-width: 767px) {
        .navbar-brand img { width:32px; height:32px; }
        .navbar-tagline { font-size:0.92rem; }
        .navbar { font-size: 0.97rem; }
    }
    </style>