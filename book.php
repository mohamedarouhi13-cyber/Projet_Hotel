<?php
session_start();

require "configue.php";

if (isset($_GET['id'])) {
    $_SESSION['room_id'] = $_GET['id'];
}else{
    header("Location: index.php");
    exit();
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
        $sql = ("SELECT * FROM reservations WHERE client_id = :id");
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':id' => $client['id']
        ]);
        $dt = $stmt->fetchAll();

        foreach($dt as $res){
            if($res['date_fin'] > $date_debut && $date_fin > $res['date_debut']){
                echo "<script>alert('Vous avez déjà une réservation en cours');window.location='book.php';</script>";
                exit();
            }
        }
    }

    if (empty($full_name) || empty($email) || empty($phone)) {
        $_SESSION['message'] = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
         echo "<script>alert('Email invalide.');window.location='book.php';</script>";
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

        $exists = $check->fetchColumn();

        if ($exists > 0) {
            echo "<script>alert('Chambre déjà réservée pour cette période');window.location='affichage.php';</script>";
            exit();
        } else {

            if(!$client){
                $stmt1 = $conn->prepare("
                    INSERT INTO clients (nom, email, telephone)
                    VALUES (?, ?, ?)
                ");
                $stmt1->execute([$full_name, $email, $phone]);

                $client_id = $conn->lastInsertId();

                $stmt = $conn->prepare("
                    INSERT INTO reservations (client_id, room_id, date_debut, date_fin)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$client_id,$room_id,$date_debut,$date_fin]);
                session_unset();
                session_destroy();
                echo "<script>alert('votre reservations est bien faite');window.location='index.php';</script>";
                exit();
            } else {

                $stmt = $conn->prepare("
                    INSERT INTO reservations (client_id, room_id, date_debut, date_fin)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$client['id'],$room_id,$date_debut,$date_fin]);
                session_unset();
                session_destroy();
                echo "<script>alert('votre reservations est bien faite');window.location='index.php';</script>";
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Booking - Sky Hotel</title>
    <link rel="icon" type="image/png" href="photo/icon.png">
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
        .logo{
        position: absolute;
        top: 30px;
        left: 20px;
        width: 120px;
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
    <img src="photo/icon.png" class="logo">
<?php if(isset($_SESSION['message'])){?>
        <script>
            alert(<?= json_encode($_SESSION['message']) ?>);
        </script>
    <?php unset($_SESSION['message']);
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