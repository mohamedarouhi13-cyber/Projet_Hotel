<?php
session_start();

$message = "";

require "configue.php";

// id kaytl3 ta f url
if (isset($_GET['id'])) {
    $_SESSION['room_id'] = $_GET['id'];
}

$room_id = $_SESSION['room_id'] ?? null;
$date_debut = $_SESSION['dateD'] ?? date("Y-m-d");
$date_fin = $_SESSION['dateF'] ?? date("Y-m-d", strtotime("+1 day"));

if (!$room_id) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $sql ="SELECT * FROM clients WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':email'=> $email]);
    $client= $stmt->fetch();
    if($client){
        $message="vous avez dèja une reservation avec cet email";
        header("Location:book.php");
        exit();
    }

    if (empty($full_name) || empty($email) || empty($phone)) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Email invalide.";
        header("Location:book.php");
        exit();
    } else {

        $check = $conn->prepare("
            SELECT COUNT(*) 
            FROM reservations 
            WHERE room_id = ? 
            AND date_debut <= ? 
            AND date_fin >= ?
        ");
        $check->execute([$room_id, $date_fin, $date_debut]);

            $stmt1 = $conn->prepare("
                INSERT INTO clients (nom, email, telephone)
                VALUES (?, ?, ?)
            ");
            $stmt1->execute([$full_name, $email, $phone]);

            $client_id = $conn->lastInsertId();

            $stmt2 = $conn->prepare("
                INSERT INTO reservations (client_id, room_id, date_debut, date_fin)
                VALUES (?, ?, ?, ?)
            ");
            $stmt2->execute([$client_id,$room_id,$date_debut,$date_fin]);
            $message="votre reservations est bien faite";
            header('location : index.php');
            exit();
        }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Booking - Sky Hotel</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                        url('photo/sky3.png');
            background-size: cover;
        }

        .booking-card {
            padding: 50px;
            border-radius: 20px;
            border: 3px solid #fff;
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
            width: 100%;
            max-width: 550px;
            color: white;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 15px;
            background: orange;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .message {
            margin-bottom: 15px;
            font-weight: bold;
            color: yellow;
        }
    </style>
</head>
<body>
<?php if(isset($message)){?>
        <script>
            alert(<?= json_encode($message) ?>);
        </script>
    <?php unset($message);
        }
    ?>
<div class="booking-card">
    <h2>Réservation Chambre #<?= htmlspecialchars($room_id) ?></h2>
    <p>Du <?= $date_debut ?> au <?= $date_fin ?></p>

    <form method="POST">
        <input type="text" name="full_name" placeholder="Nom complet" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="tel" name="phone" placeholder="Téléphone" required>
        <button type="submit">Confirmer Booking</button>
    </form>
</div>

</body>
</html>