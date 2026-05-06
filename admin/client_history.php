<?php
session_start();
require "../configue.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Client introuvable");
}

 
$stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$id]);
$client = $stmt->fetch();

if (!$client) {
    die("Client inexistant");
}

 
$sql = "SELECT r.*, rm.numero
        FROM reservations r
        JOIN rooms rm ON r.room_id = rm.id
        WHERE r.client_id = ?
        ORDER BY r.date_debut DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$res = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Historique</title>
<link rel="stylesheet" href="style.css">

<style>
    html, body {
    height: 100%;
    margin: 0;
    background: #0f0f0f;
}

 
body {
    display: flex;
    justify-content: center;
    align-items: center;
}

 
.main-content {
    width: 90%;
    max-width: 900px;
}



 
.table-wrapper {
    background: #1b1b1b;
    padding: 25px;
    border-radius: 15px;

    
    border: 2px solid #f5c542;

    box-shadow: 0 10px 30px rgba(0,0,0,0.6);
}

 
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #333;
}

 
.status {
    padding: 5px 10px;
    border-radius: 6px;
    color: #fff;
    font-size: 0.85rem;
}

.passe { background: gray; }
.aujourdhui { background: orange; }
.futur { background: green; }

 
.btn-action {
    display: block;
    width: fit-content;
    margin: 20px auto 0 auto;
    padding: 10px 20px;
    background: transparent;
    color: #f5c542;

    border: 2px solid #f5c542;
    border-radius: 8px;
    text-decoration: none;

    transition: 0.3s;
}

.btn-action:hover {
    background: #f5c542;
    color: #000;
}
 

@media screen and (max-width: 992px) {
    
    body {
        display: flex !important;
        flex-direction: column !important;
        overflow-x: hidden !important;
    }

     
    .sidebar {
        width: 100% !important;
        height: auto !important;
        min-height: auto !important;
        position: relative !important;  
        display: flex !important;
        flex-direction: column !important;
        padding: 15px !important;
        border-right: none !important;
        border-bottom: 2px solid #333 !important;
    }

    
    .sidebar nav {
        display: flex !important;
        flex-direction: row !important;
        overflow-x: auto !important;
        white-space: nowrap !important;
        gap: 15px !important;
        padding-bottom: 10px !important;
    }

    .sidebar nav a {
        margin: 0 !important;  
    }

    
    .main-content {
        width: 100% !important;
        margin-left: 0 !important;  
        padding: 15px !important;
        box-sizing: border-box !important;
    }

     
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

 
    .stats-grid {
        grid-template-columns: 1fr !important;  
        gap: 15px !important;
    }

 
    .table-container {
        width: 100% !important;
        padding: 15px !important;
        box-sizing: border-box !important;
        overflow-x: auto !important;  
        -webkit-overflow-scrolling: touch !important;
    }

    table {
        min-width: 700px !important;  
    }
}
</style>

</head>

<body>



<main class="main-content">

<h1>Historique de <?= $client['nom']; ?></h1>


<div class="table-wrapper">
    <table>
        
        <thead>
            <tr>
                <th>Chambre</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Statut</th>
            </tr>
        </thead>
        
<tbody>

<?php if (count($res) > 0): ?>
<?php foreach ($res as $r):

    if ($r['date_fin'] < date('Y-m-d')) {
        $status = "Passé";
        $class = "passe";
    } elseif ($r['date_debut'] == date('Y-m-d')) {
        $status = "Aujourd’hui";
        $class = "aujourdhui";
    } else {
        $status = "À venir";
        $class = "futur";
    }

?>

<tr>

<td><?= $r['numero']; ?></td>
<td><?= $r['date_debut']; ?></td>
<td><?= $r['date_fin']; ?></td>

<td>
    <span class="status <?= $class ?>">
        <?= $status ?>
    </span>
</td>

</tr>

<?php endforeach; ?>
<?php else: ?>

<tr>
    <td colspan="4">Aucune réservation</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>

<a href="client.php" class="btn-action">⬅ Retour</a>
</main>

</body>
</html>