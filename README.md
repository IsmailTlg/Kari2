# Kraya — Application de gestion de location de voitures (Nador)

Application web en **PHP procédural** connectée à **MySQL via PDO**, conçue pour numériser le suivi quotidien de l'agence **Kraya** (Hassan au pilotage, Salma à l'accueil, Youssef aux paiements) en s'appuyant sur la structure existante du dépôt `kari2/`, les pages HTML/Tailwind intégrées et le schéma SQL de référence.

> Données fictives uniquement (noms, téléphones, immatriculations). Pas d'authentification (login/sessions) dans cette version.

---

## Objectifs & contraintes techniques

- **PHP procédural uniquement** : pas de POO, pas de framework, pas d'ORM.
- **Accès base de données** : PDO obligatoire, `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`, requêtes préparées partout, aucune concaténation de variable SQL.
- **Sécurité & validation** : validation des entrées avec `filter_var` et expressions régulières, échappement XSS systématique via `e()` (`htmlspecialchars`).
- **Gestion d'erreurs** : `try/catch` avec journalisation serveur (`error_log`) et messages génériques côté utilisateur (aucun détail PDO ni identifiant exposé).
- **Format des données** :
  - Dates : `AAAA-MM-JJ` (`input type="date"`).
  - Montants : entiers en **centimes** (ex. `35000` = 350,00).
  - Immatriculations : `12345-A-6`.
  - Téléphones : `06XXXXXXXX`.
  - Statuts de réservation : `enattente`, `confirmee`, `encours`, `terminee`, `annulee`.
  - Modes de paiement : `especes`, `carte`, `virement`.

---

## Structure du projet (`kari2/`)

```text
kari2/
├── config/
│   └── db.php              # Connexion PDO + db(), redirect(), e(), db_user_error_message()
├── database/
│   ├── schema.sql          # Schéma SQL de référence (Brief 7)
│   └── seed.sql            # Données fictives de démarrage
├── includes/
│   ├── validation.php      # Règles métier & validation (filter_var, regex, dates)
│   ├── header.php          # Layout HTML/Tailwind existant (en-tête et navigation)
│   └── footer.php          # Fermeture HTML/Tailwind
├── public/
│   ├── assets/             # Visuels et ressources statiques
│   ├── js/
│   │   └── script.js       # Scripts front-end
│   ├── node_modules/       # Dépendances front-end locales (à ignorer dans Git)
│   ├── src/
│   │   ├── input.css
│   │   ├── output.css
│   │   └── styling.css
│   ├── index.php           # Point d'entrée / tableau de bord
│   ├── traitement.php      # Dispatcher POST (validation + PDO + redirections)
│   ├── clients.php         # US-02 & US-05 : CRUD clients + recherche sécurisée (?q=)
│   ├── vehicules.php       # US-02 & US-04 : CRUD véhicules + historique entretiens
│   ├── reservations.php    # US-03 : CRUD réservations, jointures, changement de statut
│   ├── paiements.php       # US-04 : paiements + contrôle transactionnel du reste dû
│   └── entretiens.php      # US-04 : ajout d'entretiens liés à un véhicule
├── fiveserver.config.js
├── package.json
├── package-lock.json
├── test.php                # Script de vérification local (à éviter en production)
└── README.md