<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['dateD']) && !empty($_POST['dateF'])) {

        $dateD = $_POST['dateD'];
        $dateF = $_POST['dateF'];

        $today = date('Y-m-d');

        $d1 = new DateTime($dateD);
        $d2 = new DateTime($dateF);
        $dToday = new DateTime($today);

        // Validation
        if ($d1 > $d2) {
            $error = "La date de départ doit être antérieure à la date d'arrivée.";
        } 
        elseif ($d1 < $dToday) {
            $error = "La date de départ doit être aujourd'hui ou dans le futur.";
        } 
        else {
            $_SESSION['dateD'] = $dateD;
            $_SESSION['dateF'] = $dateF;

            header("Location: affichage.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Hotel | Réservation</title>

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: Poppins;
            background: #0f0f0f;
            color: white;
        }

        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
            url('img/skyhotel.jpeg') center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        h1 {
            font-family: Cinzel;
            font-size: 50px;
        }

        .search-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            color: black;
            margin-top: 20px;
        }

        .input-group {
            margin: 10px 0;
            text-align: left;
        }

        input {
            width: 100%;
            padding: 10px;
        }

        button {
            margin-top: 15px;
            padding: 10px 20px;
            background: black;
            color: white;
            border: none;
            cursor: pointer;
        }

        a {
            display: block;
            margin-top: 10px;
            color: gold;
            text-decoration: none;
        }
    </style>
</head>

<body>

<section class="hero">
    <div>

        <h1>Sky Hotel</h1>
        <p>Vivez l'expérience du luxe</p>

        <div class="search-container">

            <form method="POST">

                <div class="input-group">
                    <label>Date départ</label>
                    <input type="date" name="dateD" required>
                </div>

                <div class="input-group">
                    <label>Date arrivée</label>
                    <input type="date" name="dateF" required>
                </div>

                <button type="submit">Vérifier</button>

            </form>

            <a href="canceled.html">Cancel Reservation</a>

        </div>

    </div>
</section>

<?php if (!empty($error)): ?>
<script>
    alert("<?= $error ?>");
</script>
<?php endif; ?>

</body>
</html>