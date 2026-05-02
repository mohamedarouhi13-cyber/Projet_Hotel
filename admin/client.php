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
            outline: none;
        }

        .search-input:focus {
            border-color: var(--primary);
        }

        .btn-filter {
            padding: 12px 25px;
            background: var(--primary);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-filter:hover {
            background: #b38f24;
        }

        
        .table-wrapper {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            color: var(--text-muted);
            font-size: 0.85rem;
            text-transform: uppercase;
            padding: 15px;
            border-bottom: 2px solid #333;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #2a2a2a;
        }

        .client-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .client-avatar {
            width: 35px;
            height: 35px;
            background: #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-weight: bold;
        }

        .client-name {
            font-weight: 600;
            color: var(--primary);
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 0.8rem;
            text-decoration: none;
            cursor: pointer;
            border: none;
            color: white;
            transition: 0.2s;
        }

        .btn-history { background: #333; }
        .btn-delete { background: var(--danger); }

        .btn-history:hover { background: #444; }
        .btn-delete:hover { background: darkred; }

    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
             <h2>Sky Admin</h2>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-link">Tableau de bord</a>
            <a href="reservations.php" class="nav-link">Réservations</a>
            <a href="room.php" class="nav-link">Chambres</a>
            <a href="#" class="nav-link active">Bases Clients</a>
            <a href="parametre.php" class="nav-link">Paramètres</a>

            <a href="../index.php" class="nav-link" style="margin-top: 50px; color: var(--primary);">Retour au site</a>

        </nav>
    </aside>

    <main class="main-content">
        <div class="header-section">
            <h1>Répertoire des Clients</h1>
        </div>

        <div class="search-container">
            <input type="text" class="search-input" placeholder="Rechercher par nom, email ou téléphone...">
            <button class="btn-filter">Rechercher</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Total Réservations</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="client-info">
                                <div class="client-avatar">YB</div>
                                <span class="client-name">Yassine Benz</span>
                            </div>
                        </td>
                        <td>y.benz@gmail.com</td>
                        <td>06 12 34 56 78</td>
                        <td>3 réservations</td>
                        <td class="actions">
                            <button class="btn-action btn-history">Historique</button>
                            <button class="btn-action btn-delete">Supprimer</button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="client-info">
                                <div class="client-avatar">SL</div>
                                <span class="client-name">Sara Lahlou</span>
                            </div>
                        </td>
                        <td>s.lahlou@yahoo.fr</td>
                        <td>06 99 88 77 66</td>
                        <td>1 réservation</td>
                        <td class="actions">
                            <button class="btn-action btn-history">Historique</button>
                            <button class="btn-action btn-delete">Supprimer</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>