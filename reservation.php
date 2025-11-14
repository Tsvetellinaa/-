<?php require_once __DIR__ . '/i18n.php'; ?>
<?php

session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "potrebiteli";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    $_SESSION['flash_error'] = "Грешка при свързване към базата.";
    header("Location: vila_prikazna.php");
    exit;
}

/*Помощна функция*/
function validate_input($data) {
    if ($data === null) return null;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/*Основна логика*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name      = validate_input($_POST["name"]       ?? null);
    $lastname  = validate_input($_POST["lastname"]   ?? null);
    $email     = validate_input($_POST["email"]      ?? null);
    $telnumber = validate_input($_POST["tel_number"] ?? null);
    $checkin   = validate_input($_POST["check_in"]   ?? null);
    $checkout  = validate_input($_POST["check_out"]  ?? null);

    if ($name && $lastname && $email && $telnumber && $checkin && $checkout) {

        // 1) Търсим клиент по имейл (взимаме и име/фамилия/телефон)
        $checkClient = $conn->prepare("SELECT id, name, lastname, tel_number FROM clients WHERE email = ?");
        $checkClient->bind_param("s", $email);
        $checkClient->execute();
        $checkClient->bind_result($client_id_db, $name_db, $lastname_db, $tel_db);
        $clientExists = $checkClient->fetch();
        $checkClient->close();

        if (!$clientExists) {
            // 2) Ако няма - създаваме нов клиент
            $insertClient = $conn->prepare("INSERT INTO clients (name, lastname, email, tel_number) VALUES (?, ?, ?, ?)");
            $insertClient->bind_param("ssss", $name, $lastname, $email, $telnumber);
            if (!$insertClient->execute()) {
                $_SESSION['flash_error'] = "Грешка при запис на клиент: " . $insertClient->error;
                $insertClient->close();
                $conn->close();
                header("Location: vila_prikazna.php");
                exit;
            }
            $client_id = $insertClient->insert_id;
            $insertClient->close();

        } else {
            // 2b) Клиентът съществува – използваме неговото id
            $client_id = $client_id_db;

            // Ако име и фамилия съвпадат (без значение малки/главни), проверяваме телефона
            $sameName = (strcasecmp($name_db, $name) === 0);
            $sameLast = (strcasecmp($lastname_db, $lastname) === 0);

            if ($sameName && $sameLast) {
                // Нормализиране за сравнение (махаме всичко различно от цифри)
                $newTelDigits = preg_replace('/\D+/', '', (string)$telnumber);
                $oldTelDigits = preg_replace('/\D+/', '', (string)$tel_db);

                if (!empty($newTelDigits) && $newTelDigits !== $oldTelDigits) {
                    $updateTel = $conn->prepare("UPDATE clients SET tel_number = ? WHERE id = ?");
                    $updateTel->bind_param("si", $telnumber, $client_id);
                    if (!$updateTel->execute()) {
                        $_SESSION['flash_error'] = "Грешка при актуализация на телефон: " . $updateTel->error;
                        $updateTel->close();
                        $conn->close();
                        header("Location: vila_prikazna.php");
                        exit;
                    }
                    $updateTel->close();
                }
            }
        }

        // 3) Създаваме резервация
        $stmt = $conn->prepare("INSERT INTO reservations (id_client, check_in, check_out) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $client_id, $checkin, $checkout);

        if ($stmt->execute()) {
            $reservation_id = $stmt->insert_id;

            $_SESSION['last_reservation'] = [
                'name'      => $name,
                'lastname'  => $lastname,
                'email'     => $email,
                'tel'       => $telnumber,
                'check_in'  => $checkin,
                'check_out' => $checkout,
                'id'        => $reservation_id,
            ];

            $_SESSION['flash_success'] = "Успешно направихте вашата резервация. Ако искате 10% отстъпка, натиснете бутона „Към плащане“.";
            $stmt->close();
            $conn->close();

            header("Location: vila_prikazna.php?reserved=1&rid=" . $reservation_id);
            exit;
        } else {
            $_SESSION['flash_error'] = "Грешка при запис на резервация: " . $stmt->error;
            $stmt->close();
            $conn->close();
            header("Location: vila_prikazna.php");
            exit;
        }

    } else {
        $_SESSION['flash_error'] = "Моля, попълнете всички полета!";
        $conn->close();
        header("Location: vila_prikazna.php");
        exit;
    }

} else {
    // Ако някой отвори директно файла
    header("Location: vila_prikazna.php");
    exit;
}
