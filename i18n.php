<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$ALLOWED = ['bg', 'en'];
$lang = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'bg');
if (!in_array($lang, $ALLOWED, true)) $lang = 'bg';
$_SESSION['lang'] = $lang;

// Речници
$TR = [
  'bg' => [
    'site.title' => 'Вила Приказна',
    'nav.home' => 'Начало',
    'nav.amenities' => 'Удобства',
    'nav.gallery' => 'Галерия',

    'hero.subtitle' => 'Подарете си вашата заслужена почивка сред природа',

    'promo.contacts' => 'Контакти: 0887385581 / vila_prikazna@abv.bg',
    'promo.fill' => 'Попълнете данните си, за да продължите:',

    'form.name' => 'Име:',
    'form.lastname' => 'Фамилия:',
    'form.email' => 'Имейл:',
    'form.phone' => 'Телефонен номер:',
    'form.checkin' => 'Дата на настаняване:',
    'form.checkout' => 'Дата на освобождаване:',
    'form.submit' => 'Провери наличност',

    'ph.name' => 'Вашето име',
    'ph.lastname' => 'Вашата фамилия',
    'ph.email' => 'example@mail.com',
    'ph.phone' => '0887645966',

    'amen.villa_has' => 'Вилата разполага с:',
    'amen.two_bedrooms' => 'Две самостоятелни спални, всяка с отделна баня:',
    'amen.bath.boiler' => 'Бойлер',
    'amen.bath.bath_heater' => 'Печка за баня',
    'amen.bath.hairdryer' => 'Сешоар',

    'amen.bedroom.furnishings' => 'Всяка спалня е обзаведена с:',
    'amen.bedroom.large_bed' => 'Голямо легло 180/200 с ортопедичен матрак',
    'amen.bedroom.bunk_bed' => 'Двуетажно легло с долно ниво за двама',
    'amen.bedroom.wardrobe_safe' => 'Гардероб с каса',
    'amen.bedroom.smart_tv' => 'Smart телевизор с включен пакет сателитна телевизия',
    'amen.bedroom.towels' => 'Пълен комплект хавлии за всеки гост',
    'amen.bedroom.drying_iron' => 'Сушилник за дрехи и ютия',
    'amen.bedroom.radiator' => 'Радиатор',
    'amen.bedroom.outlet_each_bed' => 'Контакт до всяко легло',

    'amen.capacity.room' => 'Капацитет на една спалня: {n} души',
    'amen.capacity.villa' => 'Капацитет на цялата вила: {n} души',

    'amen.for_kids' => 'За най-малките ни гости предлагаме:',
    'amen.kids.baby_crib' => 'Бебешко легло/люлка',
    'amen.kids.folding_playpen' => 'Сгъваема кошара с две нива',
    'amen.kids.high_chair' => 'Столче за хранене',
    'amen.kids.blender' => 'Пасатор',
    'amen.kids.wc_protector' => 'Протектор за WC',
    'amen.kids.baby_monitor' => 'Бебефон',
    'amen.kids.humidifier' => 'Овлажнител за въздух',
    'amen.kids.fireplace_guard' => 'Предпазна решетка за камина',
    'amen.kids.garden_swing' => 'Детска люлка за градина',

    'amen.also_offer' => 'Предлагаме още:',
    'amen.other.parking' => 'Паркинг',
    'amen.other.free_wifi' => 'Безплатен WiFi',
    'amen.other.outdoor_bbq' => 'Барбекю на открито',
    'amen.other.fire_pit' => 'Обособено място с огън на открито',
    'amen.other.veranda' => 'Слънчева веранда с маса, пейки, контакти, стерео уредба',
    'amen.other.umbrellas_loungers' => 'За лятото предлагаме два големи чадъра с шезлонги и масички',

    'alert.reservation' => '✅ Успешно направихте вашата резервация. Ако искате 10% отстъпка, натиснете бутона:',
    'alert.paid' => '✅ Успешно платихте.',
    'btn.to_payment' => 'Към плащане',

    // PayPal
    'paypal.item.deposit' => 'Капаро за резервация',
    'payment.page_title'   => 'Плащане № {n}',
    'payment.title'       => 'Плащане за резервация № {n}',
    'payment.original'     => 'Оригинална цена:',
    'payment.nights_x'     => '({n} нощувки × {p} BGN)',
    'payment.discount'     => 'Отстъпка: {p}%',
    'payment.amount_due'   => 'Дължима сума ({percent}%): {val} {cur} (~ {eur} EUR)',

    'hero.image'     => 'akrostih.png',
    'hero.image.alt' => 'Снимка с акростих',
    'hero.blurb'     => 'Потопете се в уют и спокойствие в източната част на Стара планина,
в живописната котловина на гр. Котел. 
Вила "Приказна" предлага комфорт и всички удобства за пълноценна почивка сред природата,
подходяща за семейства с деца и бебета. Насладете се на тишина, свеж въздух и пълен релакс.',
      
    'footer.invite' => 'Заповядайте във Вила Приказна – вашето кътче спокойствие и уют в планината.',
    'footer.rights' => 'Всички права запазени.'

  ],
  'en' => [
    'site.title' => 'Vila Prikazna',
    'nav.home' => 'Home',
    'nav.amenities' => 'Amenities',
    'nav.gallery' => 'Gallery',

    'hero.subtitle' => 'Treat yourself to a well-deserved nature getaway',

    'promo.contacts' => 'Contacts: +359 887 385 581 / vila_prikazna@abv.bg',
    'promo.fill' => 'Fill in your details to continue:',

    'form.name' => 'First name:',
    'form.lastname' => 'Last name:',
    'form.email' => 'Email:',
    'form.phone' => 'Phone number:',
    'form.checkin' => 'Check-in date:',
    'form.checkout' => 'Check-out date:',
    'form.submit' => 'Check availability',

    'ph.name' => 'Your first name',
    'ph.lastname' => 'Your last name',
    'ph.email' => 'example@mail.com',
    'ph.phone' => '0887645966',

    'amen.villa_has' => 'The villa offers:',
    'amen.two_bedrooms' => 'Two private bedrooms, each with its own bathroom:',
    'amen.bath.boiler' => 'Boiler',
    'amen.bath.bath_heater' => 'Bathroom heater',
    'amen.bath.hairdryer' => 'Hairdryer',

    'amen.bedroom.furnishings' => 'Each bedroom is equipped with:',
    'amen.bedroom.large_bed' => 'King bed 180/200 with orthopedic mattress',
    'amen.bedroom.bunk_bed' => 'Bunk bed with a lower double level',
    'amen.bedroom.wardrobe_safe' => 'Wardrobe with safe',
    'amen.bedroom.smart_tv' => 'Smart TV with satellite package',
    'amen.bedroom.towels' => 'Full set of towels for each guest',
    'amen.bedroom.drying_iron' => 'Drying rack and iron',
    'amen.bedroom.radiator' => 'Radiator',
    'amen.bedroom.outlet_each_bed' => 'Power outlet by each bed',

    'amen.capacity.room' => 'Capacity per bedroom: {n} guests',
    'amen.capacity.villa' => 'Total villa capacity: {n} guests',

    'amen.for_kids' => 'For our little guests we offer:',
    'amen.kids.baby_crib' => 'Baby crib / cradle',
    'amen.kids.folding_playpen' => 'Folding playpen (two levels)',
    'amen.kids.high_chair' => 'High chair',
    'amen.kids.blender' => 'Blender',
    'amen.kids.wc_protector' => 'WC protector',
    'amen.kids.baby_monitor' => 'Baby monitor',
    'amen.kids.humidifier' => 'Humidifier',
    'amen.kids.fireplace_guard' => 'Fireplace safety guard',
    'amen.kids.garden_swing' => 'Garden swing for kids',

    'amen.also_offer' => 'We also offer:',
    'amen.other.parking' => 'Parking',
    'amen.other.free_wifi' => 'Free WiFi',
    'amen.other.outdoor_bbq' => 'Outdoor BBQ',
    'amen.other.fire_pit' => 'Fire pit area',
    'amen.other.veranda' => 'Sunny veranda with table, benches, outlets, stereo',
    'amen.other.umbrellas_loungers' => 'In summer: two large umbrellas with loungers and side tables',

    'alert.reservation' => '✅ Your reservation was successful. If you want 10% off, click the button:',
    'alert.paid' => '✅ Payment successful.',
    'btn.to_payment' => 'Proceed to payment',

    // PayPal
    'paypal.item.deposit' => 'Reservation deposit',

    'payment.page_title'   => 'Payment # {n}',
    'payment.title'        => 'Payment for reservation # {n}',
    'payment.original'     => 'Original price:',
    'payment.nights_x'     => '({n} night(s) × {p} BGN)',
    'payment.discount'     => 'Discount: {p}%',
    'payment.amount_due'   => 'Amount due ({percent}%): {val} {cur} (~ {eur} EUR)',

    'hero.image'     => 'akrostih_en.png',
    'hero.image.alt' => 'Acrostic picture',
    'hero.blurb'     => 'Immerse yourself in comfort and calm in the eastern Balkan Mountains,
in the picturesque basin of Kotel. 
Vila "Prikazna" offers comfort and all amenities for a fulfilling nature retreat,
suitable for families with children and babies. Enjoy peace, fresh air, and full relaxation.',

    'footer.invite' => 'Welcome to Vila Prikazna — your cozy haven in the mountains.',
    'footer.rights' => 'All rights reserved.',

  ],
];

// Хелпъри
function t(string $key, array $repl = []): string {
  global $TR, $lang;
  $text = $TR[$lang][$key] ?? $key;
  return $repl ? strtr($text, $repl) : $text;
}
// Прави URL, като пази текущите параметри + lang и добавя/заменя подадените
function url(?string $path = null, array $params = []): string {
  global $lang;
  $base = $_GET;
  $base['lang'] = $lang;
  foreach ($params as $k => $v) {
    if ($v === null) unset($base[$k]); else $base[$k] = $v;
  }
  $query = http_build_query($base);
  if ($path === null) {
    $path = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
  }
  return $path . ($query ? ('?' . $query) : '');
}

//PayPal locale helpers 
function paypal_locale_js(): string {
  // За <script src="...&locale=xx_XX"> (JS SDK)
  global $lang;
  return ($lang === 'bg') ? 'bg_BG' : 'en_US';
}
function paypal_locale_api(): string {
  // За REST/Orders application_context.locale (използва тире)
  global $lang;
  return ($lang === 'bg') ? 'bg-BG' : 'en-US';
}
function paypal_lc(): string {
  global $lang;
  return ($lang === 'bg') ? 'BG' : 'US';
}

