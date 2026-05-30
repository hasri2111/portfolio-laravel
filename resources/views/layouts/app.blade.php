<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasriani — Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="noise"></div>
    <div class="cursor-glow" id="cursorGlow"></div>

    <nav class="navbar" id="navbar">
        <div class="nav-logo">HAS<span>.</span></div>
        <ul class="nav-links">
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#experience">Experience</a></li>
            <li><a href="#contact" class="nav-cta">Contact</a></li>
        </ul>
        <button class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <ul>
            <li><a href="#about" onclick="closeMobile()">About</a></li>
            <li><a href="#skills" onclick="closeMobile()">Skills</a></li>
            <li><a href="#projects" onclick="closeMobile()">Projects</a></li>
            <li><a href="#experience" onclick="closeMobile()">Experience</a></li>
            <li><a href="#contact" onclick="closeMobile()">Contact</a></li>
        </ul>
    </div>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <p class="footer-logo">HAS<span>.</span></p>
            <p class="footer-text">Crafted with 💜 by Hasriani · {{ date('Y') }}</p>
        </div>
    </footer>

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>