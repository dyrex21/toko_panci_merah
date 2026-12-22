<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/koneksi.php';

if (!$conn) {
    die("Koneksi database gagal!");
}

$query = mysqli_query(
    $conn,
    "SELECT * FROM produk ORDER BY id ASC"
);

if (!$query) {
    die("Gagal mengambil data produk: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Toko Panci Merah</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="container topbar__inner">

            <span>Selamat Datang di Toko Panci Merah</span>

            <ul>
                <li><a href="#sale">Promo</a></li>
                <li><a href="#trending">Keranjang</a></li>
                <li><a href="#">Akun Saya</a></li>
                <li><a href="#">Bantuan</a></li>
            </ul>

        </div>
    </div>


    <!-- HEADER -->
    <header class="header" id="header">

        <div class="container header__inner">

            <a href="#" class="logo">TOKO PANCI MERAH</a>

            <button
                class="menu-toggle"
                id="menuToggle"
                aria-label="Menu">
                ☰
            </button>

            <!-- NAVIGASI -->
            <nav class="nav" id="nav">

                <a href="#" class="active">Beranda</a>
                <a href="#bestsellers">Produk Terlaris</a>
                <a href="#categories">Kategori</a>
                <a href="#sale">Promo</a>
                <a href="#trending">Produk</a>

            </nav>

            <!-- IKON HEADER -->
            <div class="header__icons">

                <button aria-label="Cari">🔍</button>

                <button aria-label="Keranjang" class="cart-btn">
                    🛒
                    <span class="cart-count" id="cartCount">0</span>
                </button>

            </div>

        </div>

    </header>


    <!-- HERO / BANNER UTAMA -->
    <section class="hero">

        <div class="container hero__inner">

            <div class="hero__text">

                <p class="hero__small">
                    LENGKAPI KEBUTUHAN DAPURMU
                </p>

                <h1>Peralatan Dapur Berkualitas</h1>

                <p>
                    Temukan berbagai pilihan panci, wajan dan
                    peralatan masak dengan harga terjangkau.
                </p>

                <a href="#trending" class="btn btn--dark">
                    Belanja Sekarang
                </a>

            </div>

            <div class="hero__img">

                <img src="gambar/panci.jpg" alt="Panci Merah">

            </div>

        </div>

    </section>


    <!-- PRODUK UNGGULAN DARI DATABASE -->
    <section class="section container" id="trending">

        <h2 class="section__title">PRODUK UNGGULAN</h2>

        <p class="section__sub">
            PILIHAN PERALATAN DAPUR TERBAIK
        </p>

        <div class="products" id="trendingList">

            <?php if (mysqli_num_rows($query) > 0) : ?>

                <?php while ($produk = mysqli_fetch_assoc($query)) : ?>

                    <div class="product-card">

                        <img
                            src="gambar/<?php echo htmlspecialchars($produk['gambar']); ?>"
                            alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                        >

                        <h3>
                            <?php echo htmlspecialchars($produk['nama_produk']); ?>
                        </h3>

                        <p class="price">
                            Rp<?php echo number_format(
                                $produk['harga'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </p>

                        <button
                            class="btn btn--dark"
                            onclick='tambahKeranjang(
                                <?php echo json_encode(
                                    $produk["nama_produk"],
                                    JSON_HEX_APOS |
                                    JSON_HEX_QUOT |
                                    JSON_HEX_TAG |
                                    JSON_HEX_AMP
                                ); ?>,
                                <?php echo (int) $produk["harga"]; ?>
                            )'>

                            Tambah ke Keranjang

                        </button>

                    </div>

                <?php endwhile; ?>

            <?php else : ?>

                <p>Belum ada produk tersedia.</p>

            <?php endif; ?>

        </div>

    </section>


    <!-- KATEGORI PRODUK -->
    <section class="section container" id="categories">

        <h2 class="section__title">KATEGORI PRODUK</h2>

        <div class="categories">

            <a href="#trending" class="category">

                <img src="gambar/panci.jpg" alt="Panci">

                <span>Panci</span>

            </a>

            <a href="#trending" class="category">

                <img src="gambar/WAJAN.jpg" alt="Wajan">

                <span>Wajan</span>

            </a>

            <a href="#trending" class="category">

                <img src="gambar/TEKO.jpg" alt="Teko">

                <span>Teko</span>

            </a>

        </div>

    </section>


    <!-- PROMO -->
    <section class="container" id="sale">

        <div class="sale">

            <div>

                <h3>PROMO TOKO PANCI MERAH</h3>

                <p>
                    Dapatkan peralatan dapur berkualitas
                    dengan harga spesial.
                </p>

            </div>

            <a href="#trending" class="btn btn--dark btn--small">
                Lihat Produk
            </a>

        </div>

    </section>


    <!-- PRODUK TERLARIS -->
    <section class="section container" id="bestsellers">

        <h2 class="section__title">PRODUK TERLARIS</h2>

        <p class="section__sub">
            PRODUK FAVORIT PILIHAN PELANGGAN
        </p>

        <div class="products">

            <!-- PRODUK 1 -->
            <div class="product-card">

                <img src="gambar/panci.jpg" alt="Set Panci">

                <h3>Set Panci</h3>

                <p class="price">Rp150.000</p>

                <button
                    class="btn btn--dark"
                    onclick="tambahKeranjang('Set Panci', 150000)">

                    Tambah ke Keranjang

                </button>

            </div>


            <!-- PRODUK 2 -->
            <div class="product-card">

                <img src="gambar/wajan.jpg" alt="Wajan Premium">

                <h3>Wajan Premium</h3>

                <p class="price">Rp95.000</p>

                <button
                    class="btn btn--dark"
                    onclick="tambahKeranjang('Wajan Premium', 95000)">

                    Tambah ke Keranjang

                </button>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="container">

            <h3>TOKO PANCI MERAH</h3>

            <p>
                Menyediakan panci, wajan, dan berbagai
                peralatan dapur untuk kebutuhan rumah tangga.
            </p>

            <p>
                &copy; 2026 Toko Panci Merah.
                Semua hak dilindungi.
            </p>

        </div>

    </footer>


    <!-- NOTIFIKASI -->
    <div class="toast" id="toast"></div>


    <!-- JAVASCRIPT -->
    <script src="script.js"></script>

</body>
</html>
