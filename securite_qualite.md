# OneSeat - Sécurité et qualité du code

## 1. Sécurité applicative

- Tous les mots de passe sont chiffrés avec 'password_hash()' (bcrypt). 
- Les requêtes SQL utilisent PDO avec des requêtes préparées. 
- Les données affichées passent par 'htmlspecialchars()' pour éviter les attaques XSS. 
- Les pages protégées vérifient la session utilisateur avant tout affichage. 
- Aucune donnée sensible (clé Stripe, mot de passe) n'est envoyée au navigateur. 

---

## 2. Validation des données

- Les champs sont validés côté serveur (email, mot de passe, date, etc.). 
- Le système empêche les doublons et les formats incorrects. 
- Les URL (slug, id) sont vérifiées avant affichage des pages. 

---

## 3. Gestion des erreurs

- Messages d'erreur clairs pour l'utilisateur, sans détails techniques. 
- Codes HTTP cohérents :
    - 404 : page introuvable
    - 403 : accès interdit
    - 500 : erreur serveur
- Les erreurs techniques sont enregistrées dans les logs PHP. 

---

## 4. Qualité du code

- Structure du projet : 
    - '/inc' : fichiers de configuration et fonctions globales
    - '/pages' : contenus des pages
    - '/public' : ressources accessibles (CSS, JS, images)
- Respect des conventions PHP 8 (typage, indentation, fonctions claires). 
- Les fonctions 'e()' et 'url()' garantissent la cohérence du code. 
- Code léger, clair et facile à maintenir. 

---

## 5. Accessibilité et performance 

- Design responsive avec Flexbox et Grid. 
- Contrastes de couleurs respectant les normes d'accessibilité. 
- Fichiers CSS et JS optimisés et chargés localement. 
- Aucune dépendance externe lourde. 

---

## 6. Conclusion

Le projet OneSeat respecte les bonnes pratiques de sécurité, de qualité et de performance. 
Le code est stable, maintenable et prêt pour un hébergement en production. 
Toutes les vérifications montrent que le site est fiable, rapide et sécurisé. 