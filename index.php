<?php
session_start();

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['dateD']) && isset($_POST['dateF'])) {

        $dateD = $_POST['dateD'];
        $dateF = $_POST['dateF'];

        if (strtotime($dateD) > strtotime($dateF)) {
            $error = "La date de départ doit être avant la date d'arrivée.";
        } 
        else if (strtotime($dateD) < strtotime(date('Y-m-d'))) {
            $error = "La date de départ doit être aujourd'hui ou dans le futur.";
        } 
        else {
            // Hna l-farq: khass n-sauvgardiw f SESSION bach affichage.php i-lqahom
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
    <link rel="icon" type="image/png" href="photo/icon.png">

    <style>
        :root {
            --primary: #d4af37;
            --dark: #1a1a1a;
            --white: #ffffff;
            --transition: all 0.3s ease-in-out;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f9f9f9;
        }

        .hero {
            height: 100vh;
            /* Rje3t lik l-background original dyalk */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('photo/sky3.png') center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: var(--white);
            padding: 0 20px;
        }

        .hero-content h1 {
            font-family: 'Cinzel', serif;
            font-size: clamp(2.5rem, 7vw, 4.5rem);
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 4px;
        }

        .search-container {
            background: var(--white);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 900px;
            margin-top: 30px;
        }

        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: flex-end;
            justify-content: space-between;
        }

        .input-group {
            flex: 1;
            min-width: 200px;
            text-align: left;
        }

        .input-group label {
            display: block;
            color: #666;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            outline: none;
        }

        .btn-search {
            background-color: var(--dark);
            color: var(--white);
            padding: 14px 40px;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            border: none; /* Bach may-banch cadre d-l-bouton */
        }

        .btn-search:hover {
            background-color: var(--primary);
        }

        .logo{
            position: absolute;
            top: 30px;
            left: 20px;
            width: 120px;
        }

        footer {
            text-align: center;
            padding: 10px;
            background: #000000;
            color: #ffffff;
        }
        a p{
            color: yellow;
            margin-top:50px;
            font-weight:bold;
            text-decoration:underline;
        }
        a{
            text-decoration:none;

        }
    </style>
</head>
<body>

<header>
    <img src="photo/icon.png" class="logo">
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Sky Hotel</h1>
        <p>Vivez l'expérience du luxe absolu</p>

        <div class="search-container">
            <form method="POST" class="search-form">
                
                <div class="input-group">
                    <label>Date départ</label>
                    <input type="date" name="dateD" required>
                </div>

                <div class="input-group">
                    <label>Date d'arrivée</label>
                    <input type="date" name="dateF" required>
                </div>

                <button type="submit" class="btn-search">Vérifier</button>
            </form>
        </div>
                <a href="canceled.php"><p> Annulation de réservation ? </p></a>
    </div>
</section>

<footer>
    &copy; 2026 Sky Hotel
</footer>

<?php if($error): ?>
<script>alert("<?= $error ?>");</script>
<?php endif; ?>

</body>
</html>