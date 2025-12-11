# Recipe Recommender (PHP + JS)

Aplikasi rekomendasi resep berbasis bahan yang tersedia, dibangun dengan PHP native (dataset statis) dan JavaScript di frontend. Dirancang untuk dijalankan di `localhost`/XAMPP.

## Fitur
- Input daftar bahan (dipisah koma) dan filter diet (vegetarian/vegan/gluten-free/dairy-free).
- String matching sederhana: menghitung kecocokan bahan langsung dan opsi pencarian keyword di judul/deskripsi.
- Ranking resep berdasarkan skor kecocokan.
- UI modern, siap demo, data resep statis kaya kata.
- Quick add chips + preset pencarian agar interaksi terasa ramai dan cepat.
- Setiap hasil resep menampilkan gambar ilustrasi dari internet (Unsplash).
- Bar statistik total resep, vegetarian, vegan, gluten-free.

## Struktur
```
index.php          # halaman utama + dataset resep (PHP)
assets/styles.css  # gaya UI
assets/app.js      # logika pencarian & render
```

## Menjalankan di XAMPP
1) Pastikan repo berada di `C:\xampp\htdocs\Recipe-Recommender`.
2) Nyalakan Apache dari XAMPP.
3) Buka di browser: `http://localhost/Recipe-Recommender/`.

## Cara pakai
1) Isi bahan yang kamu punya, pisahkan dengan koma (mis. `ayam, kecap asin, bawang putih`).
2) Pilih filter diet jika perlu.
3) Klik **Cari Rekomendasi** (atau `Ctrl/Cmd + Enter`).
4) Lihat daftar resep terurut berdasarkan skor kecocokan.

## Catatan teknis
- Dataset resep disimpan sebagai array PHP dan dioper ke JS melalui `json_encode`.
- Skor = jumlah bahan yang cocok + (0.5 × keyword hit di judul/deskripsi jika opsi aktif).
- Hanya resep dengan skor > 0 yang ditampilkan.
- Logika dapat diganti nanti dengan algoritme lain tanpa mengubah UI.

