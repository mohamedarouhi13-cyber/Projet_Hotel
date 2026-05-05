
<?php
session_start();
require "../configue.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

/* DELETE */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: client.php");
    exit();
}

/* SEARCH */
$search = $_GET['search'] ?? '';

$sql = "SELECT c.*, 
        (SELECT COUNT(*) FROM reservations r WHERE r.client_id = c.id) as total_res
        FROM clients c
        WHERE c.nom LIKE :search OR c.email LIKE :search OR c.telephone LIKE :search
        ORDER BY c.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute(['search' => "%$search%"]);
$clients = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sky Hotel | Base Clients</title>
<link rel="icon" type="image/png" href="../photo/icon.png">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>

/* SEARCH */
.search-container {
    margin-bottom: 30px;
    display: flex;
    gap: 10px;
}

.search-input {
    flex: 1;
    max-width: 400px;
    padding: 12px 20px;
    border-radius: 8px;
    border: 1px solid #333;
    background: var(--card-bg);
    color: white;
}

.btn-filter {
    padding: 12px 25px;
    background: var(--primary);
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

/* TABLE */
.table-wrapper {
    background: var(--card-bg);
    border-radius: 15px;
    padding: 25px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    padding: 15px;
    border-bottom: 2px solid #333;
    text-align: left;
}

td {
    padding: 15px;
    border-bottom: 1px solid #2a2a2a;
    vertical-align: middle; /* 🔥 fix alignement */
}

/* CLIENT INFO (FIX AVATAR) */
.client-info {
    display: flex;
    align-items: flex-start; /* 🔥 fix décalage */
    gap: 10px;
}

.client-avatar {
    width: 35px;
    height: 35px;
    min-width: 35px;
    background: #333;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    font-weight: bold;
}

.client-name {
    color: var(--primary);
    font-weight: 600;
    line-height: 1.2;
}

/* ACTIONS FIX */
.actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-action {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.8rem;
    border: none;
    cursor: pointer;
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 90px;
    height: 32px;
}

.btn-history { background: #444; }
.btn-delete { background: red; }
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

<aside class="sidebar">
    <div class="sidebar-header">
        <h2>Sky Admin</h2>
    </div>
    <nav>
        <a href="dashboard.php" class="nav-link">Tableau de bord</a>
        <a href="reservations.php" class="nav-link ">Réservations</a>
        <a href="room.php" class="nav-link">Chambres</a>
        <a href="#" class="nav-link active">Clients</a>
        <a href="parametre.php" class="nav-link">Paramètres</a>
        <a href="../index.php" class="nav-link" style="margin-top:50px;color:var(--primary);">Retour au site</a>
    </nav>
</aside>

<main class="main-content">

<h1>Clients</h1>

<form method="GET" class="search-container">
    <input type="text" name="search" class="search-input" placeholder="Rechercher..." value="<?= $search ?>">
    <button class="btn-filter">Rechercher</button>
</form>

<div class="table-wrapper">
<table>
<thead>
<tr>
    <th>Client</th>
    <th>Email</th>
    <th>Téléphone</th>
    <th>Total</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>
<?php foreach($clients as $row): ?>
<tr>

<td>
    <div class="client-info">
        <div class="client-avatar">
            <?= strtoupper(substr($row['nom'],0,1)) ?>
        </div>
        <span class="client-name"><?= $row['nom'] ?></span>
    </div>
</td>

<td><?= $row['email'] ?></td>
<td><?= $row['telephone'] ?></td>
<td><?= $row['total_res'] ?> réservations</td>

<td class="actions">
    <a href="client_history.php?id=<?= $row['id'] ?>" class="btn-action btn-history">Historique</a>
<a href="?delete=<?= $row['id'] ?>" 
   class="btn-action btn-delete"
   onclick="return confirm('Tu veux vraiment supprimer ce client ?')">
   Supprimer
</a>
</td>

</tr>
<?php endforeach; ?>
</tbody>

</table>
</div>

</main>

</body>
</html>