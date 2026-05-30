@extends('layouts.app')

@section('content')

{{-- HERO --}}
<section class="hero" id="home">
    <div class="hero-bg-text">DEV</div>
    <div class="hero-content">
        <div class="hero-badge">
            <span class="badge-dot"></span>
            Available for opportunities
        </div>
        <h1 class="hero-name">Hasriani</h1>
        <div class="hero-roles">
            <span class="role-tag">Software Developer</span>
            <span class="role-sep">/</span>
            <span class="role-tag">Web Developer</span>
            <span class="role-sep">/</span>
            <span class="role-tag">UI/UX Designer</span>
        </div>
        <p class="hero-desc">
            Mahasiswa Teknik Informatika yang passionate dalam membangun
            solusi digital — dari desain UI yang estetis hingga implementasi algoritma yang kompleks.
        </p>
        <div class="hero-actions">
            <a href="#projects" class="btn-primary">Lihat Proyek</a>
            <a href="#contact" class="btn-ghost">Hubungi Saya</a>
        </div>
    </div>
    <div class="hero-visual">
        <div class="avatar-ring">
            <div class="avatar-inner">
                <img src="{{ asset('img/foto.jpeg') }}" 
                    alt="Hasriani" 
                    style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
            </div>
        </div>
        <div class="floating-card fc-1"><span class="fc-icon">⚡</span><span>Laravel</span></div>
        <div class="floating-card fc-2"><span class="fc-icon">🧠</span><span>CNN / ML</span></div>
        <div class="floating-card fc-3"><span class="fc-icon">🎨</span><span>Figma</span></div>
    </div>
</section>

{{-- ABOUT --}}
<section class="section about" id="about">
    <div class="container">
        <div class="section-label">01 — About Me</div>
        <div class="about-grid">
            <div class="about-text">
                <h2 class="section-title">Saya <span class="accent">Hasriani</span>,<br>Mahasiswi TI yang<br>suka <span class="accent">ngoding</span>.</h2>
                <p>Saat ini saya menempuh pendidikan S1 Teknik Informatika di Universitas Muhammadiyah Parepare. Saya memiliki ketertarikan luas mulai dari pengembangan web, desain antarmuka, hingga machine learning.</p>
                <p>Saya percaya bahwa teknologi yang baik adalah teknologi yang tidak hanya berfungsi, tetapi juga terasa menyenangkan digunakan.</p>
                <div class="about-stats">
                    <div class="stat"><span class="stat-num">6</span><span class="stat-label">Semester</span></div>
                    <div class="stat"><span class="stat-num">2+</span><span class="stat-label">Proyek</span></div>
                    <div class="stat"><span class="stat-num">10+</span><span class="stat-label">Skills</span></div>
                </div>
            </div>
            <div class="about-card">
                <div class="info-list">
                    <div class="info-item"><span class="info-icon">🎓</span><div><div class="info-label">Pendidikan</div><div class="info-val">Teknik Informatika, S1</div></div></div>
                    <div class="info-item"><span class="info-icon">🏛️</span><div><div class="info-label">Universitas</div><div class="info-val">Universitas Muhammadiyah Parepare</div></div></div>
                    <div class="info-item"><span class="info-icon">📍</span><div><div class="info-label">Lokasi</div><div class="info-val">Parepare, Sulawesi Selatan</div></div></div>
                    <div class="info-item"><span class="info-icon">💼</span><div><div class="info-label">Status</div><div class="info-val">Open to Opportunities</div></div></div>
                    <div class="info-item"><span class="info-icon">🌐</span><div><div class="info-label">Fokus</div><div class="info-val">Web Dev · UI/UX · ML</div></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SKILLS --}}
<section class="section skills" id="skills">
    <div class="container">
        <div class="section-label">02 — Skills & Technologies</div>
        <h2 class="section-title">Senjata <span class="accent">Andalan</span> Saya</h2>
        <div class="skills-grid">
            <div class="skill-category">
                <h3 class="cat-title"><span class="cat-icon">💻</span> Programming Languages</h3>
                <div class="skill-chips">
                    <div class="skill-chip"><span>🐍</span> Python</div>
                    <div class="skill-chip"><span>☕</span> Java</div>
                    <div class="skill-chip"><span>🌐</span> JavaScript</div>
                    <div class="skill-chip"><span>⚙️</span> C++</div>
                    <div class="skill-chip"><span>🐘</span> PHP</div>
                </div>
            </div>
            <div class="skill-category">
                <h3 class="cat-title"><span class="cat-icon">🎨</span> Frontend & Design</h3>
                <div class="skill-chips">
                    <div class="skill-chip"><span>🧱</span> HTML</div>
                    <div class="skill-chip"><span>🎨</span> CSS</div>
                    <div class="skill-chip"><span>🖼️</span> Figma</div>
                </div>
            </div>
            <div class="skill-category">
                <h3 class="cat-title"><span class="cat-icon">🔧</span> Tools & Networking</h3>
                <div class="skill-chips">
                    <div class="skill-chip"><span>🌐</span> MikroTik</div>
                    <div class="skill-chip"><span>🔗</span> Basic Computer Networking</div>
                    <div class="skill-chip"><span>📊</span> Microsoft Office</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PROJECTS --}}
<section class="section projects" id="projects">
    <div class="container">
        <div class="section-label">03 — Projects</div>
        <h2 class="section-title">Karya yang <span class="accent">Pernah Kubuat</span></h2>
        <div class="projects-grid">
            <div class="project-card">
                <div class="project-num">01</div>
                <div class="project-header">
                    <div class="project-icon">🗺️</div>
                    <div class="project-badges"><span class="badge">Web App</span><span class="badge">CRUD</span></div>
                </div>
                <h3 class="project-title">Travel Wishlist 8bit</h3>
                <p class="project-desc">Website CRUD sebagai proyek akhir mata kuliah Pemrograman Web. Platform untuk menyimpan dan mengelola daftar destinasi wisata impian dengan tampilan bernuansa 8-bit yang unik dan nostalgik.</p>
                <div class="project-stack"><span>PHP</span><span>HTML</span><span>CSS</span><span>JavaScript</span><span>MySQL</span></div>
                <div class="project-links"><a href="https://github.com/hasri2111" target="_blank" class="proj-link">GitHub →</a></div>
            </div>
            <div class="project-card project-card--featured">
                <div class="project-num">02</div>
                <div class="project-header">
                    <div class="project-icon">🧅</div>
                    <div class="project-badges"><span class="badge badge--accent">Machine Learning</span><span class="badge">CNN</span></div>
                </div>
                <h3 class="project-title">Prediksi Penjualan Daun Bawang Menggunakan CNN</h3>
                <p class="project-desc">Proyek akhir mata kuliah Jaringan Syaraf Tiruan (JST). Implementasi algoritma Convolutional Neural Network menggunakan Python untuk memprediksi penjualan daun bawang berdasarkan data historis.</p>
                <div class="project-stack"><span>Python</span><span>CNN</span><span>TensorFlow</span><span>Data Analysis</span></div>
                <div class="project-links"><a href="https://github.com/hasri2111" target="_blank" class="proj-link">GitHub →</a></div>
            </div>
        </div>
    </div>
</section>

{{-- EXPERIENCE --}}
<section class="section experience" id="experience">
    <div class="container">
        <div class="section-label">04 — Experience & Education</div>
        <h2 class="section-title">Perjalanan <span class="accent">Saya</span></h2>
        <div class="timeline">

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2023 — Sekarang</span>
                    <h3>Universitas Muhammadiyah Parepare</h3>
                    <p>Program Studi Teknik Informatika — fokus pada pengembangan web, UI/UX, dan machine learning.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2022</span>
                    <h3>PKL — PT. Telkom Akses Parepare</h3>
                    <p>Praktik Kerja Lapangan sebagai HD SDMS di PT. Telkom Akses Parepare, Sulawesi Selatan.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2020 — 2023</span>
                    <h3>SMKN 3 Parepare</h3>
                    <p>Pendidikan menengah kejuruan di Parepare, Sulawesi Selatan.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2017 — 2020</span>
                    <h3>SMPN 9 Parepare</h3>
                    <p>Pendidikan menengah pertama di Parepare, Sulawesi Selatan.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2011 — 2017</span>
                    <h3>SDN 45 Parepare</h3>
                    <p>Pendidikan dasar di Parepare, Sulawesi Selatan.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2010 — 2011</span>
                    <h3>TK Yasril Ananta Baharuddin</h3>
                    <p>Pendidikan anak usia dini.</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- CONTACT --}}
<section class="section contact" id="contact">
    <div class="container">
        <div class="section-label">05 — Get In Touch</div>
        <h2 class="section-title">Mari <span class="accent">Terhubung</span>!</h2>
        <p class="contact-sub">Punya ide project atau sekadar mau ngobrol? Jangan ragu hubungi saya!</p>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="contact-grid">
            <div class="contact-links">
                <a href="mailto:hasriani20004@gmail.com" class="contact-card">
                    <span class="contact-icon">📧</span>
                    <div><div class="contact-type">Email</div><div class="contact-val">hasriani20004@gmail.com</div></div>
                    <span class="contact-arrow">→</span>
                </a>
                <a href="https://github.com/hasri2111" target="_blank" class="contact-card">
                    <span class="contact-icon">🐙</span>
                    <div><div class="contact-type">GitHub</div><div class="contact-val">github.com/hasri2111</div></div>
                    <span class="contact-arrow">→</span>
                </a>
            </div>
            <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
                @csrf
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" placeholder="Nama kamu" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="email@example.com" required>
                </div>
                <div class="form-group">
                    <label>Pesan</label>
                    <textarea name="message" rows="4" placeholder="Halo Hasriani..." required></textarea>
                </div>
                <button type="submit" class="btn-primary btn-full">Kirim Pesan ✉️</button>
            </form>
        </div>
    </div>
</section>

@endsection