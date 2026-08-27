<?php
// ==================== OTURUM, BAĞLANTI VE YETKİ KONTROLÜ ====================
session_start();
include 'baglanti.php';

if (!isset($_SESSION['yetki']) || $_SESSION['yetki'] !== 'volunteer') {
    header("Location: giris.php");
    exit();
}

if (!$baglanti) {
  die("Bağlantı hatası: " . mysqli_connect_error());
}
mysqli_set_charset($baglanti, "utf8mb4");

// ==================== KULLANICI BİLGİLERİNİ ÇEKME ====================
$oturum_mail = $_SESSION['gonullu_mail'];
$oturum_mail_temiz = mysqli_real_escape_string($baglanti, $oturum_mail);

$kullanici_sorgu = mysqli_query($baglanti, "SELECT * FROM gonulluBilgi WHERE gonullu_mail = '$oturum_mail_temiz' LIMIT 1");

if (!$kullanici_sorgu || mysqli_num_rows($kullanici_sorgu) === 0) {
  session_destroy();
  header("Location: giris.php");
  exit();
}

$kullanici_verisi = mysqli_fetch_assoc($kullanici_sorgu);
$giris_yapan_id   = (int) $kullanici_verisi['gonullu_ID'];
$_SESSION['gonullu_ID'] = $giris_yapan_id;

// ==================== ETKİNLİĞE BAŞVURU ====================
$mesaj = "";

if (isset($_GET['etkinlik_id']) && $giris_yapan_id > 0) {

  $etkinlik_id = (int) $_GET['etkinlik_id'];
  $tarih        = date('Y-m-d');
  $durum        = "Beklemede";

  // Mükerrer başvuru kontrolü
  $kontrol = mysqli_query(
    $baglanti,
    "SELECT basvuru_ID FROM etkinlikBasvuruBilgi
         WHERE etkinlik_ID = '$etkinlik_id' AND gonullu_ID = '$giris_yapan_id'
         LIMIT 1"
  );

  if (mysqli_num_rows($kontrol) > 0) {
    $_SESSION['basvuru_mesaj']       = "Bu etkinliğe zaten başvurunuz bulunuyor.";
    $_SESSION['basvuru_mesaj_tip']   = "warning";
  } else {
    $sorgu = "INSERT INTO etkinlikBasvuruBilgi
                    (etkinlik_ID, gonullu_ID, basvuru_tarih, basvuru_durum)
                  VALUES
                    ('$etkinlik_id', '$giris_yapan_id', '$tarih', '$durum')";

    if (mysqli_query($baglanti, $sorgu)) {
      $_SESSION['basvuru_mesaj']     = "Başvurunuz başarıyla alındı! Durum: Beklemede.";
      $_SESSION['basvuru_mesaj_tip'] = "success";
    } else {
      $_SESSION['basvuru_mesaj']     = "Başvuru sırasında bir hata oluştu: " . mysqli_error($baglanti);
      $_SESSION['basvuru_mesaj_tip'] = "danger";
    }
  }

  header("Location: etkinlik_gonullu_panel.php");
  exit();
}

// ==================== FLASH MESAJ ====================
if (isset($_SESSION['basvuru_mesaj'])) {
  $tip   = htmlspecialchars($_SESSION['basvuru_mesaj_tip']);
  $metin = htmlspecialchars($_SESSION['basvuru_mesaj']);
  $mesaj = "<div class='alert alert-{$tip} alert-dismissible fade show' role='alert'>
                {$metin}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
  unset($_SESSION['basvuru_mesaj'], $_SESSION['basvuru_mesaj_tip']);
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
  <!-- ==================== HEAD ==================== -->
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Volentra - Etkinlik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" />
  <link rel="stylesheet" href="style.css" />
  <link rel="icon" type="image/x-icon" href="img/volentra_favicon.png">
</head>

<body class="d-flex flex-column min-vh-100">

  <!-- ==================== NAVBAR ==================== -->
  <nav class="navbar navbar-expand-lg bg-ebony sticky-top" data-bs-theme="dark">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#">
        <span class="volentra-logo">
          <img src="img/volentra_logo.png" alt="Volentra" class="volentra-logo-img" />
        </span>
        <span class="volentra-brand-text">Volentra - Gönüllü</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#volentraNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="volentraNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
          <li class="nav-item"><a class="nav-link" href="index.php">Anasayfa</a></li>
          <li class="nav-item"><a class="nav-link" href="gonulluBagis.php">Bağışlar</a></li>
          <li class="nav-item"><a class="nav-link active" href="etkinlik_gonullu_panel.php">Etkinlikler</a></li>
          <li class="nav-item"><a class="nav-link" href="profil.php">Profil Bilgileri</a></li>
          <li class="nav-item"><a class="nav-link" href="cikis.php">Çıkış Yap</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="py-5 flex-grow-1">
    <div class="container">

      <!-- ==================== KULLANICI KARŞILAMA ==================== -->
      <div class="mb-4">
        <p class="text-secondary small mb-0">
          Hoş geldin,
          <strong>
            <?php echo htmlspecialchars(
              ($kullanici_verisi['gonullu_ad']    ?? 'Gönüllü') . ' ' .
                ($kullanici_verisi['gonullu_soyad'] ?? '')
            ); ?>
          </strong>
        </p>
        <p class="text-muted extra-small">
          ID: <?php echo $giris_yapan_id; ?> |
          E-posta: <?php echo htmlspecialchars($oturum_mail); ?>
        </p>
      </div>

      <?php echo $mesaj; ?>

      <!-- ==================== ETKİNLİK KARTLARI ==================== -->
      <h2 class="h4 fw-bold mb-4 text-ebony border-start border-4 border-success ps-3">Etkinlikler</h2>

      <div class="row g-4 mb-5">
        <?php
        $etkinlikler = mysqli_query($baglanti, "SELECT * FROM etkinlikBilgi ORDER BY etkTarih ASC");
        if ($etkinlikler && mysqli_num_rows($etkinlikler) > 0) {
          while ($e = mysqli_fetch_assoc($etkinlikler)) {
            echo "
            <div class='col-md-4 d-flex'>
              <div class='card card-volentra border-0 rounded-4 shadow-sm w-100 d-flex flex-column justify-content-between p-4'>
                <div>
                  <div class='d-flex justify-content-between align-items-center mb-3'>
    <span>" . htmlspecialchars($e['etkAlan']) . "</span>
    <div class='d-flex align-items-center gap-2'>
        <small class='text-muted'>#" . $e['etkinlikID'] . "</small>
        <small class='text-muted fw-semibold'><i class='ti ti-users me-1'></i>" . htmlspecialchars($e['etkKontenjan']) . " Kontenjan</small>
    </div>
</div>
                  <h3 class='h5 fw-bold text-ebony mb-2'>" . htmlspecialchars($e['etkAd']) . "</h3>
                  <p class='text-muted fs-7 mb-1'><i class='ti ti-map-pin me-1'></i>" . htmlspecialchars($e['etkKonum']) . "</p>
                  <p class='text-muted fs-7 mb-3'><i class='ti ti-calendar-event me-1'></i>" . date('d.m.Y', strtotime($e['etkTarih'])) . "</p>
                </div>
                <div>
                  <a href='?etkinlik_id={$e['etkinlikID']}' class='btn btn-volentra w-100 py-2'>Başvur</a>
                </div>
              </div>
            </div>";
          }
        } else {
          echo "<div class='col-12 text-center text-muted py-4'>Henüz etkinlik bulunmuyor.</div>";
        }
        ?>
      </div>

      <!-- ==================== BAŞVURULARIM TABLOSU ==================== -->
      <section class="card card-volentra border-0 rounded-4 shadow-sm">
        <div class="card-body p-4">
          <h2 class="h5 fw-bold mb-4 text-ebony border-start border-4 border-warning ps-3">Başvurularım</h2>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="bg-soft">
                <tr>
                  <th>Etkinlik ID</th>
                  <th>Tarih</th>
                  <th>Başvuru Durumu</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $liste = mysqli_query(
                  $baglanti,
                  "SELECT * FROM etkinlikBasvuruBilgi
                     WHERE gonullu_ID = '$giris_yapan_id'
                     ORDER BY basvuru_tarih DESC"
                );

                if ($liste && mysqli_num_rows($liste) > 0) {
                  while ($s = mysqli_fetch_assoc($liste)) {
                    // Duruma göre rozet rengi belirleniyor
                    if ($s['basvuru_durum'] === "Onaylandı") {
                      $badge_class = "bg-success-subtle text-success";
                    } elseif ($s['basvuru_durum'] === "Reddedildi") {
                      $badge_class = "bg-danger-subtle text-danger";
                    } else {
                      $badge_class = "bg-warning-subtle text-warning";
                    }

                    echo "<tr>";
                    echo "<td class='fw-bold'>Etkinlik #{$s['etkinlik_ID']}</td>";
                    echo "<td>" . date('d.m.Y', strtotime($s['basvuru_tarih'])) . "</td>";
                    echo "<td><span class='badge {$badge_class} px-3 py-2 rounded-3'>{$s['basvuru_durum']}</span></td>";
                    echo "</tr>";
                  }
                } else {
                  echo "<tr><td colspan='3' class='text-center py-4 text-muted'>Henüz bir başvurunuz bulunmuyor.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

    </div>
  </main>

  <!-- ==================== FOOTER ==================== -->
  <footer class="bg-ebony text-white mt-auto py-4">
    <div class="container">
      <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
        <div class="fw-semibold">Volentra &copy; 2026</div>
        <div class="text-white-50">Gönüllülük ve sosyal yardımlaşma platformu. İletişim için info@volentra.online</div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
