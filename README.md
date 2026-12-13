![Sky Hotel — PHP · MySQL · PDO · JavaScript](readme-cover.svg)

# Sky Hotel

De la recherche d’une chambre au suivi du séjour, Sky Hotel relie le site de réservation à un espace de gestion. Projet réalisé en équipe de trois.

![Sélection de chambres Sky Hotel](readme-preview.png)

## Deux parcours pour une même réservation

| Voyageur | Réception |
| --- | --- |
| Filtrer les chambres depuis [l’accueil](index.php) | Consulter les [chambres](admin/room.php) |
| Effectuer une [réservation](book.php) | Retrouver le séjour dans [la liste](admin/reservations.php) |
| Demander une annulation | Consulter [l’historique client](admin/client_history.php) |

## Modèle de données

Le fichier [hotel_db.sql](hotel_db.sql) définit quatre tables. Une réservation relie un client à une chambre. Les comptes de gestion disposent de leur propre table `admin`.

```mermaid
erDiagram
    clients ||--o{ reservations : effectue
    rooms ||--o{ reservations : concerne
```

## Installation locale

1. Activer PHP avec `pdo_mysql` et démarrer MySQL.
2. Créer une base **vide** nommée `hotel_db` et y importer `hotel_db.sql` avec phpMyAdmin.
3. Adapter la connexion de `configue.php` à cet environnement local. Garder ses identifiants hors du dépôt.
4. Depuis la racine, démarrer le serveur PHP.

```sh
php -S 127.0.0.1:8080
```

[Accueil](http://127.0.0.1:8080/) · [Connexion du personnel](http://127.0.0.1:8080/admin/login.php)

**Test manuel** — Réserver une chambre avec des coordonnées fictives, puis contrôler les dates et la chambre associée dans la liste des réservations. Tester ensuite le parcours d’annulation.

[Voir l’affiche originale du projet](photo/affiche.png)
