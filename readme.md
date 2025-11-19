# Gestionnaire de tâches 

Une application web de "To-Do List" moderne développée en **PHP 8** et **MySQL**.  
L'interface reprend les codes visuels des réseaux sociaux (fil d'actualité, cartes, design épuré) pour rendre la gestion des tâches plus agréable.

## 📋 Fonctionnalités

- **Création de tâches** : Titre et description (comme un post).
- **Fil d'actualité** : Affichage des tâches de la plus récente à la plus ancienne.
- **Interaction** : Marquer une tâche comme terminée (elle se grise et se barre).
- **Responsive** : S'adapte aux mobiles et ordinateurs.
- **Architecture** : Code propre, sécurisé (PDO, requêtes préparées) et conteneurisé.

## 🐳 Installation via Docker

### 1. Installer le projet
```bash
git clone git@github.com:VOTRE_PSEUDO/projet-gestion-taches.git
cd projet-gestion-taches
docker compose up -d --build