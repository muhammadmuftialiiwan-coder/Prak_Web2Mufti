<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muhammad Mufti - Teknik Informatika</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #8b5cf6;
            --secondary: #ec4899;
            --dark: #0f172a;
            --darker: #020617;
            --light: #f8fafc;
            --gray: #94a3b8;
            --light-gray: #e2e8f0;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--darker) 0%, #4c1d95 100%);
            color: var(--light);
            line-height: 1.6;
            overflow-x: hidden;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* Navigation */
        nav {
            position: fixed;
            top: 0; width: 100%;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 1000;
        }
        .nav-container { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; }
        .logo {
            font-size: 1.5rem; font-weight: 700;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-links { display: flex; gap: 2rem; }
        .nav-links a { color: var(--light); text-decoration: none; font-weight: 500; transition: color 0.3s ease; }
        .nav-links a:hover { color: var(--primary); }
        .social-links { display: flex; gap: 1rem; }
        .social-links a { color: var(--light); font-size: 1.2rem; transition: color 0.3s ease; }
        .social-links a:hover { color: var(--primary); }

        /* Hero Section */
        .hero { min-height: 100vh; display: flex; align-items: center; padding-top: 80px; text-align: center; }
        .hero-content { max-width: 800px; margin: 0 auto; }
        .profile-img {
            width: 128px; height: 128px; border-radius: 50%;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 2rem;
            border: 3px solid rgba(255, 255, 255, 0.1);
        }
        .profile-img i { font-size: 3rem; color: white; }
        .hero h1 {
            font-size: 3.5rem; margin-bottom: 1rem;
            background: linear-gradient(90deg, white, #c7d2fe);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero p { font-size: 1.5rem; color: var(--gray); margin-bottom: 2rem; }
        .btn {
            display: inline-block; padding: 12px 32px; border-radius: 50px;
            text-decoration: none; font-weight: 600; transition: all 0.3s ease; cursor: pointer;
        }
        .btn-primary {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: white; margin-right: 1rem;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4); }
        .btn-outline { border: 2px solid var(--primary); color: var(--primary); background: transparent; }
        .btn-outline:hover { background: rgba(139, 92, 246, 0.1); transform: translateY(-2px); }
        .scroll-down { margin-top: 3rem; animation: bounce 2s infinite; cursor: pointer; }
        @keyframes bounce {
            0%,20%,50%,80%,100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        /* Section Styling */
        section { padding: 5rem 0; }
        .section-header { text-align: center; margin-bottom: 3rem; }
        .section-header h2 { font-size: 2.5rem; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; gap: 1rem; }
        .section-header h2 i { color: var(--primary); }
        .divider { width: 60px; height: 3px; background: linear-gradient(90deg, var(--primary), var(--secondary)); margin: 0 auto; }

        /* About Section */
        .about-content { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; }
        .about-text p { margin-bottom: 1.5rem; color: var(--gray); font-size: 1.1rem; }
        .skills { background: rgba(15, 23, 42, 0.5); padding: 2rem; border-radius: 15px; border: 1px solid rgba(255, 255, 255, 0.1); }
        .skills h3 { font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--primary); }
        .skill-tags { display: flex; flex-wrap: wrap; gap: 0.5rem; }
        .skill-tag {
            background: linear-gradient(90deg, rgba(139, 92, 246, 0.2), rgba(236, 72, 153, 0.2));
            padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem;
            border: 1px solid rgba(139, 92, 246, 0.3);
        }

        /* Timeline (Experience & Education) */
        .timeline { display: flex; flex-direction: column; gap: 2rem; }
        .timeline-item {
            background: rgba(15, 23, 42, 0.5); padding: 2rem;
            border-radius: 15px; border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.3s ease;
        }
        .timeline-item:hover { transform: translateY(-5px); border-color: rgba(139, 92, 246, 0.3); }
        .timeline-header { display: flex; justify-content: space-between; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem; }
        .timeline-title { font-size: 1.3rem; color: var(--primary); }
        .timeline-company { font-size: 1.2rem; font-weight: 600; }
        .timeline-date { color: var(--secondary); font-weight: 600; }
        .timeline-content { color: var(--gray); }

        /* Projects */
        .projects-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; }
        .project-card {
            background: rgba(15, 23, 42, 0.5); padding: 2rem; border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.3s ease;
        }
        .project-card:hover { transform: translateY(-5px); border-color: rgba(139, 92, 246, 0.3); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); }
        .project-title { font-size: 1.3rem; margin-bottom: 1rem; color: var(--primary); transition: color 0.3s ease; }
        .project-card:hover .project-title { color: white; }
        .project-desc { color: var(--gray); margin-bottom: 1.5rem; font-size: 0.95rem; }
        .project-tech { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.5rem; }
        .tech-tag { background: rgba(139, 92, 246, 0.2); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; color: var(--primary); }
        .project-link { color: var(--secondary); text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; }

        /* Contact */
        .contact-content { text-align: center; max-width: 600px; margin: 0 auto; }
        .contact-text { font-size: 1.2rem; color: var(--gray); margin-bottom: 2rem; }
        .contact-social { display: flex; justify-content: center; gap: 1.5rem; margin-top: 2rem; }
        .social-btn {
            width: 60px; height: 60px; border-radius: 50%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: white; text-decoration: none; transition: transform 0.3s ease;
        }
        .social-btn:hover { transform: translateY(-5px) scale(1.1); }

        /* Footer */
        footer { text-align: center; padding: 2rem 0; border-top: 1px solid rgba(255, 255, 255, 0.1); color: var(--gray); font-size: 0.9rem; }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hero h1 { font-size: 2.5rem; }
            .hero p { font-size: 1.2rem; }
            .about-content { grid-template-columns: 1fr; }
            .btn { display: block; margin: 0.5rem auto; width: 80%; }
            .btn-primary { margin-right: 0; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container nav-container">
            <div class="logo">Muhammad Mufti</div>
            <div class="nav-links">
                <a href="#about">Tentang</a>
                <a href="#experience">Pengalaman</a>
                <a href="#projects">Proyek</a>
                <a href="#education">Pendidikan</a>
                <a href="#contact">Kontak</a>
            </div>
            <div class="social-links">
                <a href="https://instagram.com/muh_muftii"><i class="fab fa-instagram"></i></a>
                <a href="https://linkedin.com/in/muhammad-mufti-ali-iwan"><i class="fab fa-linkedin-in"></i></a>
                <a href="mailto:muhammadmuftialiiwan@gmail.com"><i class="fas fa-envelope"></i></a>

            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="container hero-content">
            <div class="profile-img"><i class="fas fa-code"></i></div>
            <h1>Muhammad Mufti</h1>
            <p>Calon Full-Stack Developer yang bersemangat membangun aplikasi dan website scalable serta user-friendly</p>
            <div>
                <a href="#projects" class="btn btn-primary">Lihat Karya Saya</a>
                <a href="#contact" class="btn btn-outline">Hubungi Saya</a>
            </div>
            <div class="scroll-down" onclick="scrollToSection('about')">
                <i class="fas fa-chevron-down" style="font-size: 2rem; color: var(--primary);"></i>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-user-graduate"></i> Tentang Saya</h2>
                <div class="divider"></div>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <p>
                        Saya adalah alumni jurusan Multimedia yang saat ini sedang menempuh pendidikan di bidang Teknik Informatika. 
                        Latar belakang saya di dunia multimedia memberikan dasar yang kuat dalam kreativitas, estetika, 
                        serta keterampilan teknis seperti desain grafis, editing video, animasi, fotografi, dan produksi konten digital. 
                        Sementara itu, dengan mendalami Teknik Informatika, saya semakin memperluas kemampuan dalam memahami logika pemrograman, 
                        pengembangan perangkat lunak, sistem basis data, hingga pembuatan website yang fungsional dan responsif.
                    </p>
                    <p>
                        Kombinasi antara keahlian multimedia dan ilmu informatika ini membuat saya mampu menghadirkan karya digital yang tidak hanya 
                        menarik secara visual, tetapi juga kuat dari segi teknologi. Saya percaya bahwa perpaduan kreativitas dan pemahaman teknis 
                        dapat menjadi kekuatan utama dalam menghadapi tantangan era digital saat ini. Dengan pengalaman tersebut, saya siap 
                        berkontribusi dalam menciptakan solusi digital yang inovatif, komunikatif, serta bernilai bagi berbagai bidang industri.
                    </p>
                </div>
                <div class="skills">
                    <h3>Keterampilan</h3>
                    <div class="skill-tags">
                        <?php
                        $skills = ["PHP","JavaScript","React","Node.js","Python","Java","SQL","MongoDB","Git","Docker","AWS","REST APIs","GraphQL","HTML5","CSS3","Tailwind CSS"];
                        foreach($skills as $skill) { echo "<span class='skill-tag'>$skill</span>"; }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience -->
    <section id="experience" style="background: rgba(15,23,42,0.3);">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-briefcase"></i> Pengalaman Kerja</h2>
                <div class="divider"></div>
            </div>
            <div class="timeline">
                <?php
                $experience = [
                    ['position'=>'Freelance Web Developer','company'=>'Proyek Mandiri','period'=>'2022 - Sekarang','description'=>'Mengerjakan website portofolio, aplikasi sederhana, dan sistem informasi berbasis web untuk klien lokal.'],
                    ['position'=>'Magang Multimedia','company'=>'Kementrian Komunikasi dan Digital ( KOMDIGI )','period'=>'2021','description'=>'Membuat desain grafis, editing video, dan fotografi untuk kebutuhan berita dan kantor.']
                ];
                foreach($experience as $exp) {
                    echo "
                    <div class='timeline-item'>
                        <div class='timeline-header'>
                            <div>
                                <div class='timeline-title'>{$exp['position']}</div>
                                <div class='timeline-company'>{$exp['company']}</div>
                            </div>
                            <div class='timeline-date'>{$exp['period']}</div>
                        </div>
                        <div class='timeline-content'>{$exp['description']}</div>
                    </div>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Projects -->
    <section id="projects">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-code"></i> Proyek Unggulan</h2>
                <div class="divider"></div>
            </div>
            <div class="projects-grid">
                <?php
                $projects = [
                    ['title'=>'Website Portofolio','description'=>'Website portofolio responsif yang menampilkan karya dan keterampilan saya.','technologies'=>['PHP','HTML','CSS','JavaScript']],
                    ['title'=>'Aplikasi Manajemen Tugas','description'=>'Aplikasi web sederhana untuk mengatur tugas harian.','technologies'=>['PHP','MySQL','Bootstrap']],
                    ['title'=>'Dashboard Cuaca','description'=>'Dashboard interaktif yang menampilkan kondisi cuaca menggunakan API.','technologies'=>['JavaScript','OpenWeather API','CSS3']]
                ];
                foreach($projects as $project) {
                    $techTags = '';
                    foreach($project['technologies'] as $tech) { $techTags .= "<span class='tech-tag'>$tech</span>"; }
                    echo "
                    <div class='project-card'>
                        <h3 class='project-title'>{$project['title']}</h3>
                        <p class='project-desc'>{$project['description']}</p>
                        <div class='project-tech'>$techTags</div>
                        <a href='#' class='project-link'>Lihat Proyek <i class='fas fa-external-link-alt'></i></a>
                    </div>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Education -->
    <section id="education" style="background: rgba(15,23,42,0.3);">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-graduation-cap"></i> Pendidikan</h2>
                <div class="divider"></div>
            </div>
            <div class="timeline">
                <?php
                $education = [
                    ['degree'=>'S1 Teknik Informatika','school'=>'Universitas Alauddin Makassar','period'=>'2022 - Sekarang','description'=>'Sedang menempuh pendidikan di bidang Teknik Informatika dengan fokus pada pengembangan aplikasi dan sistem informasi.'],
                    ['degree'=>'SMK Multimedia','school'=>'SMK Negeri Pinrang','period'=>'2019 - 2022','description'=>'Mendalami multimedia meliputi desain grafis, editing video, fotografi, dan animasi.']
                ];
                foreach($education as $edu) {
                    echo "
                    <div class='timeline-item'>
                        <div class='timeline-header'>
                            <div>
                                <div class='timeline-title'>{$edu['degree']}</div>
                                <div class='timeline-company'>{$edu['school']}</div>
                            </div>
                            <div class='timeline-date'>{$edu['period']}</div>
                        </div>
                        <div class='timeline-content'>{$edu['description']}</div>
                    </div>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-envelope"></i> Hubungi Saya</h2>
                <div class="divider"></div>
            </div>
            <div class="contact-content">
                <p class="contact-text">
                    Tertarik bekerja sama atau ingin berdiskusi? Silakan hubungi saya melalui email atau media sosial berikut.
                </p>
                <div class="contact-social">
                    <a href="mailto:muhammadmuftialiiwan@gmail.com" class="social-btn"><i class="fas fa-envelope"></i></a>
                    <a href="https://instagram.com/muh_muftii" class="social-btn"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com/in/muhammad-mufti-ali-iwan" class="social-btn"><i class="fab fa-linkedin-in"></i></a>

                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            © <?php echo date("Y"); ?> Muhammad Mufti. Semua Hak Dilindungi.
        </div>
    </footer>

    <script>
        function scrollToSection(id) {
            document.getElementById(id).scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>
</html>
