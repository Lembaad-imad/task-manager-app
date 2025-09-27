Application Task Manager

Application full-stack de gestion de tâches construite avec Vue.js (frontend) et Laravel (backend), utilisant Pinia pour la gestion d’état, Axios pour les appels API et Pusher pour les notifications en temps réel.

Installation

Cloner le dépôt :

git clone https://github.com/Lembaad-imad/task-manager-app.git
cd task-manager-app

Configuration Backend

cd back-todo
composer install
cp .env.example .env
php artisan key:generate

Exécuter les migrations :

php artisan migrate

Lancer le serveur backend :

php artisan serve
