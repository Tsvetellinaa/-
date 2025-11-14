<?php
header('Content-Type: application/json');

// Настройки за връзка
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "potrebiteli";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["error" => "DB connection failed"]);
    exit;
}




// Взимаме всички резервирани интервали
$sql = "SELECT check_in, check_out FROM reservations";
$result = $conn->query($sql);

$bookedDates = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $checkin = new DateTime($row['check_in']);
        $checkout = new DateTime($row['check_out']);

        // Генерираме всички дати между checkin и checkout
        while ($checkin <= $checkout) {
            $bookedDates[] = $checkin->format('Y-m-d');
            $checkin->modify('+1 day');
        }
    }
}

echo json_encode($bookedDates);
$conn->close();

?>
