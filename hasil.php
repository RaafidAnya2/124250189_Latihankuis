<?php
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$pembayaran = $_POST['pembayaran'];

list($nama_kucing, $harga_kucing) = explode("|", $_POST['kucing']);

$total_tambahan = 0;
$detail_tambahan = [];

if(isset($_POST['tambahan'])){
    foreach($_POST['tambahan'] as $item){
        list($nama_item, $harga_item) = explode("|", $item);
        $total_tambahan += $harga_item;
        $detail_tambahan[] = $nama_item . " (Rp " . number_format($harga_item) . ")";
    }
}

$total = $harga_kucing + $total_tambahan;
?>

<!DOCTYPE html>
<html>
<head>
    <title>hasil</title>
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

        <h2>Adopsi Berhasil</h2>
        <p>Selamat <b><?php echo $nama; ?></b>, kamu berhasil mengadopsi <b><?php echo $nama_kucing; ?></b></p>

        <hr>

        <h3>Detail Data</h3>

        <p><b>Nama:</b> <?php echo $nama; ?></p>
        <p><b>Kucing:</b> <?php echo $nama_kucing; ?></p>
        <p><b>Alamat:</b> <?php echo $alamat; ?></p>
        <p><b>Metode Pembayaran:</b> <?php echo $pembayaran; ?></p>

        <p><b>Tambahan:</b></p>
        <ul>
            <?php
            if($detail_tambahan){
                foreach($detail_tambahan as $t){
                    echo "<li>$t</li>";
                }
            } else {
                echo "<li>Tidak ada</li>";
            }
            ?>
        </ul>

        <hr>

        <h3>Rincian Biaya</h3>
        <p>Harga Kucing: Rp <?php echo number_format($harga_kucing); ?></p>
        <p>Tambahan: Rp <?php echo number_format($total_tambahan); ?></p>
        <p><b>Total: Rp <?php echo number_format($total); ?></b></p>

        <br>

        <a href="index.html">
            <button>Kembali</button>
        </a>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>