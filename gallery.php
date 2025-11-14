<?php require __DIR__ . '/i18n.php'; ?>
<!DOCTYPE HTML>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="вила, къща за гости, ваканция, природа, почивка, туризъм, нощувки, семейна почивка, планина, къща под наем">
    <meta name="description" content="Вила Приказна – Вашата почивка сред природата.">
    <title><?= t('nav.gallery') ?> — <?= t('site.title') ?></title>
    <link rel="stylesheet" href="header&footer.css">
    <link rel="stylesheet" href="styles.css">
    <!-- Връзка с Google Fonts за по-стилен шрифт -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400&family=Great+Vibes&family=Dancing+Script:wght@400;700&family=Noto+Sans:wght@400;700&display=swap" rel="stylesheet">
    <style>
         main h1 {
            padding: 20px;
            font-family: 'Great Vibes', cursive;
            font-size: 3em;
            color: #451b06;
            text-align: center;
            margin: 0;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .gallery img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .gallery img:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
       
    </style>
</head>

<body>
    <!-- Навигационна лента -->
    <header>
        <nav>
            <ul>
                <li class="lang-switch">
                    <a href="<?= url(null, ['lang' => 'bg']) ?>">BG</a> |
                    <a href="<?= url(null, ['lang' => 'en']) ?>">EN</a>
                </li>
                <li><a href="https://www.google.com/maps/place/%D0%92%D0%B8%D0%BB%D0%B0+%D0%9F%D1%80%D0%B8%D0%BA%D0%B0%D0%B7%D0%BD%D0%B0/@42.8815172,26.4292537,17z/data=!3m1!4b1!4m6!3m5!1s0x40a8a7da0b09ea25:0xac0d41e9c83d163b!8m2!3d42.8815133!4d26.4318286!16s%2Fg%2F11kryg_rx0?entry=ttu&g_ep=EgoyMDI0MTEyNC4xIKXMDSoASAFQAw%3D%3D" target="_blank">📍</a></li>
                <li><a href="<?= url('vila_prikazna.php') ?>"><?= t('nav.home') ?></a></li>
                <li><a href="udobstva.php"><?= t('nav.amenities') ?></a></li>
                <li><a href="<?= url('gallery.php') ?>"><?= t('nav.gallery') ?></a></li>
            </ul>
        </nav>

         <h1><?= t('site.title') ?></h1>
         <p><?= t('hero.subtitle') ?></p>
        
    </header>
    <main>
        <h1><?= t('nav.gallery') ?></h1>
        <div class="gallery">
            <img src="1.jpg" alt="Снимка 1">
            <img src="2.jpg" alt="Снимка 2">
            <img src="3.jpg" alt="Снимка 3">
            <img src="4.jpg" alt="Снимка 4">
            <img src="5.jpg" alt="Снимка 5">
            <img src="6.jpg" alt="Снимка 6">
            <img src="7.jpg" alt="Снимка 7">
            <img src="8.jpg" alt="Снимка 8">
            <img src="9.jpg" alt="Снимка 9">
            <img src="10.jpg" alt="Снимка 10">
            <img src="11.jpg" alt="Снимка 11">
            <img src="12.jpg" alt="Снимка 12">
            <img src="13.jpg" alt="Снимка 13">
            <img src="14.jpg" alt="Снимка 14">
            <img src="15.jpg" alt="Снимка 15">
            <img src="17.jpg" alt="Снимка 17">
            <img src="18.jpg" alt="Снимка 18">
            <img src="19.jpg" alt="Снимка 19">
            <img src="20.jpg" alt="Снимка 20">
            <img src="21.jpg" alt="Снимка 21">
            <img src="24.jpg" alt="Снимка 24">
            <img src="26.jpg" alt="Снимка 26">
            <img src="image1.jpg" alt="Снимка 28">
            <img src="image2.jpg" alt="Снимка 29">
            <img src="image3.jpg" alt="Снимка 30">
            <img src="16.jpg" alt="Снимка 16">
            <img src="27.jpg" alt="Снимка 27">
            <img src="22.jpg" alt="Снимка 22">
            <img src="25.jpg" alt="Снимка 25">
        </div>
        
         
        
    </main>
     <footer>
        <h4><?= t('footer.invite') ?></h4>
        <p>© <?= date('Y') ?> <?= t('site.title') ?>. <?= t('footer.rights') ?></p>
    </footer>
    <script src="script.js"></script>
</body>
</html>