# OneSeat - Rapport de tests unitaires et fonctionnels

## 1. Objectif des tests

L'objectif des tests est de vérifier le bon fonctionnement du site OneSeat et de garantir la sécurité des données. 
Chaque fonctionnalité (connexion, inscription, vidéos, paiement, etc.) a été testée séparément. 
Les tests ont été effectués sur un environnement local MAMP (PHP 8.3, MySQL). 

---

## 2. Tests réalisés

### a) Inscription et connexion

- **Inscription :**
J'ai testé les formulaires avec des adresses e-mail valides et invalides, des doublons et des mots de passe différents. 
Les erreurs sont bien gérées, et les mots de passe sont chiffrés avec 'password_hash()', avant d'être stockés. 

- **Connexion :**
La connexion ne fonctionne qu'avec un couple e-mail / mot de passe valide. 
En cas d'erreur, le message "Identifiants incorrects" s'affiche sans fuite d'informations. 
La session utilisateur est bien créée et détruite à la déconnexion. 

---

### b) Catalogue vidéo

- Seules les vidéos marquées comme publiées apparaissent dans le catalogue. 
- Si une vidéo est introuvable, un message clair s'affiche. 
- Les pages de détails vérifient le slug dans l'URL et renvoient un code 404 en cas d'erreur. 
- Les vidéos exclusives nécessitent une session active. 

---

### c) Paiement Stripe (mode test)

- Les paiements ont été testés avec des comptes Stripe en mode test. 
- Après un paiement validé, l'utilisateur est redirigé vers la page de succès et la transaction est enregistrée. 
- En cas d'annulation l'utilisateur revient sur la page "paiement annulé". 
- Les métadonnées Stripe (utilisateur, vidéo) sont bien enregistrées. 

---

### d) Sécurité des pages

- Toutes les sorties HTML passent par la fonction '()' (protection XSS). 
- Toutes les requêtes SQL utilisent PDO et des requêtes préparées (protection contre l'injection SQL). 
- Les pages sécurisées exigent une session active. 

---

## 3. Résultats des tests

Fonctionnalité testée           Résultat            Observation
Inscription utilisateur         OK                  Les validations fonctionnent
Connexion / déconnexion         OK                  Sessions créées et détruites
Catalogue vidéos                OK                  Liste correcte
Détail d'une vidéo              OK                  Lecture restreinte aux comptes valides
Paiement Stripe                 OK                  Redirections et stockage correct
Protection SQL                  OK                  Aucune faille détectée
Protection XSS                  OK                  Toutes les sorties sont échappées

## 4. Conclusion

Les tests montrent que le site OneSeat est fonctionnel et sécurisé. 
Toutes les fonctionnalités critiques ont été validées et aucun bug bloquant n'a été relevé. 