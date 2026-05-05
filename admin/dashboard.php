<?php
session_start();
require "../configue.php";
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
$sql = ("SELECT COUNT(*) AS total FROM reservations WHERE date_debut >= CURDATE()");
$stmt = $conn->prepare($sql);
$stmt->execute();
$resultat = $stmt->fetch();
$nbr_resultat = $resultat['total'] ?? 0;

$sql = ("SELECT COUNT(*) AS total FROM rooms WHERE status = 'disponible'");
$stmt = $conn->prepare($sql);
$stmt->execute();
$rooms_nb = $stmt->fetch();
$nbr_rooms = $rooms_nb['total'] ?? 0;

$sql = ("SELECT SUM(rooms.prix * DATEDIFF(reservations.date_fin, reservations.date_debut)) AS ttl_prix 
        FROM reservations 
        JOIN rooms ON reservations.room_id = rooms.id 
        WHERE reservations.date_debut >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
$stmt = $conn->prepare($sql);
$stmt->execute();
$revenue = $stmt->fetch();
$revenueMois = $revenue['ttl_prix'];

$sql = "SELECT 
            r.id AS res_id, 
            c.nom AS client_nom, 
            rm.numero AS room_num, 
            r.date_debut, 
            r.date_fin 
        FROM reservations r
        JOIN clients c ON r.client_id = c.id
        JOIN rooms rm ON r.room_id = rm.id
        ORDER BY r.id DESC 
        LIMIT 10";

$stmt = $conn->prepare($sql);
$stmt->execute();
$reservations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Hotel | Administration Dashboard</title>
    <link rel="icon" type="image/png" href="../photo/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Base Styles included in your original code */
        .user-profile {
            background: var(--card-bg, #1e1e1e);
            padding: 10px 20px;
            border-radius: 30px;
            border: 1px solid #333;
            width: fit-content;
            margin: 20px 0px;
            display: inline-block;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap; /* Zedt hadi bach y-wrapa f mobile */
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .stat-card {
            background: var(--card-bg, #1e1e1e);
            padding: 25px;
            border-radius: 15px;
            border-top: 4px solid var(--primary, #d4af37);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: 0.9rem;
            color: var(--text-muted, #888);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .stat-card p {
            font-size: 2.2rem;
            font-weight: 600;
            color: var(--primary, #d4af37);
            margin: 0;
        }

        .table-container {
            background: var(--card-bg, #1e1e1e);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            overflow-x: auto; /* Hadi mohimma bzzaf l mobile */
            -webkit-overflow-scrolling: touch; /* Smooth scroll f iOS */
        }

        .table-container h2 {
            margin-bottom: 25px;
            font-size: 1.4rem;
            color: var(--text-light, #fff);
            font-family: 'Cinzel', serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px; /* Bach ma ytqjjech l'ktba f mobile */
        }

        th {
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid #333;
            color: var(--text-muted, #888);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #2a2a2a;
            font-size: 0.95rem;
            white-space: nowrap; /* Bach text ma ythressch l star */
        }

        tr:hover td {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .btn-action {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            margin-right: 8px;
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit { background: #333; border: 1px solid #555; }
        .btn-delete { background: var(--danger, #e74c3c); }

        .btn-edit:hover { background: var(--primary, #d4af37); color: black; border-color: var(--primary); }
        .btn-delete:hover { background: darkred; }
        
        a { text-decoration: none; }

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
            <a href="#" class="nav-link active">Tableau de bord</a>
            <a href="reservations.php" class="nav-link">Réservations</a>
            <a href="room.php" class="nav-link">Chambres</a>
            <a href="client.php" class="nav-link ">Bases Clients</a>
            <a href="parametre.php" class="nav-link">Paramètres</a>
                        
            <a href="../index.php" class="nav-link" style="margin-top: 50px; color: var(--primary);">Retour au site</a>
        </nav>
    </aside>

    <main class="main-content">
        
        <header class="header-section">
            <h1>Vue d'ensemble</h1>
            <div class="user-profile">
                <span>Connecté en tant que <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
            </div>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <h3>Réservations Actives</h3>
                <p><?= $nbr_resultat ?></p>
            </div>
            <div class="stat-card">
                <h3>Chambres disponibles</h3>
                <p><?= $rooms_nb['total'] ?></p>
            </div>
            <div class="stat-card">
                <h3>Revenu du mois</h3>
                <p><?= number_format($revenueMois ?? 0, 2, ',', ' ') ?> DH</p>
            </div>
        </section>

        <section class="table-container">
            <h2>Dernières Réservations</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID Réservation</th>
                        <th>Client</th>
                        <th>Chambre</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($reservations as $res): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($res['res_id']) ?></td>
                        <td><?= htmlspecialchars($res['client_nom']) ?></td>
                        <td><?= htmlspecialchars($res['room_num']) ?></td>
                        <td><?= htmlspecialchars($res['date_debut']) ?></td>
                        <td><?= htmlspecialchars($res['date_fin']) ?></td>
                    
                        <td>
                            <a href="modifier.php?id=<?= $res['res_id'] ?>" class="btn-action btn-edit">Modifier</a>
                            <a href="Annuler.php?id=<?= $res['res_id'] ?>" 
                            class="btn-action btn-delete" 
                            onclick="return confirm('Voulez-vous vraiment annuler cette réservation ?')">Annuler</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>