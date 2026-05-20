<?php

$target_dir = "uploads/";

// Membuat folder uploads jika belum ada
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// ==========================
// DELETE FILE
// ==========================
if(isset($_GET['delete'])){

    $delete_file = $target_dir . $_GET['delete'];

    if(file_exists($delete_file)){
        unlink($delete_file);
    }
}

// ==========================
// PROSES UPLOAD
// ==========================
$message = "";

if(isset($_POST["upload"])){

    $file_name = basename($_FILES["fileToUpload"]["name"]);

    $target_file = $target_dir . $file_name;

    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $allowed = ["jpg", "jpeg", "png", "gif"];

    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);

    // Validasi gambar
    if($check === false){

        $message = "Upload ditolak! File harus berupa foto.";

    }

    elseif(!in_array($imageFileType, $allowed)){

        $message = "Format file tidak didukung.";

    }

    elseif(file_exists($target_file)){

        $message = "File sudah ada.";

    }

    elseif(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)){

        $message = "Foto berhasil diupload.";

    } else {

        $message = "Upload gagal.";
    }
}

// ==========================
// AMBIL FILE
// ==========================
$files = array_diff(scandir($target_dir), array('.', '..'));

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <title>Project Web Upload</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <h1>Project Web Upload Foto</h1>

    <!-- PESAN -->
    <?php if($message != "") { ?>

        <div class="message">
            <?= $message; ?>
        </div>

    <?php } ?>

    <!-- FORM UPLOAD -->
    <form action="" method="POST" enctype="multipart/form-data">

        <input type="file"
               name="fileToUpload"
               id="fileToUpload"
               onchange="previewImage(event)"
               required>

        <br><br>

        <!-- PREVIEW -->
        <img id="preview">

        <br><br>

        <button type="submit" name="upload">
            Upload File
        </button>

    </form>

    <hr>

    <!-- TABEL FILE -->
    <table>

        <tr>
            <th>No</th>
            <th>Nama File</th>
            <th>Preview</th>
            <th>Download</th>
            <th>Delete</th>
        </tr>

        <?php

        $no = 1;

        foreach($files as $file){

            $file_path = $target_dir . $file;

        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $file; ?></td>

            <td>

                <img class="table-img"
                     src="<?= $file_path; ?>">

            </td>

            <td>

                <a class="download"
                   href="<?= $file_path; ?>"
                   download>

                   Download

                </a>

            </td>

            <td>

                <a class="delete"
                   href="?delete=<?= $file; ?>"
                   onclick="return confirm('Yakin ingin menghapus foto?')">

                   Delete

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<script>

function previewImage(event){

    const preview = document.getElementById('preview');

    preview.src = URL.createObjectURL(event.target.files[0]);

    preview.style.display = "block";
}

</script>

</body>
</html>