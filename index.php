<?php
session_start();
require_once "classes/PengelolaanNilai.php";

if (!isset($_SESSION["data"])) {
    $_SESSION["data"] = [];
}

$error = [];
$pesan = "";

if (isset($_POST["simpan"])) {
    $mhs = new PengelolaanNilai(
        $_POST["nim"],
        $_POST["nama"],
        $_POST["matkul"],
        $_POST["tugas"],
        $_POST["uts"],
        $_POST["uas"]
    );

    $error = $mhs->cekInput();

    if (count($error) == 0) {
        $_SESSION["data"][] = [
            "nim" => $mhs->getNim(),
            "nama" => $mhs->getNama(),
            "matkul" => $mhs->getMatkul(),
            "tugas" => $mhs->getTugas(),
            "uts" => $mhs->getUts(),
            "uas" => $mhs->getUas(),
            "akhir" => $mhs->hitungNilaiAkhir(),
            "grade" => $mhs->tentukanGrade(),
            "status" => $mhs->tentukanStatus()
        ];
        $pesan = "Data berhasil disimpan.";
    }
}

if (isset($_POST["reset"])) {
    $_SESSION["data"] = [];
    $pesan = "Data berhasil direset.";
}

$total = 0;
$jumlah = 0;

foreach ($_SESSION["data"] as $d) {
    $total = $total + $d["akhir"];
    $jumlah = $jumlah + 1;
}

if ($jumlah > 0) {
    $rata = $total / $jumlah;
} else {
    $rata = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengelolaan Nilai Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4 mb-5">
        <h2 class="mb-4">Sistem Pengelolaan Nilai Mahasiswa</h2>

        <?php if (count($error) > 0) { ?>
            <div class="alert alert-danger">
                <?php foreach ($error as $e) { ?>
                    <div><?php echo $e; ?></div>
                <?php } ?>
            </div>
        <?php } ?>

        <?php if ($pesan != "") { ?>
            <div class="alert alert-success"><?php echo $pesan; ?></div>
        <?php } ?>

        <div class="card mb-4">
            <div class="card-header">Form Input Nilai</div>
            <div class="card-body">
                <form method="post">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nama Mahasiswa</label>
                            <input type="text" name="nama" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mata Kuliah</label>
                            <input type="text" name="matkul" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Nilai Tugas</label>
                            <input type="number" name="tugas" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nilai UTS</label>
                            <input type="number" name="uts" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nilai UAS</label>
                            <input type="number" name="uas" class="form-control">
                        </div>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Rekap Nilai</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Mata Kuliah</th>
                            <th>Tugas</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($jumlah == 0) { ?>
                            <tr>
                                <td colspan="10" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php } ?>

                        <?php $no = 1; ?>
                        <?php foreach ($_SESSION["data"] as $d) { ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo htmlspecialchars($d["nim"]); ?></td>
                                <td><?php echo htmlspecialchars($d["nama"]); ?></td>
                                <td><?php echo htmlspecialchars($d["matkul"]); ?></td>
                                <td><?php echo $d["tugas"]; ?></td>
                                <td><?php echo $d["uts"]; ?></td>
                                <td><?php echo $d["uas"]; ?></td>
                                <td><?php echo round($d["akhir"], 2); ?></td>
                                <td><?php echo $d["grade"]; ?></td>
                                <td><?php echo $d["status"]; ?></td>
                            </tr>
                            <?php $no++; ?>
                        <?php } ?>
                    </tbody>
                </table>

                <p>Jumlah data: <?php echo $jumlah; ?></p>
                <p>Rata-rata nilai akhir: <?php echo round($rata, 2); ?></p>

                <form method="post">
                    <button type="submit" name="reset" class="btn btn-danger">Reset Data</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>