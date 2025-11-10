# OneSeat - Procédure de déploiement

## 1. Préparation du serveur

Pour déployer le projet OneSeat, le serveur doit avoir : 
- Apache 2.4 ou plus
- PHP 8.3 ou plus
- MySQL 5.7 ou plus
- Les modules PHP : 'pdo_mysql', 'openssl', 'mbstring', 'json'
- Une base de données vide (par exemple : 'oneseat_db')

---

## 2. Installation du projet

1. Copier le dossier complet du projet **oneseat** sur le serveur, dans le répertoire web (par exemple '/var/www/html/'). 
2. Vérifier que le dossier suivant est accessible en écriture :
'/public/assets/img/uploads/'

---

## 3. Configuration

Modifier le fichier : 
'app/inc/config.php'

Mettre à jour les éléments suivants :
- Informations de connexion à la base de données ('host', 'user', 'pass", 'port')
- Adresse du site ('base_url')
- Clés Stripe (publique et secrète) pour le mode production

---

## 4. Base de données

Importer le fichier SQL fourni dans le dossier '/sql' : 
'''bash
mysql -u utilisateur -p oneseat_db < sql/schema.sql

Les tables nécessaires (users, videos, purchases, etc.) seront automatiquement créées. 

5. Lancement du site

Ouvrir le site dans un navigateur : 
https://votredomaine.fr/public/

Le site OneSeat est alors prêt à être utilisé. 

6. Vérifications post-déploiement

- Tester l'inscription et la connexion. 
- Vérifier le paiement Stripe en mode test. 
- Vérifier l'accès aux contenus exclusifs pour les utilisateurs connectés. 
- S'assurer que toutes les redirections fonctionnent. 