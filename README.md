# API de Gestion des Voyages en Bus

Cette API centralise la gestion des utilisateurs, compagnies, véhicules (matériels), suivis (trackings) et réservations. Elle est utilisée par des applications web et mobiles pour gérer les voyages en bus.

---

##  Technologies Utilisées

* **Langage** : PHP 
* **Base de données** : MySQL
* **Serveur** : Apache (XAMPP)
* **Format des données** : JSON
* **Tests API** : Postman

---

##  Structure du Projet

```
/bus_api
|-- /api
|   |-- db.php
|   |-- users.php
|   |-- compagnies.php
|   |-- materials.php
|   |-- tracking.php
|   |-- reservations.php
|   |-- login.php
|   |-- logout.php
|   |-- auth.php
|-- init.sql
|-- README.md
```

---

##  Modèles de Données

### users

```sql
id, name, password (haché), phone, role (ADMIN, CUSTOMER, AGENT), created_at, token
```

### compagnies

```sql
id, name, agent_id, phone, email, address, longitude, latitude
```

### materials

```sql
id, name, driver_name, driver_phone, plate, compagnie_id, capacity
```

### tracking

```sql
id, compagnie_id, countries_departure, day, start_time, end_time, country_arrival, city_departure, city_arrival, status (In_progress, Pending, Cancel, Completed), date, materials_id, amount, note
```

### reservation

```sql
id, customer_id, tracking_id, additional_amount, payment_status (PAID, UNPAID), date, commentaires
```

---

##  Installation

1. Cloner ce projet dans le dossier `htdocs` de XAMPP :

```bash
C:\xampp\htdocs\bus_api
```

2. Démarrer Apache et MySQL avec XAMPP

3. Importer `init.sql` dans phpMyAdmin ou via terminal pour créer la base de données et les tables.

4. S'assurer que les identifiants MySQL sont corrects dans `db.php`

---

##  Authentification

### Connexion (login)

* **URL** : `/api/login.php`
* **Méthode** : POST
* **Body JSON** :

```json
{
  "phone": "0102030405",
  "password": "motdepasse"
}
```

* **Retour** : token d'authentification à utiliser dans les routes suivantes

### Déconnexion (logout)

* **URL** : `/api/logout.php`
* **Méthode** : POST
* **Headers** : `Authorization: Bearer <token>`

---

##  Tests avec Postman

### 1. Insérer un utilisateur (admin, agent, client)

* **URL** : `/api/users.php`
* **Méthode** : POST
* **Body** :

```json
{
  "name": "Siracide",
  "password": "admin123",
  "phone": "0101010101",
  "role": "ADMIN"
}
```

### 2. Connexion pour récupérer un token

Voir section "Authentification"

### 3. Ajouter une compagnie

* **URL** : `/api/compagnies.php`
* **Méthode** : POST
* **Headers** : `Authorization: Bearer <token>`
* **Body** :

```json
{
  "name": "BeninTrans",
  "agent_id": 2,
  "phone": "0123456789",
  "email": "benin@trans.com",
  "address": "Cotonou",
  "longitude": 2.4,
  "latitude": 6.4
}
```

### 4. Ajouter un matériel (bus)

* **URL** : `/api/materials.php`
* **Méthode** : POST
* **Headers** : `Authorization: Bearer <token>`
* **Body** :

```json
{
  "name": "Bus A",
  "driver_name": "Jean",
  "driver_phone": "0101010102",
  "plate": "AB1234",
  "compagnie_id": 1,
  "capacity": 50
}
```

### 5. Ajouter un tracking

* **URL** : `/api/tracking.php`
* **Méthode** : POST
* **Headers** : `Authorization: Bearer <token>`
* **Body** :

```json
{
  "compagnie_id": 1,
  "countries_departure": "Bénin",
  "day": "2025-07-01",
  "start_time": "08:00",
  "end_time": "12:00",
  "country_arrival": "Togo",
  "city_departure": "Cotonou",
  "city_arrival": "Lomé",
  "status": "In_progress",
  "date": "2025-07-01",
  "materials_id": 1,
  "amount": 10000,
  "note": "Trajet test"
}
```

### 6. Ajouter une réservation

* **URL** : `/api/reservations.php`
* **Méthode** : POST
* **Headers** : `Authorization: Bearer <token>`
* **Body** :

```json
{
  "customer_id": 3,
  "tracking_id": 1,
  "additional_amount": 1000,
  "payment_status": "PAID",
  "date": "2025-07-01",
  "commentaires": "Test de réservation"
}
```

---

##  Prochaines Améliorations

* Vérification du rôle utilisateur pour restreindre les routes sensibles (ADMIN/AGENT)
* Expiration des tokens ou JWT
* Logs des connexions
* Dashboard web ou mobile

---

##  Auteur

**Siracide OKE**

**David ANATO**

**Véronique HOUNPKEVI**

**Esdras HOUNNOUVI**

**Houefa VIANOU**

Projet API PHP de gestion de voyages en bus
# api_bus
