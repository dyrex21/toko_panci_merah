
const menuToggle = document.getElementById("menuToggle");
const nav = document.getElementById("nav");

if (menuToggle && nav) {
  menuToggle.addEventListener("click", function () {
    nav.classList.toggle("open");

    // Mengubah simbol menu
    if (nav.classList.contains("open")) {
      menuToggle.textContent = "✕";
    } else {
      menuToggle.textContent = "☰";
    }
  });

  // Menutup menu setelah salah satu link dipilih
  nav.querySelectorAll("a").forEach(function (link) {
    link.addEventListener("click", function () {
      nav.classList.remove("open");
      menuToggle.textContent = "☰";
    });
  });
}

const header = document.getElementById("header");

window.addEventListener("scroll", function () {
  if (header) {
    if (window.scrollY > 20) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  }
});


let jumlahKeranjang = 0;

const cartCount = document.getElementById("cartCount");

function tambahKeranjang(namaProduk, hargaProduk) {
  jumlahKeranjang++;

  // Memperbarui angka keranjang
  if (cartCount) {
    cartCount.textContent = jumlahKeranjang;
  }

  // Menampilkan notifikasi
  tampilkanNotifikasi(namaProduk + " berhasil ditambahkan ke keranjang!");

  console.log("Produk:", namaProduk);
  console.log("Harga:", hargaProduk);
  console.log("Jumlah barang:", jumlahKeranjang);
}
function tampilkanNotifikasi(pesan) {
  const toast = document.getElementById("toast");

  if (!toast) return;

  toast.textContent = pesan;
  toast.classList.add("show");

  // Mengganti notifikasi sebelumnya jika tombol ditekan lagi
  clearTimeout(window.timerNotifikasi);

  window.timerNotifikasi = setTimeout(function () {
    toast.classList.remove("show");
  }, 2500);
}


const tombolCari = document.querySelector(
  '.header__icons button[aria-label="Cari"]'
);

if (tombolCari) {
  tombolCari.addEventListener("click", function () {
    const kataKunci = prompt("Masukkan nama produk yang dicari:");

    if (kataKunci === null || kataKunci.trim() === "") {
      return;
    }

    const produk = document.querySelectorAll(".product");
    let ditemukan = false;

    produk.forEach(function (item) {
      const nama = item.querySelector(".product__name");

      if (nama && nama.textContent.toLowerCase().includes(
        kataKunci.trim().toLowerCase()
      )) {
        item.style.display = "";
        ditemukan = true;
      } else {
        item.style.display = "none";
      }
    });

    if (ditemukan) {
      document.getElementById("trending")?.scrollIntoView({
        behavior: "smooth"
      });

      tampilkanNotifikasi("Produk yang cocok ditemukan.");
    } else {
      tampilkanNotifikasi("Produk tidak ditemukan.");
    }
  });
}
