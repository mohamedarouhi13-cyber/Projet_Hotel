<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Hotel | Administration Dashboard</title>
    <link rel="icon" type="image/png" href="photo/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>

        .user-profile {
            background: var(--card-bg);
            padding: 10px 20px;
            border-radius: 30px;
            border: 1px solid #333;
            width: fit-content;
            margin: 20px 0px ;
        }

        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 15px;
            border-top: 4px solid var(--primary);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: 0.9rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .stat-card p {
            font-size: 2.2rem;
            font-weight: 600;
            color: var(--primary);
        }

        
        .table-container {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            overflow-x: auto;
        }

        .table-container h2 {
            margin-bottom: 25px;
            font-size: 1.4rem;
            color: var(--text-light);
            font-family: 'Cinzel', serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid #333;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #2a2a2a;
            font-size: 0.95rem;
        }

        tr:hover td {
            background-color: rgba(255, 255, 255, 0.02);
        }

        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success { background: rgba(46, 204, 113, 0.15); color: var(--success); border: 1px solid var(--success); }
        .badge-warning { background: rgba(212, 175, 55, 0.15); color: var(--primary); border: 1px solid var(--primary); }

        .btn-action {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            margin-right: 8px;
            transition: var(--transition);
            color: white;
        }

        .btn-edit { background: #333; border: 1px solid #555; }
        .btn-delete { background: var(--danger); }

        .btn-edit:hover { background: var(--primary); color: black; border-color: var(--primary); }
        .btn-delete:hover { background: darkred; }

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
        
        <header class="header-top">
            <h1>Vue d'ensemble</h1>
            <div class="user-profile">
                <span>Connecté en tant que <strong>Administrateur</strong></span>
            </div>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <h3>Réservations Actives</h3>
                <p>24</p>
            </div>
            <div class="stat-card">
                <h3>Chambres Libres</h3>
                <p>12</p>
            </div>
            <div class="stat-card">
                <h3>Revenu du mois</h3>
                <p>45 800 DH</p>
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
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#RES-1042</td>
                        <td>Amine Benali</td>
                        <td>Suite Sky - N°501</td>
                        <td>12/05/2026</td>
                        <td>15/05/2026</td>
                        <td><span class="badge badge-success">Confirmée</span></td>
                        <td>
                            <button class="btn-action btn-edit">Modifier</button>
                            <button class="btn-action btn-delete">Annuler</button>
                        </td>
                    </tr>
                    <tr>
                        <td>#RES-1043</td>
                        <td>Sara Lahlou</td>
                        <td>Deluxe - N°305</td>
                        <td>14/05/2026</td>
                        <td>16/05/2026</td>
                        <td><span class="badge badge-warning">En attente</span></td>
                        <td>
                            <button class="btn-action btn-edit">Modifier</button>
                            <button class="btn-action btn-delete">Annuler</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>