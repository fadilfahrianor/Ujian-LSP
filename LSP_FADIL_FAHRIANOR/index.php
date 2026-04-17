<?php
//Function untuk membaca data
function readData()
{
    $file = "inventory.json";
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    $data = json_decode(file_get_contents($file), true);
    return $data ? $data : [];
}

// Function untuk menyimpan data
function saveData($data)
{
    file_put_contents(
        "inventory.json",
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
}

// ================== KATEGORI ==================
function readKategori()
{
    $file = "kategori.json";

    if (!file_exists($file)) {
        file_put_contents($file, json_encode(["Semua", "Web", "Mobile", "IoT", "Desktop"]));
    }

    $data = json_decode(file_get_contents($file), true);
    return $data ? $data : [];
}

function saveKategori($kategori)
{
    file_put_contents(
        "kategori.json",
        json_encode($kategori, JSON_PRETTY_PRINT)
    );
}

// ================== VALIDASI ==================
$errors = [];

// ================== TAMBAH PROJECT ==================
if (isset($_POST["tambah"])) {

    $proyek = $_POST["proyek"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $deskripsi = $_POST["deskripsi"];

    if ($proyek == "") {
        $errors[] = "Proyek wajib diisi.";
    }

    if ($foto == "") {
        $errors[] = "foto wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Format URL tidak valid.";
    } else {
        $ext = strtolower(pathinfo(parse_url($foto, PHP_URL_PATH), PATHINFO_EXTENSION));
        if ($ext != "jpg") {
            $errors[] = "URL harus berupa file gambar .jpg";
        }
    }

    if (empty($errors)) {
        $data = readData();

        $data[] = [
            "id" => uniqid(),
            "proyek" => $proyek,
            "foto" => $foto,
            "kategori" => $kategori,
            "deskripsi" => $deskripsi
        ];

        saveData($data);
        header("Location: index.php");
        exit;
    }
}

// ================== TAMBAH KATEGORI ==================
if (isset($_POST["tambahkategori"])) {

    $kategoriBaru = trim($_POST["kategori2"]);

    if ($kategoriBaru == "") {
        $errors[] = "Kategori tidak boleh kosong.";
    } else {
        $kategoriList = readKategori();

        $lowerList = array_map('strtolower', $kategoriList);

        if (!in_array(strtolower($kategoriBaru), $lowerList)) {
            $kategoriList[] = $kategoriBaru;
            saveKategori($kategoriList);
        } else {
            $errors[] = "Kategori sudah ada.";
        }
    }

    if (empty($errors)) {
        header("Location: index.php");
        exit;
    }
}

// ================== HAPUS ==================
if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];

    $data = readData();

    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
    });

    saveData(array_values($data));
    header("Location: index.php");
    exit;
}

// ================== LOAD DATA ==================
$data = readData();
$kategoriList = readKategori();
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div class="container py-5">

        <!-- Bagian Navbar -->
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Portofolio</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#portofolio">Portofolio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#admin">Admin Dashboard</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Bagian Carousel -->
        <section id="home">
            <div id="carouselExampleCaptions" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/bgdark.jpg" class="d-block w-100" alt="...">
                        <div class="carousel-caption d-none d-md-block" style="top: 50%; transform: translateY(-50%);">

                            <!-- Foto Profil -->
                            <img src="img/profile.jpg" alt="Foto Profil"
                                style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid white; margin-bottom: 15px;">

                            <h1>Halo, Saya Fadil Fahrianor</h1>
                            <p>Junior Developer | SMK ISFI Banjarmasin</p>
                            <i>"Membangun solusi digital melalui kode yang bersih dan efisien."</i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bagian Portofolio -->
        <section id="portofolio">
            <h1 class="mb-4 mt-3 text-center">My Recent Projects</h1>

            <!-- Filter Button -->
            <div class="mb-5 text-center">
                <?php foreach ($kategoriList as $kat): ?>
                    <button class="btn btn-outline-primary filter-btn" data-filter="<?= $kat ?>">
                        <?= $kat == "Semua" ? "All Projects" : $kat ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- List Data -->
            <div class="row">
                <?php foreach ($data as $item): ?>

                    <!-- Setiap card -->
                    <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

                        <!-- Gambar -->
                        <div class="card h-100 shadow">
                            <img src="<?= $item["foto"] ?>" style="height: 200px; object-fit: cover;" />

                            <div class="card-body text-center">

                                <!-- Kategori -->
                                <span class="btn btn-sm btn-primary mb-2">
                                    <?= $item["kategori"] ?>
                                </span>

                                <!-- Artikel -->
                                <h4 class="card-title"><?= $item["proyek"] ?></h4>

                                <!-- Deskripsi -->
                                <p class="card-text"><?= $item["deskripsi"] ?></p>

                                <!-- Tombol hapus -->
                                <a href="?hapus=<?= $item['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus?')">
                                    Hapus
                                </a>

                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Bagian Admin Dashboard -->
        <section id="admin">
            <h1 class="mt-3">Manage Portofolio</h1>
            <p>Tambahkan data proyek baru untuk ditampilkan di galeri publik.</p>

            <div class="card mb-4">
                <div class="card-body">

                    <!-- Menampilkan pesan validasi error -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Input Nama Proyek -->
                    <form action="" method="POST">
                        <div class="mb-3">
                            <input type="text" name="proyek" class="form-control" placeholder="Nama Proyek" />
                        </div>

                        <!-- Input link foto -->
                        <div class="mb-3">
                            <input type="text" name="foto" class="form-control"
                                placeholder="URL Gambar Thumbnail (jpg)" />
                        </div>

                        <!-- Dropdown kategori -->
                        <div class="mb-3">
                            <select name="kategori" class="form-select">
                                <?php foreach ($kategoriList as $kat): ?>
                                    <?php if ($kat != "Semua"): ?>
                                        <option value="<?= $kat ?>"><?= $kat ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Input deskripsi -->
                        <div class="mb-3">
                            <textarea type="text" name="deskripsi" class="form-control"
                                placeholder="Deskripsi singkat proyek..." rows="3"></textarea>
                        </div>

                        <!-- Tombol submit -->
                        <button type="submit" name="tambah" class="btn btn-md btn-primary w-100">
                            Publish Project
                        </button>
                    </form>

                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">

                    <h3 class="mt-3">Tambah Kategori</h3>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Input Nama Proyek -->
                    <form action="" method="POST">

                        <div class="mb-3">
                            <input type="text" name="kategori2" class="form-control" placeholder="Tambah Kategori" />
                        </div>

                        <button type="submit" name="tambahkategori" class="btn btn-md btn-primary w-100">
                            Tambah Kategori
                        </button>

                    </form>

                </div>
            </div>

        </section>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <!-- Script untuk filter -->
    <script>
        document.querySelectorAll(".filter-btn").forEach((button) => {
            button.addEventListener("click", function () {

                let kategori = this.dataset.filter;

                document.querySelectorAll(".card-item").forEach((card) => {

                    if (
                        kategori === "Semua" ||
                        card.dataset.kategori.toLowerCase() === kategori.toLowerCase()
                    ) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }

                });
            });
        });
    </script>

</body>

</html>