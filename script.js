const loanForm = document.getElementById("loanForm");

if (loanForm) {
    loanForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const nama = document.getElementById("nama").value;
        const alat = document.getElementById("alat").value;
        const tanggal = document.getElementById("tanggal").value;
        const pesan = document.getElementById("pesan");

        if (nama && alat && tanggal) {
            pesan.className = "alert alert-success mt-3"; // Menggunakan class Bootstrap
            pesan.textContent = `Terima kasih ${nama}, permohonan peminjaman ${alat} pada ${tanggal} berhasil dikirim!`;
            this.reset();
        } else {
            pesan.className = "alert alert-danger mt-3";
            pesan.textContent = "Mohon lengkapi semua data!";
        }
    });
}

// LOGIN
function login() {
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    if (!email || !password) {
        alert("Email dan Password harus diisi!");
    } else {
        alert("Login berhasil! Selamat datang di TERRALEASE.");
        window.location.href = "home.php";
    }
}

// DATA ALAT
const DATA_ALAT = {
    traktor: {
        nama: "Traktor Modern",
        gambar: "https://pennyu.co.id/wp-content/uploads/2025/01/896.jpg",
        deskripsi: "Alat mekanis serbaguna yang digunakan untuk mengolah tanah secara efisien sebelum masa tanam.",
        stok: 3,
        harga: 500000
    },
    seeder: {
        nama: "Seeder (Mesin Tanam)",
        gambar: "https://pennyu.co.id/wp-content/uploads/2025/01/seeder.jpg",
        deskripsi: "Mesin presisi untuk menanam benih padi dengan jarak yang teratur dan kedalaman yang konsisten.",
        stok: 4,
        harga: 700000
    },
    combine: {
        nama: "Combine Harvester",
        gambar: "https://pennyu.co.id/wp-content/uploads/2025/01/Mesin-pertanian-modern.jpg",
        deskripsi: "Mesin pemanen multifungsi yang menggabungkan proses menuai, merontokkan, dan membersihkan biji-bijian.",
        stok: 5,
        harga: 700000
    },
    cultivator: {
        nama: "Cultivator",
        gambar: "https://pennyu.co.id/wp-content/uploads/2025/01/Cultivator.jpg",
        deskripsi: "Sangat efektif untuk mengolah lahan kering, menghancurkan gumpalan tanah, dan membasmi gulma.",
        stok: 5,
        harga: 300000
    },
    sensor: {
        nama: "Smart Sensor Tanah",
        gambar: "https://pennyu.co.id/wp-content/uploads/2025/01/6062.jpg",
        deskripsi: "Teknologi IoT untuk memantau kelembapan, suhu, dan kadar nutrisi tanah secara real-time.",
        stok: 6,
        harga: 800000
    },
    fertilizer: {
        nama: "Fertilizer Spreader",
        gambar: "https://pennyu.co.id/wp-content/uploads/2025/01/Fertilizer-Spreader.jpg",
        deskripsi: "Memastikan penyebaran pupuk kimia maupun organik dilakukan secara merata ke seluruh permukaan lahan.",
        stok: 5,
        harga: 600000
    }
};

// HALAMAN DETAIL
const urlParams = new URLSearchParams(window.location.search);
const idAlat = urlParams.get("alat");

if (idAlat && DATA_ALAT[idAlat]) {
    const item = DATA_ALAT[idAlat];

    // format Rupiah
    const formatRupiah = (angka) => {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0
        }).format(angka);
    };

    // Update Elemen DOM
    document.getElementById("namaAlat").innerText = item.nama;
    document.getElementById("gambarAlat").src = item.gambar;
    document.getElementById("deskripsi").innerText = item.deskripsi;
    document.getElementById("stok").innerText = `Tersedia: ${item.stok} Unit`;
    document.getElementById("harga").innerText = formatRupiah(item.harga);
}