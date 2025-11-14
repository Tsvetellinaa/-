<?php require_once __DIR__ . '/i18n.php'; ?>

<?php
session_start();
$ok = $_SESSION['flash_success'] ?? null;
$err = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>

<?php
require_once __DIR__ . '/i18n.php';

$__reserved = $_GET['reserved'] ?? null;
$__rid      = isset($_GET['rid']) ? (int)$_GET['rid'] : null;
$__payment  = $_GET['payment'] ?? null;
?>


<!DOCTYPE HTML> 
<html lang="<?= htmlspecialchars($lang) ?>"> 
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <meta name="keywords" content="вила, къща за гости, ваканция, природа, почивка, туризъм, нощувки, семейна почивка, планина, къща под наем">
    <meta name="description" content="Вила Приказна – Вашата почивка сред природата."> 
    <title><?= t('site.title') ?></title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="header&footer.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400&family=Great+Vibes&family=Dancing+Script:wght@400;700&family=Noto+Sans:wght@400;700&display=swap" rel="stylesheet">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body>

<?php if ($__reserved === '1' && $__rid): ?>
  <div class="notice-fixed"
    role="alert"
    style="
      position:fixed; top:12px; left:50%; transform:translateX(-50%);
      background:#e6ffed; border:1px solid #b7f5c5; color:#135b2f;
      padding:10px 14px; border-radius:10px; box-shadow:0 8px 20px rgba(0,0,0,.15);
      display:flex; gap:12px; align-items:center; z-index:999999; max-width:90%;
      font-family: Arial, sans-serif; font-size:14px;">
    <span>✅ <?= t('alert.reservation') ?></span>
    <a href="payments.php?reservation=<?= $__rid ?>&lang=<?= htmlspecialchars($lang) ?>"
       style="background:#0d6efd;color:#fff;text-decoration:none;padding:8px 12px;border-radius:8px;">
       <?= t('btn.to_payment') ?>
    </a>
    <button type="button" onclick="this.parentElement.remove()"
            style="background:transparent;border:0;font-size:18px;line-height:1;cursor:pointer;opacity:.6">✕</button>
  </div>
<?php endif; ?>

<?php if ($__payment === 'success') : ?>
  <div class="notice-fixed" role="alert"
       style="position:fixed; top:12px; left:50%; transform:translateX(-50%);
              background:#e6ffed; border:1px solid #b7f5c5; color:#135b2f;
              padding:10px 14px; border-radius:10px;
              box-shadow:0 8px 20px rgba(0,0,0,.15);
              display:flex; gap:12px; align-items:center; z-index:9999; max-width:90%;">
    <span><?= t('alert.paid') ?></span>
    <button type="button"
            onclick="this.parentElement.remove()"
            style="background:transparent; border:0; font-size:18px; line-height:1; cursor:pointer; opacity:.6">
      ✕
    </button>
  </div>
<?php endif; ?>

    <!-- Навигационна лента-->
    <header>
        <nav>
            <ul><li class="lang-switch">
                <a href="<?= url(null, ['lang' => 'bg']) ?>">BG</a> |
                <a href="<?= url(null, ['lang' => 'en']) ?>">EN</a>
                </li>
                <li><a href="https://www.google.com/maps/place/%D0%92%D0%B8%D0%BB%D0%B0+%D0%9F%D1%80%D0%B8%D0%BA%D0%B0%D0%B7%D0%BD%D0%B0/@42.8815172,26.4292537,17z/data=!3m1!4b1!4m6!3m5!1s0x40a8a7da0b09ea25:0xac0d41e9c83d163b!8m2!3d42.8815133!4d26.4318286!16s%2Fg%2F11kryg_rx0?entry=ttu&g_ep=EgoyMDI0MTEyNC4xIKXMDSoASAFQAw%3D%3D" target="_blank">📍</a></li>
                <li><a href="<?= url('vila_prikazna.php') ?>"><?= t('nav.home') ?></a></li>
                <li><a href="<?= url('udobstva.php') ?>"><?= t('nav.amenities') ?></a></li>
                <li><a href="<?= url('gallery.php') ?>"><?= t('nav.gallery') ?></a></li>
            </ul>
        </nav>
        <h1><?= t('site.title') ?></h1>
        <p><?= t('hero.subtitle') ?></p>
        
    </header>
 
    <main>
    <div class="slideshow-container"> 
        <div class="slide fade">
            <img src="image1.jpg" alt="Снимка 1" class="slide-img">
        </div>
        <div class="slide fade">
            <img src="image2.jpg" alt="Снимка 2" class="slide-img">
        </div>
        <div class="slide fade">
            <img src="image3.jpg" alt="Снимка 3" class="slide-img">
        </div>
    </div>
   

    <article class="promo">
         <h2><?= t('promo.contacts') ?></h2>
         <h4><?= t('promo.fill') ?></h4>
    </article>
    <form method="post" action="<?= url('reservation.php') ?>">
        <label><?= t('form.name') ?></label>
        <input type="text" name="name" placeholder="<?= t('ph.name') ?>" required>

        <label><?= t('form.lastname') ?></label>
        <input type="text" name="lastname" placeholder="<?= t('ph.lastname') ?>" required>

        <label><?= t('form.email') ?></label>
        <input type="text" name="email" placeholder="<?= t('ph.email') ?>" required>

        <label><?= t('form.phone') ?></label>
        <input type="text" name="tel_number" placeholder="<?= t('ph.phone') ?>" required>

        <label><?= t('form.checkin') ?></label>
        <input type="text" id="check_in" name="check_in" required>

        <label><?= t('form.checkout') ?></label>
        <input type="text" id="check_out" name="check_out" required>

        <button type="submit"><?= t('form.submit') ?></button>
</form>

    <section class="text-with-image">
  <img
    src="<?= t('hero.image') ?>"
    alt="<?= t('hero.image.alt') ?>"
    class="left-image"
  >
  <div class="right-text">
    <p><?= nl2br(htmlspecialchars(t('hero.blurb'), ENT_QUOTES, 'UTF-8')) ?></p>
  </div>
</section>

</main>

    <footer>
        <h4><?= t('footer.invite') ?></h4>
        <p>© <?= date('Y') ?> <?= t('site.title') ?>. <?= t('footer.rights') ?></p>
    </footer>

    <script src="script.js"></script>

</body>
</html>
