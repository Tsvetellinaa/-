<?php require_once __DIR__ . '/i18n.php'; ?>


<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "potrebiteli";

$currency       = "EUR";   
$BGN_TO_EUR = 1.95583; //фиксиран курс 

$discount       = 0.10;    // 10% отстъпка => плащаме 90%
$nightRateBGN   = 200.00;  // цена на нощувка в лева

// Ако идва AJAX запис (след успешно плащане)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'save') {
    header('Content-Type: application/json; charset=utf-8');

    $json = json_decode(file_get_contents('php://input'), true);
    $reservationId = (int)($json['reservation_id'] ?? 0);
    $money         = (float)($json['money'] ?? 0);
    $payed         = (int)($json['payed'] ?? 0);

    if ($reservationId <= 0 || $money <= 0) {
        echo json_encode(['ok' => false, 'error' => 'Invalid input']);
        exit;
    }

    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8");
    if ($conn->connect_error) {
        echo json_encode(['ok' => false, 'error' => $conn->connect_error]);
        exit;
    }

    // Запис в payments
    $stmt = $conn->prepare("INSERT INTO payments (id_reservation, money, payed) VALUES (?, ?, ?)");
    $stmt->bind_param("idi", $reservationId, $money, $payed);
    $ok = $stmt->execute();

    echo json_encode($ok ? ['ok'=>true,'payment_id'=>$stmt->insert_id]
                         : ['ok'=>false,'error'=>$stmt->error]);

    $stmt->close();
    $conn->close();
    exit;
}

// Страница за плащане 
$reservationId = isset($_GET['reservation']) ? (int)$_GET['reservation'] : 0;
if ($reservationId <= 0) {
    die("Липсва валидно reservation id (pay.php?reservation=123).");
}

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");
if ($conn->connect_error) {
    die("Грешка при връзка: " . $conn->connect_error);
}

// Вземаме money_total + датите
$stmt = $conn->prepare("SELECT money_total, check_in, check_out FROM reservations WHERE id = ?");
$stmt->bind_param("i", $reservationId);
$stmt->execute();
$stmt->bind_result($moneyTotal, $checkIn, $checkOut);
if (!$stmt->fetch()) {
    $stmt->close(); $conn->close();
    die("Не е намерена резервация с id={$reservationId}");
}
$stmt->close();

// Ако money_total липсва изчисляваме автоматично: нощувки * 200 лв.
if ($moneyTotal === null || (float)$moneyTotal <= 0) {
    if (!$checkIn || !$checkOut) {
        $conn->close();
        die("Няма валидни дати (check_in / check_out), за да изчислим цената.");
    }
    $d1 = new DateTime($checkIn);
    $d2 = new DateTime($checkOut);
    $nights = $d1->diff($d2)->days;
    if ($nights <= 0) { $nights = 1; } // safety

    $moneyTotal = $nights * $nightRateBGN;

    // Записваме обратно в reservations.money_total
    $upd = $conn->prepare("UPDATE reservations SET money_total = ? WHERE id = ?");
    $upd->bind_param("di", $moneyTotal, $reservationId);
    $upd->execute();
    $upd->close();
} else {
    // Ако вече има стойност, пресмятаме броя нощувки само за инфо
    $nights = null;
    if ($checkIn && $checkOut) {
        $d1 = new DateTime($checkIn);
        $d2 = new DateTime($checkOut);
        $nights = $d1->diff($d2)->days;
    }
}

$conn->close();


// Валутни настройки
$currencyPayPal      = "EUR";     // към PayPal
$displayCurrencyBGN  = "BGN";     // за екрана и за БД
$BGN_TO_EUR          = 1.95583;

//суми
$amountToPayBGN   = $moneyTotal * (1 - $discount);   // 90% в BGN
$amountToPayEUR  = round($amountToPayBGN / $BGN_TO_EUR, 2); // EUR за PayPal

$totalDisplayBGN  = number_format($moneyTotal, 2, '.', '');
$amountDisplayBGN = number_format($amountToPayBGN, 2, '.', '');
$amountDisplayEUR = number_format($amountToPayEUR, 2, '.', '');


$nightsText = $nights !== null
  ? t('payment.nights_x', [
      '{n}'   => (string)$nights,
      '{p}'   => number_format($nightRateBGN, 2, '.', ''),
      '{cur}' => $displayCurrencyBGN
    ])
  : '';

?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
  <meta charset="UTF-8">
  <title><?= t('payment.page_title', ['{n}' => (string)$reservationId]) ?></title>



  <style>
    body { font-family: Arial, sans-serif; background:#f8f9fa; padding:40px; }
    .box { max-width: 520px; margin:auto; background:#fff; padding:28px; border-radius:12px; box-shadow:0 4px 14px rgba(0,0,0,0.1); text-align:center; }
    .meta { font-size:14px; color:#555; margin:6px 0; }
    .amount { font-size:18px; margin:14px 0; }
  </style>
</head>
<body>
  <div class="box">
    <h2><?= t('payment.title', ['{n}' => (string)$reservationId]) ?></h2>

<p class="meta">
  <?= t('payment.original') ?>
  <strong><?= $totalDisplayBGN . ' ' . $displayCurrencyBGN ?></strong>
  <?= $nightsText ? ' ' . htmlspecialchars($nightsText) : '' ?>
</p>

<p class="meta">
  <?= t('payment.discount', ['{p}' => (string)round($discount * 100)]) ?>
</p>

<p class="amount">
  <?= t('payment.amount_due', [
        '{percent}' => (string)round((1 - $discount) * 100), // 90
        '{val}'     => $amountDisplayBGN,
        '{cur}'     => $displayCurrencyBGN,
        '{eur}'     => $amountDisplayEUR
      ]) ?>
</p>

  <div id="paypal-button-container"></div>

<!-- PayPal SDK (долу, за да е зареден преди да извикаме paypal.Buttons) -->
<script src="https://www.paypal.com/sdk/js?client-id=AWd6llttMIgDE_7ZhtfDX2cJ92lajM6hWj6dhzz5asMG0k8grcQt1RfVtHXwYHNaTz869va7VSskQExP&currency=EUR&intent=capture&locale=<?= paypal_locale_js() ?>"></script>


<script>
  // Данни от PHP
  const reservationId       = <?= (int)$reservationId ?>;
  const amountEUR           = "<?= $amountDisplayEUR ?>"; 
  const currencyForPayPal   = "<?= $currencyPayPal ?>";     //EUR
  const LANG                = "<?= htmlspecialchars($lang, ENT_QUOTES) ?>";

  function redirectAfterPay() {
    const params = new URLSearchParams({ payment: 'success', lang: LANG });
    window.location.href = 'vila_prikazna.php?' + params.toString();
  }

  // Изчакай DOM + провери че SDK е зареден и сумата е валидна
  document.addEventListener('DOMContentLoaded', function () {
    if (!window.paypal || !paypal.Buttons) {
      console.error('PayPal SDK not loaded. Check adblockers / client-id / network.');
      alert('PayPal не се зареди. Опитайте Ctrl+F5 или изключете блокери.');
      return;
    }

    if (!amountEUR || isNaN(Number(amountEUR)) || Number(amountEUR) <= 0) {
      console.error('Invalid amountEUR:', amountEUR);
      alert('Сумата за плащане е невалидна.');
      return;
    }

    paypal.Buttons({
      createOrder: (data, actions) => {
        return actions.order.create({
          application_context: {
            locale: "<?= paypal_locale_api() ?>"  // bg-BG / en-US
          },
          purchase_units: [{
            amount: { value: amountEUR, currency_code: currencyForPayPal },
            description: "<?= t('paypal.item.deposit') ?> — #<?= (int)$reservationId ?>"
          }]
        });
      },

      onApprove: (data, actions) => {
        return actions.order.capture().then(() => {
          return fetch('payments.php?action=save', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              reservation_id: reservationId,
              money: "<?= $amountDisplayBGN ?>",
              payed: 1
            })
          })
          .then(r => r.json())
          .then(resp => {
            if (resp.ok) {
              redirectAfterPay();
            } else {
              alert('Платено е, но записът се провали: ' + (resp.error || ''));
              console.error(resp);
            }
          });
        });
      },

      onError: (err) => {
        console.error('PayPal error:', err);
        alert('⚠️ Възникна грешка при плащането (Sandbox).');
      }
    }).render('#paypal-button-container');
  });
</script>


</body>
</html>
