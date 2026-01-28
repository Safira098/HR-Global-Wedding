<?php include 'header.php'; ?>

<section id="home" class="banner">
    <div class="banner-overlay"></div>

    <div class="banner-content">
        <h1>HR Global Wedding</h1>
        <p>Mewujudkan Pernikahan Impian dengan Sentuhan Elegan & Profesional</p>
        <a href="order.php" class="btn">Pesan Sekarang</a>
    </div>
</section>

<section id="about" class="section">
    <h2>Tentang Kami</h2>
    <p>
        HR Global Wedding kami adalah Wedding Organizer yang berkomitmen membantu mewujudkan pernikahan impian Anda. Dengan perencanaan yang matang dan tim yang profesional, kami siap mendampingi setiap proses, mulai dari persiapan hingga hari pelaksanaan.
Kami memahami bahwa setiap pernikahan memiliki cerita dan keunikan tersendiri. Oleh karena itu, kami selalu mengutamakan komunikasi yang baik, perhatian pada detail, serta pelayanan yang tulus agar acara pernikahan berjalan lancar, khidmat, dan berkesan.
Kepuasan dan kenyamanan klien menjadi prioritas utama kami dalam menciptakan momen bahagia yang tak terlupakan.
    </p>
</section>

<section class="services" id="services">
    <h2>Layanan Kami</h2>

    <div class="slider-wrapper">
        <button class="slide-btn left" onclick="slideLeft()">&#10094;</button>

        <div class="service-slider" id="serviceSlider">

            <a href="paket-dekorasi.php" class="service">
                <img src="images/dekorasi-outdoor.webp">
                <h3>Dekorasi</h3>
                <p>Dekorasi elegan & modern.</p>
            </a>

            <a href="paket-planning.php" class="service">
                <img src="images/service-planning.webp">
                <h3>Perencanaan</h3>
                <p>Konsep pernikahan sesuai impian.</p>
            </a>

            <a href="paket-foto.php" class="service">
                <img src="images/dokumentasi.jpeg">
                <h3>Foto & Video</h3>
                <p>Abadikan momen spesial.</p>
            </a>

            <a href="paket-katering.php" class="service">
                <img src="images/makeup1.jpg">
                <h3>Make-Up</h3>
                <p>Riasan profesional pengantin.</p>
            </a>

            <a href="paket-katering.php" class="service">
                <img src="images/busana.jpg">
                <h3>Busana</h3>
                <p>Gaun & busana eksklusif.</p>
            </a>

            <a href="paket-katering.php" class="service">
                <img src="images/sound.webp">
                <h3>Sound System</h3>
                <p>Tata suara profesional.</p>
            </a>

             <a href="paket-katering.php" class="service">
                <img src="images/lighting.jpg">
                <h3>Lighting</h3>
                <p>Pencahayaan wedding elegan.</p>
            </a>

            <a href="paket-katering.php" class="service">
                <img src="images/service-catering.jpg">
                <h3>Katering</h3>
                <p>Hidangan terbaik untuk tamu.</p>
            </a>

        </div>

        <button class="slide-btn right" onclick="slideRight()">&#10095;</button>
    </div>
</section>

<section id="portfolio" class="section">
    <h2>Galery</h2>
    <div class="gallery">
        <img src="images/wedding1.avif">
        <img src="images/wedding2.jpg">
        <img src="images/wedding3.jpg">
    </div>
</section>

<section class="testimonial-section">
    <h2 class="section-title">Apa Kata Klien Kami</h2>
    <p class="section-subtitle">
        Kepuasan klien adalah kebahagiaan terbesar bagi kami
    </p>

    <div class="testimonial-wrapper">

        <div class="testimonial-card">
            <div class="testimonial-content">
                “HR Global Wedding benar-benar luar biasa. Semua detail diperhatikan dengan sangat baik, hasilnya acara kami berjalan sempurna.”
            </div>
            <div class="testimonial-user">
                <img src="images/tst1.jpeg" alt="Client">
                <div>
                    <h4>Nadya & Huda</h4>
                    <span>Jakarta</span>
                </div>
            </div>
        </div>

        <div class="testimonial-card">
            <div class="testimonial-content">
                “Timnya profesional, ramah, dan sangat membantu. Kami merasa tenang karena semuanya di-handle dengan rapi.”
            </div>
            <div class="testimonial-user">
                <img src="images/tst4.jpeg" alt="Client">
                <div>
                    <h4>Siska & Ferdi</h4>
                    <span>Bandung</span>
                </div>
            </div>
        </div>

        <div class="testimonial-card">
            <div class="testimonial-content">
                “Dekorasi sangat elegan, makeup flawless, dan dokumentasi sangat memuaskan. Terima kasih HR Global Wedding!”
            </div>
            <div class="testimonial-user">
                <img src="images/test2.jpeg" alt="Client">
                <div>
                    <h4>Dita & Afif</h4>
                    <span>Yogyakarta</span>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>
