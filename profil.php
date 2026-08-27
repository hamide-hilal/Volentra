<?php
session_start();

if (!isset($_SESSION['yetki']) || !in_array($_SESSION['yetki'], ['volunteer', 'admin'])) {
    header("Location: giris.php");
    exit();
}

include 'baglanti.php';

if (!$baglanti) {
    die("Bağlantı hatası: " . mysqli_connect_error());
}
mysqli_set_charset($baglanti, "utf8");

$mesaj = "";
$yetki = $_SESSION['yetki'];

if ($yetki === 'volunteer') {
    $oturum_mail  = isset($_SESSION['gonullu_mail']) ? $_SESSION['gonullu_mail'] : '';
    $tablo_bilgi  = "gonulluBilgi";
    $tablo_giris  = "gonulluGiris";
    $mail_kolonu  = "gonullu_mail";
    $sifre_kolonu = "gonullu_sifre";

    $ad_kolonu       = "gonullu_ad";
    $soyad_kolonu    = "gonullu_soyad";
    $cinsiyet_kolonu = "gonullu_cinsiyet";
    $yas_kolonu      = "gonullu_yas";
    $sehir_kolonu    = "gonullu_sehir";
    $esnek_kolon     = "gonullu_egitim";

    $rol_metni       = "Gönüllü Üye Profil Bilgileri";
    $esnek_etiket    = "Eğitim Durumu";
} else {
    $oturum_mail  = isset($_SESSION['yMail']) ? $_SESSION['yMail'] : '';
    $tablo_bilgi  = "yoneticiBilgi";
    $tablo_giris  = "yoneticiGiris";
    $mail_kolonu  = "yMail";
    $sifre_kolonu = "ySifre";

    $ad_kolonu       = "yAd";
    $soyad_kolonu    = "ySoyad";
    $cinsiyet_kolonu = "yCinsiyet";
    $yas_kolonu      = "yYas";
    $sehir_kolonu    = "ySehir";
    $esnek_kolon     = "yPozisyon";

    $rol_metni       = "Yönetici Profil Bilgileri";
    $esnek_etiket    = "Pozisyon / Görev";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad       = mysqli_real_escape_string($baglanti, $_POST['ad']);
    $soyad    = mysqli_real_escape_string($baglanti, $_POST['soyad']);
    $cinsiyet = mysqli_real_escape_string($baglanti, $_POST['cinsiyet']);
    $yas      = mysqli_real_escape_string($baglanti, $_POST['yas']);
    $sehir    = mysqli_real_escape_string($baglanti, $_POST['sehir']);
    $esnekVal = mysqli_real_escape_string($baglanti, $_POST['esnek_alan']);
    $yeni_mail = mysqli_real_escape_string($baglanti, $_POST['mail']);
    $sifre    = mysqli_real_escape_string($baglanti, $_POST['sifre']);

    $guncelleBilgi = "UPDATE $tablo_bilgi SET 
                        $ad_kolonu = '$ad', 
                        $soyad_kolonu = '$soyad', 
                        $cinsiyet_kolonu = '$cinsiyet', 
                        $yas_kolonu = '$yas', 
                        $sehir_kolonu = '$sehir', 
                        $esnek_kolon = '$esnekVal',
                        $mail_kolonu = '$yeni_mail'
                      WHERE $mail_kolonu = '$oturum_mail'";

    if (mysqli_query($baglanti, $guncelleBilgi)) {
        if (!empty($sifre)) {
            $guncelleGiris = "UPDATE $tablo_giris SET $sifre_kolonu = '$sifre' WHERE $mail_kolonu = '$yeni_mail'";
            mysqli_query($baglanti, $guncelleGiris);
        }
        // SESSION ve oturum_mail güncelle
        if ($yetki === 'volunteer') {
            $_SESSION['gonullu_mail'] = $yeni_mail;
        } else {
            $_SESSION['yMail'] = $yeni_mail;
        }
        $oturum_mail = $yeni_mail;
        $mesaj = "<div class='alert alert-success mt-2 small py-2'>Profil bilgileriniz başarıyla güncellendi!</div>";
    } else {
        $mesaj = "<div class='alert alert-danger mt-2 small py-2'>Güncelleme hatası: " . mysqli_error($baglanti) . "</div>";
    }
}

$sorgu = "SELECT * FROM $tablo_bilgi WHERE $mail_kolonu = '$oturum_mail'";
$sonuc = mysqli_query($baglanti, $sorgu);
$kullanici = mysqli_fetch_assoc($sonuc);

if (!$kullanici) {
    $kullanici = [
        $ad_kolonu => '',
        $soyad_kolonu => '',
        $cinsiyet_kolonu => '',
        $yas_kolonu => '',
        $sehir_kolonu => '',
        $esnek_kolon => ''
    ];
}

$sorguSifre = "SELECT $sifre_kolonu FROM $tablo_giris WHERE $mail_kolonu = '$oturum_mail'";
$sonucSifre = mysqli_query($baglanti, $sorguSifre);
$kullaniciSifre = mysqli_fetch_assoc($sonucSifre);
$mevcut_sifre = $kullaniciSifre ? $kullaniciSifre[$sifre_kolonu] : '';

$form_ad       = isset($kullanici[$ad_kolonu]) ? $kullanici[$ad_kolonu] : '';
$form_soyad    = isset($kullanici[$soyad_kolonu]) ? $kullanici[$soyad_kolonu] : '';
$form_yas      = isset($kullanici[$yas_kolonu]) ? $kullanici[$yas_kolonu] : '';
$form_cinsiyet = isset($kullanici[$cinsiyet_kolonu]) ? $kullanici[$cinsiyet_kolonu] : '';
$form_sehir    = isset($kullanici[$sehir_kolonu]) ? $kullanici[$sehir_kolonu] : '';
$form_esnek    = isset($kullanici[$esnek_kolon]) ? $kullanici[$esnek_kolon] : '';
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $rol_metni; ?> - Volentra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" type="image/x-icon" href="img/volentra_favicon.png">
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg bg-ebony sticky-top" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <img src="img/volentra_logo.png" alt="Volentra" class="volentra-logo-img" />

                <span class="volentra-brand-text"><?php
                                                    if (!isset($_SESSION['yetki'])) {
                                                        echo 'Volentra';
                                                    } elseif ($_SESSION['yetki'] == 'admin') {
                                                        echo 'Volentra - Admin';
                                                    } else {
                                                        echo 'Volentra - Gönüllü';
                                                    }
                                                    ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#volentraNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="volentraNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="index.php">Anasayfa</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo (isset($_SESSION['yetki']) && $_SESSION['yetki'] == 'admin') ? 'yoneticiBagis.php' : 'gonulluBagis.php'; ?>">
                            Bağışlar
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo (isset($_SESSION['yetki']) && $_SESSION['yetki'] == 'admin') ? 'etkinlik_yonetici_panel.php' : 'etkinlik_gonullu_panel.php'; ?>">
                            Etkinlikler
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link active" href="profil.php">Profil Bilgileri</a></li>
                    <li class="nav-item"><a class="nav-link" href="cikis.php">Çıkış Yap</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 d-flex align-items-center py-5">
        <div class="container">
            <div class="card card-volentra border-0 mx-auto" style="max-width: 600px; border-radius: 1.5rem;">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="ti ti-user-edit fs-1" style="color: var(--ebony);"></i>
                        <h4 class="fw-bold mt-2"><?php echo $rol_metni; ?></h4>

                        <?php if ($yetki === 'volunteer'): ?>
                            <div class="badge bg-success px-3 py-2 rounded-pill mt-2">Gönüllü Üye</div>
                        <?php else: ?>
                            <div class="badge bg-danger px-3 py-2 rounded-pill mt-2">Sistem Yöneticisi</div>
                        <?php endif; ?>

                        <?php echo $mesaj; ?>
                    </div>

                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Ad</label>
                                <input type="text" name="ad" class="form-control form-control-volentra" value="<?php echo htmlspecialchars($form_ad); ?>" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Soyad</label>
                                <input type="text" name="soyad" class="form-control form-control-volentra" value="<?php echo htmlspecialchars($form_soyad); ?>" required />
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">E-posta</label>
                                <input type="email" name="mail" class="form-control form-control-volentra" value="<?php echo htmlspecialchars($oturum_mail); ?>" required />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Yaş</label>
                                <input type="number" name="yas" class="form-control form-control-volentra" value="<?php echo htmlspecialchars($form_yas); ?>" required />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Cinsiyet</label>
                                <select name="cinsiyet" class="form-select form-select-volentra" required>
                                    <option value="Erkek" <?php echo ($form_cinsiyet == 'Erkek') ? 'selected' : ''; ?>>Erkek</option>
                                    <option value="Kadın" <?php echo ($form_cinsiyet == 'Kadın') ? 'selected' : ''; ?>>Kadın</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Şehir</label>
                                <input type="text" name="sehir" class="form-control form-control-volentra" value="<?php echo htmlspecialchars($form_sehir); ?>" required />
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold"><?php echo $esnek_etiket; ?></label>

                                <?php if ($yetki === 'volunteer'): ?>
                                    <select name="esnek_alan" class="form-select form-select-volentra" required>
                                        <option value="Lise" <?php echo ($form_esnek == 'Lise') ? 'selected' : ''; ?>>Lise</option>
                                        <option value="Önlisans" <?php echo ($form_esnek == 'Önlisans') ? 'selected' : ''; ?>>Ön Lisans</option>
                                        <option value="Lisans" <?php echo ($form_esnek == 'Lisans') ? 'selected' : ''; ?>>Lisans </option>
                                        <option value="Doktora" <?php echo ($form_esnek == 'Doktora') ? 'selected' : ''; ?>>Doktora</option>
                                    </select>
                                <?php else: ?>
                                    <input type="text" name="esnek_alan" class="form-control form-control-volentra" value="<?php echo htmlspecialchars($form_esnek); ?>" placeholder="Örn: Kurucu, Proje Sorumlusu" required />
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Şifre</label>
                                <div class="position-relative d-flex align-items-center">
                                    <input type="password" id="sifreInput" name="sifre" class="form-control form-control-volentra w-100" value="<?php echo htmlspecialchars($mevcut_sifre); ?>" required style="padding-right: 50px;" />

                                    <button type="button" id="sifreGosterButonu" style="position: absolute; right: 8px; background: rgba(0,0,0,0.03); border: none; width: 35px; height: 35px; border-radius: 50%; color: #6c757d; z-index: 999; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                        <i class="ti ti-eye fa-solid fa-eye" id="gozIkonu" style="font-size: 1.2rem;"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-volentra w-100 py-2 shadow-sm rounded-pill">
                                    Bilgileri Kaydet
                                </button>
                            </div>
                        </div>
                    </form>
                    <div class="text-center mt-4">
                        <a href="index.php" class="text-muted small text-decoration-none">← Anasayfaya Dön</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-ebony text-white mt-auto py-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div class="fw-semibold">Volentra &copy; 2026</div>
                <div class="text-white-50">Gönüllülük ve sosyal yardımlaşma platformu. İletişim için info@volentra.online</div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const buton = document.getElementById('sifreGosterButonu');
            const input = document.getElementById('sifreInput');
            const ikon = document.getElementById('gozIkonu');

            if (buton && input && ikon) {
                buton.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (input.type === 'password') {
                        input.type = 'text';
                        ikon.className = 'ti ti-eye-off fa-solid fa-eye-slash';
                    } else {
                        input.type = 'password';
                        ikon.className = 'ti ti-eye fa-solid fa-eye';
                    }
                });
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
