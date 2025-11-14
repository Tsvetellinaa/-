<?php require __DIR__ . '/i18n.php'; ?>
<!DOCTYPE HTML>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="вила, къща за гости, ваканция, природа, почивка, туризъм, нощувки, семейна почивка, планина, къща под наем">
  <meta name="description" content="Вила Приказна – Вашата почивка сред природата.">
  <title><?= t('nav.amenities') ?> — <?= t('site.title') ?></title>

  <link rel="stylesheet" href="header&footer.css">
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400&family=Great+Vibes&family=Dancing+Script:wght@400;700&family=Noto+Sans:wght@400;700&display=swap" rel="stylesheet">

  <style>
    section {
      background-color: rgba(255,255,255,0.909);
      padding:10px; border-radius:15px; margin:20px auto; max-width:700px; margin-top:20px;
      box-shadow:0 4px 8px rgba(0,0,0,0.1);
    }
    h2 {
      color:#FF8C00; margin-bottom:10px;
      font-family:'Great Vibes', cursive; font-size:2.5em;
    }
    h3 {
      color:#FF8C00; margin-bottom:10px;
      font-family:'Great Vibes', cursive; font-size:2.0em;
    }
    h5, .list {
      margin-bottom:10px; line-height:1.6;
      font-family:'Noto Sans', sans-serif; font-size:1.1em; color:#905122;
    }
    .list { display:flex; flex-direction:column; gap:10px; }
    .list-item { display:flex; align-items:center; gap:10px; }
    .list-item::before { content:'✔'; color:#FF8C00; font-weight:bold; }
  </style>
</head>

<body>


  <!-- Навигация -->
  <header>
    <nav>
      <ul>
        <li class="lang-switch">
            <a href="<?= url(null, ['lang' => 'bg']) ?>">BG</a> |
            <a href="<?= url(null, ['lang' => 'en']) ?>">EN</a>
        </li>
        <li><a href="https://www.google.com/maps/place/%D0%92%D0%B8%D0%BB%D0%B0+%D0%9F%D1%80%D0%B8%D0%BA%D0%B0%D0%B7%D0%BD%D0%B0/@42.8815172,26.4292537,17z" target="_blank">📍</a></li>
        <li><a href="<?= url('vila_prikazna.php') ?>"><?= t('nav.home') ?></a></li>
        <li><a href="<?= url('udobstva.php') ?>"><?= t('nav.amenities') ?></a></li>
        <li><a href="<?= url('gallery.php') ?>"><?= t('nav.gallery') ?></a></li>
      </ul>
    </nav>
    <h1><?= t('site.title') ?></h1>
    <p><?= t('hero.subtitle') ?></p>
  </header>

  <main>
    <section>
      <h2><?= t('amen.villa_has') ?></h2>

      <h3><?= t('amen.two_bedrooms') ?></h3>
      <div class="list">
        <div class="list-item"><?= t('amen.bath.boiler') ?></div>
        <div class="list-item"><?= t('amen.bath.bath_heater') ?></div>
        <div class="list-item"><?= t('amen.bath.hairdryer') ?></div>
      </div>

      <h3><?= t('amen.bedroom.furnishings') ?></h3>
      <div class="list">
        <div class="list-item"><?= t('amen.bedroom.large_bed') ?></div>
        <div class="list-item"><?= t('amen.bedroom.bunk_bed') ?></div>
        <div class="list-item"><?= t('amen.bedroom.wardrobe_safe') ?></div>
        <div class="list-item"><?= t('amen.bedroom.smart_tv') ?></div>
        <div class="list-item"><?= t('amen.bedroom.towels') ?></div>
        <div class="list-item"><?= t('amen.bedroom.drying_iron') ?></div>
        <div class="list-item"><?= t('amen.bedroom.radiator') ?></div>
        <div class="list-item"><?= t('amen.bedroom.outlet_each_bed') ?></div>
      </div>

      <h5><strong><?= t('amen.capacity.room', ['{n}' => '5']) ?></strong></h5>
      <h5><strong><?= t('amen.capacity.villa', ['{n}' => '10']) ?></strong></h5>

      <h3><?= t('amen.for_kids') ?></h3>
      <div class="list">
        <div class="list-item"><?= t('amen.kids.baby_crib') ?></div>
        <div class="list-item"><?= t('amen.kids.folding_playpen') ?></div>
        <div class="list-item"><?= t('amen.kids.high_chair') ?></div>
        <div class="list-item"><?= t('amen.kids.blender') ?></div>
        <div class="list-item"><?= t('amen.kids.wc_protector') ?></div>
        <div class="list-item"><?= t('amen.kids.baby_monitor') ?></div>
        <div class="list-item"><?= t('amen.kids.humidifier') ?></div>
        <div class="list-item"><?= t('amen.kids.fireplace_guard') ?></div>
        <div class="list-item"><?= t('amen.kids.garden_swing') ?></div>
      </div>

      <h3><?= t('amen.also_offer') ?></h3>
      <div class="list">
        <div class="list-item"><?= t('amen.other.parking') ?></div>
        <div class="list-item"><?= t('amen.other.free_wifi') ?></div>
        <div class="list-item"><?= t('amen.other.outdoor_bbq') ?></div>
        <div class="list-item"><?= t('amen.other.fire_pit') ?></div>
        <div class="list-item"><?= t('amen.other.veranda') ?></div>
        <div class="list-item"><?= t('amen.other.umbrellas_loungers') ?></div>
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
