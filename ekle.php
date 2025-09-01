<?php
include 'data/db.php';

// Hata raporlamayı açalım, böylece hata varsa görebiliriz
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Dosya yükleme limitini artırmak için ayarları kontrol edelim
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Formdan gelen verileri alıyoruz
    $video_title = $_POST['video_title'];
    $video_file = $_FILES['video_file'];
    $photo_file = $_FILES['photo_file'];

    // Dosyaların yükleneceği dizinler
    $video_target_dir = "uploads/videos/";
    $photo_target_dir = "uploads/photos/";

    // Klasör yoksa oluştur
    if (!is_dir($video_target_dir)) {
        mkdir($video_target_dir, 0777, true);
    }
    if (!is_dir($photo_target_dir)) {
        mkdir($photo_target_dir, 0777, true);
    }

    // Yüklenen dosyaların hedef dosya adları
    $video_target_file = $video_target_dir . basename($video_file["name"]);
    $photo_target_file = $photo_target_dir . basename($photo_file["name"]);

    // Dosyaların doğru şekilde yüklendiğinden emin olalım
    if (
        move_uploaded_file($video_file["tmp_name"], $video_target_file) &&
        move_uploaded_file($photo_file["tmp_name"], $photo_target_file)
    ) {
        // Veritabanına kayıt işlemi
        $stmt = $conn->prepare("INSERT INTO at (title, video_path, photo_path) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $video_title, $video_target_file, $photo_target_file);

        if ($stmt->execute()) {
            echo "✅ Video başarıyla yüklendi.";
            echo '<br><a href="izle.php">📺 Videoları İzle</a><br><br>';
        } else {
            echo "❌ Veritabanına kaydedilemedi.";
        }

        $stmt->close();
    } else {
        echo "❌ Dosya yüklenirken bir hata oluştu.";
    }

    $conn->close();
}
?>

<!-- HTML Kodu Başlıyor -->
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Video Hub - Video Ekle</title>
  <link rel="stylesheet" href="styles.css/ekle.css">
</head>
<body>
  <small>© 2025 Copyrights by Video Hub yb Tüm hakları saklıdır.</small>

  <h1>Video Ekle</h1>

  <!-- Video ve Fotoğraf Yükleme Formu -->
  <form action="ekle.php" method="POST" enctype="multipart/form-data">
    <label for="video_title">Video Başlığı:</label>
    <input type="text" name="video_title" id="video_title" required><br><br>

    <label for="video_file">Video Dosyası:</label>
    <input type="file" name="video_file" id="video_file" required><br><br>

    <label for="photo_file">Fotoğraf Dosyası:</label>
    <input type="file" name="photo_file" id="photo_file" required><br><br>

    <input type="submit" value="Yükle">
  </form>

  <br>
  <button onclick="window.location.href='izle.php';">Video İzle</button>
  <button onclick="window.location.href='index.php';">Anasayfa</button>
</body>
</html>
