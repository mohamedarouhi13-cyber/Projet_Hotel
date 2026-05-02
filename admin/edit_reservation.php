<?php
session_start();
require "../configue.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID manquant");
}

/* GET DATA */
$stmt = $conn->prepare("SELECT * FROM reservations WHERE id = ?");
$stmt->execute([$id]);
$reservation = $stmt->fetch();

if (!$reservation) {
    die("Réservation introuvable");
}

/* UPDATE */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $date_debut = $_POST['date_debut'];
    $date_fin   = $_POST['date_fin'];

    $update = $conn->prepare("
        UPDATE reservations 
        SET date_debut = ?, date_fin = ?
        WHERE id = ?
    ");

    $update->execute([$date_debut, $date_fin, $id]);

    header("Location: reservations.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">





<title>Modifier Réservation</title>


<style>

/* نفس CSS ديالك */
:root{
    --primary:#d4af37;
    --bg:#0a0a0a;
    --card:#1a1a1a;
    --text:#fff;
    --muted:#aaa;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:var(--bg);
    color:var(--text);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    background:rgba(26,26,26,0.85);
    backdrop-filter:blur(10px);
    border:1px solid var(--primary);
    padding:40px;
    border-radius:15px;
    width:400px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.5);
    animation:fade 0.5s ease-in-out;
}

@keyframes fade{
    from{opacity:0; transform:translateY(-20px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    color:var(--primary);
    font-family:'Cinzel',serif;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #333;
    background:#000;
    color:#fff;
    outline:none;
}

input:focus{
    border-color:var(--primary);
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:var(--primary);
    border:none;
    color:#000;
    font-weight:bold;
    cursor:pointer;
    border-radius:8px;
    transition:0.3s;
}

button:hover{
    background:#b38f24;
}

a{
    display:block;
    margin-top:15px;
    color:var(--primary);
    text-decoration:none;
    font-size:0.9rem;
}

</style>
</head>

<body>

<div class="container">

    <h2>Modifier Réservation</h2>

    <form method="POST">

        <input type="date" name="date_debut"
               value="<?= $reservation['date_debut']; ?>" required>

        <input type="date" name="date_fin"
               value="<?= $reservation['date_fin']; ?>" required>

        <button type="submit">Update</button>

    </form>

    <a href="reservations.php">← Retour</a>

</div>

</body>
</html>
