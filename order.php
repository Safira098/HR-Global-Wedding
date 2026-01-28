<?php include 'header.php'; ?>

<section class="section">
    <h2>Form Pemesanan Wedding</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = htmlspecialchars($_POST['nama']);
        $email = htmlspecialchars($_POST['email']);
        $tanggal = $_POST['tanggal'];
        $paket = $_POST['paket'];
        $catatan = htmlspecialchars($_POST['catatan']);

        $data = "
Nama: $nama
Email: $email
Tanggal Acara: $tanggal
Paket: $paket
Catatan: $catatan
----------------------------
";

        file_put_contents("pesan.txt", $data, FILE_APPEND);
        echo "<p class='success'>🎉 Pemesanan berhasil! Kami akan menghubungi Anda.</p>";
    }
    ?>

    <form method="POST" class="contact-form">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="date" name="tanggal" required>

        <select name="paket" required>
            <option value="">Pilih Paket</option>
            <option>Silver Wedding</option>
            <option>Gold Wedding</option>
            <option>Platinum Wedding</option>
        </select>

        <textarea name="catatan" placeholder="Catatan tambahan"></textarea>
        <button class="btn">Kirim Pemesanan</button>
    </form>
</section>

<?php include 'footer.php'; ?>
