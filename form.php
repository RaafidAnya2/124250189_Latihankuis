<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>form</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<body class="homepage">
    <nav class="navbar navbar-expand ">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">AdopMeng</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="index.html">Tentang</a>
                    <a class="nav-link" href="index.html">Meng Available</a>
                    <a class="nav-link" href="form.php">Adopsi</a>
                </div>
            </div>
        </div>
    </nav>

<div class="form-section">

    <div class="form-container">
        <h2>Adopsi Meng</h2>
        <p>Saatnya membawa anak bulu kerumah</p>

        <form action="hasil.php" method="POST">

            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>

            <label>Kucing Pilihan</label>
            <select name="kucing">
                <option value="Iput|4000000">Iput (4000k)</option>
                <option value="Joko|3000000">Joko (3000k)</option>
                <option value="Juminten|5000000">Juminten (5000k)</option>
                <option value="Nyimeng|1500000">Nyimeng (1500k)</option>
                <option value="Sukijat|2000000">Sukijat (2000k)</option>
                <option value="Kurniawan|3500000">Kurniawan (3500k)</option>
            </select>

            <label>Alamat Rumah</label>
            <textarea name="alamat"></textarea>

            <label>Tambahan untuk meng</label>
            <div class="tambahan">
                <input type="checkbox" id="vaksin" name="tambahan[]" value="Vaksin|600000">
                <label for="vaksin">Vaksin (600k)</label>

                <input type="checkbox" id="baju" name="tambahan[]" value="Aksesoris|200000">
                <label for="baju">Baju dan Aksesoris (200k)</label>

                <input type="checkbox" id="snack" name="tambahan[]" value="Snack|100000">
                <label for="snack">Snack (100k)</label>

                <input type="checkbox" id="kandang" name="tambahan[]" value="Kandang|1000000">
                <label for="kandang">Kandang (1000k)</label>
            </div>

            <label>Metode Pembayaran</label>
            <select name="pembayaran">
                <option>Pilih metode</option>
                <option>QRIS</option>
                <option>Dana</option>
                <option>Gopay</option>
                <option>Ovo</option>
            </select>

            <button type="submit">Adopsi Sekarang</button>

        </form>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>