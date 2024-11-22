# 🚀 So Booth Paris - Environnement de Développement Dockerisé

Bienvenue dans le dépôt de **So Booth Paris**. Ce projet utilise Laravel pour le backend, Vue.js avec Vite pour le frontend, et est entièrement dockerisé pour un environnement de développement et de production efficace.

---

## 📋 Prérequis

Assurez-vous d'avoir les éléments suivants installés sur votre machine :
- [Docker](https://www.docker.com/)
- [Docker Compose](https://docs.docker.com/compose/)
- [Make](https://www.gnu.org/software/make/) (Optionnel mais recommandé pour simplifier les commandes)

---

## 🚀 Installation

### Étape 1 : Cloner le dépôt
```bash
git clone https://github.com/votre-utilisateur/votre-repo.git
cd votre-repo
```

### Étape 2 : Configuration des variables d'environnement
Copiez le fichier `.env.example` pour créer votre fichier `.env` :
```bash
cp .env.example .env
```
Modifiez les variables selon vos besoins.

---

## 🛠 Commandes Makefile

Le projet utilise un **Makefile** pour simplifier les tâches courantes. Voici les commandes disponibles :

### ⚙️ Gestion des conteneurs Docker
| Commande       | Description                                                  |
|----------------|--------------------------------------------------------------|
| `make build`   | Build les conteneurs Docker avec `--no-cache`.               |
| `make up`      | Démarre tous les conteneurs en arrière-plan.                 |
| `make start`   | Démarre les conteneurs déjà créés.                           |
| `make stop`    | Arrête les conteneurs sans les supprimer.                    |
| `make down`    | Supprime tous les conteneurs, réseaux et volumes associés.   |
| `make status`  | Vérifie l'état des conteneurs.                               |

### 🖥 Gestion de Laravel
| Commande             | Description                                          |
|----------------------|------------------------------------------------------|
| `make migrate`       | Exécute les migrations de la base de données.        |
| `make seed`          | Exécute les seeders de la base de données.           |
| `make create-user`   | Crée un utilisateur administrateur (basé sur le `.env`). |
| `make composer-update` | Met à jour les dépendances PHP avec Composer.     |

### 🌐 Gestion du Frontend (Node.js)
| Commande          | Description                                       |
|-------------------|---------------------------------------------------|
| `make npm-install`| Installe les dépendances npm.                     |
| `make npm-dev`    | Lance le serveur de développement Vite.           |
| `make npm-build`  | Compile les assets pour la production.            |

### ⚡ Commandes combinées
| Commande         | Description                                                            |
|------------------|------------------------------------------------------------------------|
| `make setup`     | Configure l'environnement de développement (Build, Up, Composer, NPM).|
| `make first-setup` | Configure l'environnement + Migrations + Création d'utilisateur.    |

### 🧹 Nettoyage
| Commande         | Description                                   |
|------------------|-----------------------------------------------|
| `make clean`     | Supprime les volumes et conteneurs orphelins. |

---

## 💡 Notes Importantes
- Si vous rencontrez des problèmes avec les conteneurs, utilisez `make clean` pour tout réinitialiser.
- En cas de modification des variables dans le fichier `.env`, redémarrez les conteneurs avec `make down && make up`.

## 🛠 Contribution
Les contributions sont les bienvenues ! N'hésitez pas à soumettre des issues ou des pull requests.

## 📄 Licence
Ce projet est sous licence [MIT](LICENSE).
