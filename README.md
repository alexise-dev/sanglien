# SangLien

Plateforme de mise en relation entre les structures de santé et les donneurs de sang.
Projet Laravel 13 · PHP 8.3 · MySQL · Bootstrap 5.

> SangLien **n'organise aucun prélèvement** : elle prévient des donneurs volontaires,
> qui se rendent ensuite dans une structure habilitée.

## Installation

```bash
cd C:\xampp\htdocs\sanglien
composer install
cp .env.example .env        # si .env absent
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Ouvrir http://127.0.0.1:8000

Base MySQL : `sanglien` (utilisateur `root`, sans mot de passe sous XAMPP).

## Comptes de démonstration

Mot de passe commun : **Sanglien2026**

| Rôle | Téléphone | Usage |
|---|---|---|
| Administrateur | `+2250700000001` | Valider / suspendre les structures |
| Opérateur | `+2250700000002` | Publier pour le compte d'une structure |
| Structure | `+2250700000003` | Clinique Espoir de Grand-Bassam (validée) |
| Donneuse | `+2250700000010` | O−, Grand-Bassam, disponible — voit la demande O+ |
| Donneur | `+2250700000012` | A+, dernier don il y a 2 mois — **exclu** des envois |

## Routes

| URL | Accès | Rôle |
|---|---|---|
| `/publications` | public | Fil des annonces en cours |
| `/publications/{id}` | public | Détail, réponse du donneur, suivi des réponses |
| `/inscription` | public | Créer un compte donneur |
| `/structure/inscription` | public | Créer un compte structure (validation admin requise) |
| `/connexion` | public | Connexion par téléphone + mot de passe |
| `/mon-espace` | connecté | Espace donneur ou structure |
| `/mes-demandes` | donneur | Demandes compatibles avec le profil |
| `/publier` | structure / opérateur / admin | Créer une publication |
| `/administration/structures` | admin | Valider les structures |

## Règles métier implémentées

- **90 jours** entre deux dons (`Donneur::estDisponible()`, `scopeDisponibles()`).
- **Compatibilité transfusionnelle réelle** (`app/Support/Compatibilite.php`) :
  un receveur O+ peut recevoir de O− et O+ ; AB+ reçoit de tous.
- Une demande ne prévient que les donneurs **même ville + groupe compatible + disponibles**.
- Maximum **50 personnes prévenues** par publication (anti-spam).
- Le téléphone d'un donneur n'apparaît à la structure **qu'après une réponse positive**.
- Une structure `en_attente` ou `suspendue` ne peut pas publier.

## Notifications

En version de démonstration, l'envoi est **simulé** : chaque message est enregistré
dans la table `notifications` (canal `whatsapp`, contenu rédigé, date d'envoi).
Le branchement réel se fait dans `app/Services/DiffusionDemande.php` (API WhatsApp Cloud,
avec repli SMS si le numéro n'a pas WhatsApp).

## Remise à zéro

```bash
php artisan migrate:fresh --seed
```

⚠️ Efface **toutes** les données, y compris les comptes créés à la main.

## Structure du code

```
app/Http/Controllers/   Inscription, Connexion, Demande, Reponse, Espace, Admin, StructureInscription
app/Models/             User, Donneur, Structure, Demande, Reponse, Notification, Ville, GroupeSanguin, Don
app/Services/           DiffusionDemande (sélection des donneurs + notifications)
app/Support/            Compatibilite (table de compatibilité sanguine)
resources/views/        layouts, auth, demandes, donneur, structure, admin
database/migrations/    tables + évolutions
database/seeders/       ReferentielSeeder (villes, groupes), DemoSeeder (jeu de démonstration)
```

## Reste à faire (v2)

- Modification du profil donneur (ville, quartier, dernier don, suppression de compte).
- Authentification par code SMS (OTP) au lieu du mot de passe.
- Envoi réel WhatsApp / SMS.
- Tâche planifiée d'expiration des demandes (`delai` dépassé → statut `expiree`).
- Carte des donneurs et statistiques publiques.
