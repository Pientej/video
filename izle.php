<?php
include 'data/db.php';

$sql = "SELECT * FROM at ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Video Hub - Video İzle</title>
  <link rel="stylesheet" href="styles.css/izle.css">
</head>
<body>

  <small>© 2025 Copyrights by Video Hub yb Tüm hakları saklıdır.</small>

  <h1>Videolar</h1>

  <button onclick="window.location.href='ekle.php';">Video Ekle</button>
  <button onclick="window.location.href='index.php';">Anasayfa</button>

  <hr><br>

  <?php
  if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          echo '<div class="video-container">';
          echo '<img src="' . htmlspecialchars($row["photo_path"]) . '" alt="Kapak" onclick="toggleVideo(this)">';
          echo '<video controls>';
          echo '<source src="' . htmlspecialchars($row["video_path"]) . '" type="video/mp4">';
          echo 'Tarayıcınız video etiketini desteklemiyor.';
          echo '</video>';
          echo '<h3>' . htmlspecialchars($row["title"]) . '</h3>';
          echo '<hr><br>';
          echo '</div>';
      }
  } else {
      echo "Henüz video eklenmedi.";
  }

  $conn->close();
  ?>

  <script>
    function toggleVideo(imgElement) {
      const videoContainer = imgElement.closest('.video-container');
      const video = videoContainer.querySelector('video');

      // Eğer video zaten açık değilse, video'yu göster
      if (!videoContainer.classList.contains('active')) {
        videoContainer.classList.add('active');
        video.play();
      } else {
        // Eğer video zaten açıksa, video'yu gizle
        videoContainer.classList.remove('active');
        video.pause();
      }
    }
  </script>

</body>
</html>


