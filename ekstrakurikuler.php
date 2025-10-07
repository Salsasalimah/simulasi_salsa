<?php include 'navbar.php'?>

<?php
$eskul = [
    ['nama' => 'PKS', 'gambar' => 'img/pks.png'],
    ['nama' => 'PMR', 'gambar' => 'img/pmr.png'],
    ['nama' => 'CINEMATOGRAFI', 'gambar' => 'img/cj.png'],
    ['nama' => 'PRAMUKA', 'gambar' => 'img/pramuka.png'],
    ['nama' => 'ENGLISH CLUB', 'gambar' => 'img/ec.png'],
    ['nama' => 'PASKIBRA', 'gambar' => 'img/paskibra.png'],

];
$i = 0;
?>


<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="text-center my-4">Ekstrakurikuler</h4>
            <div class="row">
                
            <?php while ($i < count($eskul)): ?>
                <div class="col-lg-4">
                    <div class="card shadow rounded m-3 p-4 d-flex align-items-center">
                        <img src="<?= $eskul[$i]['gambar'] ?>" alt="<?= $eskul[$i]['nama'] ?>" width="150" height="150">
                        <div class="card-body border-0">
                            <h4><?= $eskul[$i]['nama'] ?></h4>
                        </div>
                    </div>
                </div>

            <?php $i++;?>
            <?php endwhile;?>
            














