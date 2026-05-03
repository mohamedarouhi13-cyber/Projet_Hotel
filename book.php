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
    :root {
        --primary-color: #ff9800; /* Orange */
        --glass-bg: rgba(255, 255, 255, 0.1);
        --white: #ffffff;
    }

    body {
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column; /* Bach nfar9o l-card 3la l-footer */
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                    url('photo/sky3.png') no-repeat center center fixed;
        background-size: cover;
        position: relative;
    }

    /* Logo Styling */
    .logo {
        position: absolute;
        top: 20px;
        left: 20px;
        width: 100px;
        height: auto;
        z-index: 10;
    }

    /* Container dial l-booking */
    .booking-card {
        padding: 40px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.3); /* Border r9i9 o transparent */
        box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        width: 90%;
        max-width: 450px;
        color: var(--white);
        text-align: center;
        backdrop-filter: blur(15px); /* Effet Glassmorphism */
        background: var(--glass-bg);
        margin: 60px 0; /* Space bach mayt9at3ch m3a logo o footer */
    }

    .booking-card h2 {
        margin-top: 0;
        color: var(--primary-color);
    }

    /* Inputs */
    input {
        width: 100%;
        padding: 12px 15px;
        margin: 12px 0;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.4);
        background: rgba(255,255,255,0.9);
        box-sizing: border-box;
        font-size: 16px;
    }

    input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 5px var(--primary-color);
    }

    /* Button */
    button {
        width: 100%;
        padding: 15px;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: bold;
        font-size: 1.1rem;
        transition: transform 0.2s, background 0.3s;
        margin-top: 10px;
    }

    button:hover {
        background: #e68a00;
        transform: translateY(-2px);
    }

    /* Footer */
    footer {
        position: absolute;
        bottom: 0;
        width: 100%;
        color: rgba(255, 255, 255, 0.6);
        text-align: center;
        padding: 20px 0;
        font-size: 0.85rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .logo {
            position: relative;
            top: 10px;
            left: unset;
            margin-bottom: 20px;
        }
        
        .booking-card {
            padding: 25px;
            margin: 20px auto;
        }

        body {
            justify-content: flex-start; /* Bach f telfon n9dro n-scrolliw ila kan form twil */
            padding-top: 20px;
        }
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
    <footer>
        <p>&copy; 2026 Sky Hotel - Tous droits réservés.</p>
    </footer>
</body>
</html>