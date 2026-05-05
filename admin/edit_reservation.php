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
/* =========================================
   FORCED RESPONSIVE DESIGN (MOBILE & TABLET)
   ========================================= */

@media screen and (max-width: 992px) {
    /* 1. N-forciw l-Body iwelli Column machi Row */
    body {
        display: flex !important;
        flex-direction: column !important;
        overflow-x: hidden !important;
    }

    /* 2. L-Sidebar yweli l-foq o yakhod l-3ard kaml */
    .sidebar {
        width: 100% !important;
        height: auto !important;
        min-height: auto !important;
        position: relative !important; /* Ila kanti dayr liha fixed, hadi ghat7yedha */
        display: flex !important;
        flex-direction: column !important;
        padding: 15px !important;
        border-right: none !important;
        border-bottom: 2px solid #333 !important;
    }

    /* L-Menu yweli Horizontal o yt-scrolla */
    .sidebar nav {
        display: flex !important;
        flex-direction: row !important;
        overflow-x: auto !important;
        white-space: nowrap !important;
        gap: 15px !important;
        padding-bottom: 10px !important;
    }

    .sidebar nav a {
        margin: 0 !important; /* N7iydo margin-top li dayr l-retour */
    }

    /* 3. L-Main Content yakhod l-Blassa li bqat */
    .main-content {
        width: 100% !important;
        margin-left: 0 !important; /* Ila knti dayr margin-left 3la 9bl sidebar */
        padding: 15px !important;
        box-sizing: border-box !important;
    }

    /* 4. L-Header o User Profile */
    .header-section {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
    }

    .user-profile {
        margin: 0 !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    /* 5. Les Stats Cards ytzahmo mzyan */
    .stats-grid {
        grid-template-columns: 1fr !important; /* Kol card tched ster bo7dha */
        gap: 15px !important;
    }

    /* 6. L-Tableau (Aham 7aja bach maykhserch l'ecran) */
    .table-container {
        width: 100% !important;
        padding: 15px !important;
        box-sizing: border-box !important;
        overflow-x: auto !important; /* Scroll horizontal l-tableau */
        -webkit-overflow-scrolling: touch !important;
    }

    table {
        min-width: 700px !important; /* L-tableau yb9a chaded l-forma dyalo o tscrollih b sbe3k */
    }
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
