<?php
$recipes = [
    [
        'id' => 1,
        'title' => 'Spaghetti Aglio e Olio',
        'description' => 'Spaghetti sederhana dengan bawang putih, minyak zaitun, dan cabai kering.',
        'ingredients' => ['spaghetti', 'bawang putih', 'minyak zaitun', 'cabai kering', 'peterseli', 'garam', 'merica'],
        'diet' => ['vegetarian'],
        'image' => 'https://fivi.gg/cdn/shop/articles/spaghetti_aglioeolio_1200x.jpg?v=1750163843',
    ],
    [
        'id' => 2,
        'title' => 'Chicken Teriyaki Bowl',
        'description' => 'Ayam teriyaki gurih dengan nasi, brokoli, dan wortel.',
        'ingredients' => ['ayam', 'kecap asin', 'madu', 'jahe', 'bawang putih', 'nasi', 'brokoli', 'wortel', 'minyak wijen'],
        'diet' => [],
        'image' => 'https://somebodyfeedseb.com/wp-content/uploads/2025/05/Square-2025.04.16-Teriyaki-chicken-poke-bowl-9514.jpg',
    ],
    [
        'id' => 3,
        'title' => 'Nasi Goreng Sayur',
        'description' => 'Nasi goreng cepat dengan telur, sayuran campur, dan kecap manis.',
        'ingredients' => ['nasi', 'telur', 'wortel', 'kacang polong', 'bawang putih', 'bawang merah', 'kecap manis', 'minyak'],
        'diet' => ['vegetarian'],
        'image' => 'https://asset.kompas.com/crops/xsXjR28DdZEPvt2elQ6YJVMuKNE=/33x5:994x646/1200x800/data/photo/2023/06/15/648a5d5824a66.jpeg',
    ],
    [
        'id' => 4,
        'title' => 'Salad Quinoa Mediterania',
        'description' => 'Quinoa dengan tomat ceri, timun, zaitun, feta, dan dressing lemon.',
        'ingredients' => ['quinoa', 'tomat ceri', 'timun', 'zaitun', 'keju feta', 'bawang merah', 'lemon', 'minyak zaitun'],
        'diet' => ['vegetarian', 'gluten-free'],
        'image' => 'https://www.healthygffamily.com/wp-content/uploads/2018/12/17759A54-2C2C-4B06-BBC1-417FC3DFB9E9.jpg',
    ],
    [
        'id' => 5,
        'title' => 'Sup Lentil Pedas',
        'description' => 'Sup lentil merah dengan tomat, wortel, dan jintan.',
        'ingredients' => ['lentil merah', 'tomat', 'wortel', 'seledri', 'bawang putih', 'bawang merah', 'kaldu sayur', 'jintan', 'cabai bubuk'],
        'diet' => ['vegan', 'gluten-free'],
        'image' => 'https://msmarket.coop/wp-content/uploads/saba-lentil-e1614119159723.jpg',
    ],
    [
        'id' => 6,
        'title' => 'Tumis Tahu Saus Tiram',
        'description' => 'Tahu goreng dengan saus tiram, paprika, dan bawang bombay.',
        'ingredients' => ['tahu', 'saus tiram', 'paprika', 'bawang bombay', 'bawang putih', 'kecap asin', 'gula', 'minyak'],
        'diet' => ['vegetarian'],
        'image' => 'https://asset.kompas.com/crops/Lks54nnDUbTNy4j6HzdQ5RdiwV8=/1x0:969x645/1200x800/data/photo/2023/03/23/641bb7b48acb2.jpg',
    ],
    [
        'id' => 7,
        'title' => 'Wrap Falafel Panggang',
        'description' => 'Falafel panggang dengan hummus, sayuran segar, dan tortilla gandum.',
        'ingredients' => ['kacang arab', 'bawang putih', 'peterseli', 'ketumbar', 'tortilla', 'hummus', 'tomat', 'selada', 'timun'],
        'diet' => ['vegan'],
        'image' => 'https://ordinaryvegan.net/wp-content/uploads/2019/09/Vegan-Baked-Falafel-resize-1536x1025.webp',
    ],
    [
        'id' => 8,
        'title' => 'Smoothie Bowl Berry Oat',
        'description' => 'Smoothie kental dengan oat, pisang, dan campuran berry.',
        'ingredients' => ['oat', 'pisang', 'stroberi', 'blueberry', 'yogurt', 'madu', 'chia seed'],
        'diet' => ['vegetarian'],
        'image' => 'https://nomoneynotime.com.au/uploads/recipes/shutterstock_556822708-1.jpg',
    ],
    [
        'id' => 9,
        'title' => 'Ikan Bakar Sambal Matah',
        'description' => 'Fillet ikan dibakar dengan sambal matah segar dan jeruk nipis.',
        'ingredients' => ['ikan', 'serai', 'daun jeruk', 'cabai rawit', 'bawang merah', 'bawang putih', 'jeruk nipis', 'minyak kelapa'],
        'diet' => ['gluten-free', 'dairy-free'],
        'image' => 'https://dcostseafood.id/wp-content/uploads/2021/12/Ikan-Gurami-Bakar-Sambal-Matah.jpg',
    ],
    [
        'id' => 10,
        'title' => 'Pancake Pisang Oat',
        'description' => 'Pancake lembut tanpa tepung terigu, memakai oat dan pisang.',
        'ingredients' => ['oat', 'pisang', 'telur', 'susu', 'baking powder', 'madu', 'vanila'],
        'diet' => ['vegetarian'],
        'image' => 'https://asset.kompas.com/crops/lOfmG9FDWjrwjmsdA0TR5D0_ne4=/0x20:1500x1020/1200x800/data/photo/2024/05/07/663a0f193fca1.jpg',
    ],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekomendasi Resep - Bahan Tersedia</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="page">
    <header class="hero">
        <div>
            <p class="eyebrow">one stop food recipe recommender</p>
            <h1>Rekomendasi Resep Berbasis Bahan</h1>
            <p class="subtitle">Masukkan bahan yang tersedia, pilih preferensi diet, lalu dapatkan resep dengan kecocokan bahan terbanyak.</p>
            <div class="badges">
            </div>
        </div>
        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=600&q=80" alt="Food" class="hero-img">
    </header>

    <main class="content">
        <section class="card input-card">
            <h2>Masukkan Bahan</h2>
            <label for="ingredients">Daftar bahan yang kamu punya (pisahkan dengan koma)</label>
            <textarea id="ingredients" rows="3" placeholder="Contoh: ayam, kecap asin, bawang putih, wortel"></textarea>

            <div class="quick-row">
                <div>
                    <p class="eyebrow" style="margin-bottom:6px;">Quick add bahan populer</p>
                    <div id="quickIngredients" class="chips"></div>
                </div>
                <div class="preset-col">
                    <p class="eyebrow" style="margin-bottom:6px;">Preset pencarian</p>
                    <div id="presetButtons" class="preset-row"></div>
                </div>
            </div>

            <div class="filters">
                <div>
                    <label for="diet">Filter diet (opsional)</label>
                    <select id="diet">
                        <option value="">Semua</option>
                        <option value="vegetarian">Vegetarian</option>
                        <option value="vegan">Vegan</option>
                        <option value="gluten-free">Gluten-free</option>
                        <option value="dairy-free">Dairy-free</option>
                    </select>
                </div>
                <div class="switcher">
                    <label for="keywordSearch">Cari juga di deskripsi</label>
                    <input type="checkbox" id="keywordSearch" checked>
                </div>
            </div>

            <div class="actions">
                <button id="btnRecommend">Cari Rekomendasi</button>
                <button id="btnReset" class="ghost">Reset</button>
            </div>
        </section>

        <section class="card results">
            <div class="results-head">
                <div>
                    <h2>Hasil Rekomendasi</h2>
                    <p id="resultSummary" class="summary">Belum ada pencarian.</p>
                </div>
                <div class="legend">
                    <span class="dot green"></span><span>kecocokan tinggi</span>
                    <span class="dot amber"></span><span>kecocokan sedang</span>
                    <span class="dot red"></span><span>kecocokan rendah</span>
                </div>
            </div>
            <div class="stats-bar">
                <div class="stat">
                    <div class="stat-label">Total resep</div>
                    <div id="statTotal" class="stat-value">-</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Vegetarian</div>
                    <div id="statVeg" class="stat-value">-</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Vegan</div>
                    <div id="statVegan" class="stat-value">-</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Gluten-free</div>
                    <div id="statGF" class="stat-value">-</div>
                </div>
            </div>
            <div id="resultsList" class="results-list"></div>
        </section>
    </main>
</div>

<script>
    window.RECIPES = <?php echo json_encode($recipes); ?>;
</script>
<script src="assets/app.js"></script>
</body>
</html>

