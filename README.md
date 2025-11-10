# OneSeat - Plateforme numérique de théâtre en ligne

**Présentation du projet :**
OneSeat est une plateforme numérique dédiée au théâtre en ligne. 
Elle permet de visionner des captations de spectacles, d'accéder à des interviews exclusives, ainsi qu'à du contenu réservé aux membres. 
Le site propose également un système de paiement à l'unité grâce à l'intégration de l'API Stripe (en mode test). 

Ce projet a été développé dans le cadre de la formation **Développeur Web et Web Mobile (DWWM)**, en équivalence de stage. 
Il a été conçu comme une application web complète, reposant sur **PHP 8.3**, une base de données **MySQL**, et un environnement local **MAMP**.

---

## Démarrage du projet en local

1. Placer le dossier du projet nommé **oneseat** dans le répertoire racine de MAMP. 
Exemple sur Mac : '/Applications/MAMP/htdocs/'.

2. Créer une base de données MySQL nommée par exemple **oneseat_db**.

3. Importer le fichier SQL qui se trouve dans le dossier 'sql/', nommé **schema.sql**. 
Ce fichier contient la structure de la base de données et les tables nécessaires au fonctionnement du site. 

4. Ouvrir le fichier **config.php** dans le dossier 'app/inc/'. 
Y renseigner les informations de connexion à votre base de données MySQL :
le nom de la base, l'utilisateur, le mot de passe et le port (par défaut : 8889 sous MAMP). 

5. Lancer MAMP, puis ouvrir votre navigateur web à l'adresse suivante : 
'http://localhost:8888/oneseat/public/'

Le site sera alors accessible en local et utilisable normalement, y compris pour les tests de paiements avec Stripe (mode test). 

---

## Technologies utilisées

**Côté serveur :** PHP 8.3 et MySQL (via PDO). 
**Côté client :** HTML5, CSS3 et JavaScript. 
**Paiement :** API Stripe en mode test (Checkout). 
**Environnement :** MAMP pour le serveur local (Apache + MySQL). 

L'ensemble du projet est structuré en architecture MVC simplifiée avec des pages dynamiques, des sessions utilisateurs et des requêtes sécurisées. 

---

## Fonctionnalités principales

- Inscription et connexion des utilisateurs. 
- Consultation d'un catalogue de captations théâtrales. 
- Achat de vidéos via un paiement sécurisé avec Stripe. 
- Accès réservé aux vidéos achetées après validation du paiement. 
- Espace personnel avec mise à jour du profil et historique des achats. 
- Pages complémentaires : interviews, contenus exclusifs, mentions légales et politique de confidentialité. 
- Interface responsive et design inspiré de l'univers du théâtre (rideaux latéraux et effets de lumière). 

---

## Mode test Stripe

Le projet utilise Stripe en **mode test**. 
Pour simuler un paiement réussi, vous pouvez utiliser la carte de test suivante :

- Numéro : 4242 4242 4242 4242
- Date d'expiration : n'importe quelle date future
- CVC : 123

Le paiement est simulé, aucune transaction réelle n'est effectuée. 

---

## Auteur du projet

Projet réalisé par **Rémi Basghini**
dans le cadre de la formation **Développeur Web et Web Mobile (DWWM)**.

Contact : rbasghini46619-student@enaco.fr

---

## Mentions

Ce projet a été conçu dans un cadre **pédagogique**.
Il n'a pas de vocation commerciale. 
Toute reproduction ou diffusion du code ou du contenu est interdite sans autorisation préalable. 