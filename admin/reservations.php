<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Hotel | Gestion Réservations</title>
    <link rel="icon" type="image/png" href="../photo/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
    
        .filter-tabs { display: flex; gap: 15px; margin-bottom: 30px; }
        .tab { 
            padding: 10px 20px; background: var(--card-bg); border: 1px solid #333; 
            border-radius: 30px; color: var(--text-muted); cursor: pointer; transition: 0.3s;
            font-size: 0.9rem;
        }
        .tab.active { background: var(--primary); color: #000; border-color: var(--primary); }

        
        .table-wrapper {
            background: var(--card-bg); border-radius: 15px; padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; padding: 15px; border-bottom: 2px solid #333; }
        td { padding: 15px; border-bottom: 1px solid #2a2a2a; font-size: 0.9rem; }

        
        .status { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .status-confirmed { background: rgba(46, 204, 113, 0.2); color: var(--success); }
        .status-pending { background: rgba(241, 196, 15, 0.2); color: var(--warning); }
        .status-cancelled { background: rgba(255, 77, 77, 0.2); color: var(--danger); }

        .btn-action {
            padding: 6px 10px; border-radius: 4px; border: none; cursor: pointer;
            background: #333; color: white; transition: 0.2s; font-size: 0.8rem;
        }
        .btn-action:hover { background: var(--primary); color: black; }

    </style>
</head>
<body>

<aside class="sidebar">
        <div class="sidebar-header">
            <h2>Sky Admin</h2>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-link">Tableau de bord</a>
            <a href="#" class="nav-link active">Réservations</a>
            <a href="room.php" class="nav-link">Chambres</a>
            <a href="client.php" class="nav-link ">Bases Clients</a>
            <a href="parametre.php" class="nav-link">Paramètres</a>
            
            <a href="../index.php" class="nav-link" style="margin-top: 50px; color: var(--primary);">Retour au site</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="header-section">
            <h1>Registre des Réservations</h1>
        </div>

        <div class="filter-tabs">
            <div class="tab active">Toutes</div>
            <div class="tab">Aujourd'hui</div>
            <div class="tab">Déjà passer</div>
            <div