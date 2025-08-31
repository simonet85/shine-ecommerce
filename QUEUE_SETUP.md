# 🚀 Guide de Configuration des Queues Laravel

## 📋 Vue d'ensemble

Le système de notifications utilise les queues Laravel pour traiter les notifications programmées de manière asynchrone. Voici comment configurer et utiliser ce système.

## ⚙️ Configuration

### 1. Configuration des Queues

#### Option A: Mode Database (Recommandé pour le développement)

```bash
# Dans le fichier .env
QUEUE_CONNECTION=database
```

#### Option B: Mode Redis (Recommandé pour la production)

```bash
# Dans le fichier .env
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

### 2. Tables de Base de Données

```bash
# Créer la table jobs (déjà fait)
php artisan queue:table
php artisan migrate
```

## 🔧 Commandes Artisan

### 1. Traitement des Notifications Programmées

```bash
# Traiter manuellement les notifications programmées
php artisan notifications:process-scheduled
```

### 2. Worker de Queue

```bash
# Démarrer le worker de queue (mode continu)
php artisan queue:work

# Traiter un seul job puis s'arrêter
php artisan queue:work --once

# Traiter avec un délai entre les jobs
php artisan queue:work --sleep=3

# Traiter avec un timeout
php artisan queue:work --timeout=60
```

### 3. Scheduler (Traitement Automatique)

```bash
# Démarrer le scheduler en mode continu
php artisan schedule:work

# Exécuter le scheduler une fois
php artisan schedule:run
```

## 🏃‍♂️ Modes d'Exécution

### Mode Développement

#### Terminal 1: Worker de Queue

```bash
php artisan queue:work
```

#### Terminal 2: Scheduler

```bash
php artisan schedule:work
```

### Mode Production

#### Option A: Cron Job (Recommandé)

Ajoutez cette ligne à votre crontab :

```bash
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

#### Option B: Supervisor (Pour les workers)

Créez un fichier de configuration supervisor :

```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/your/project/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/path/to/your/project/storage/logs/worker.log
```

## 📊 Monitoring

### 1. Vérifier les Jobs en Queue

```bash
# Voir les jobs en attente
php artisan queue:monitor

# Voir les jobs échoués
php artisan queue:failed
```

### 2. Logs

Les logs des notifications sont dans :

```
storage/logs/laravel.log
```

### 3. Base de Données

```sql
-- Voir les jobs en attente
SELECT * FROM jobs;

-- Voir les notifications envoyées
SELECT * FROM notifications WHERE sent_at IS NOT NULL;
```

## 🔄 Fonctionnement du Système

### 1. Création d'une Notification

-   L'utilisateur crée une notification via `/admin/notifications`
-   Si la notification est programmée pour maintenant ou dans le passé, elle est immédiatement dispatchée

### 2. Traitement Automatique

-   Le scheduler exécute `notifications:process-scheduled` toutes les minutes
-   Cette commande trouve les notifications programmées non envoyées
-   Chaque notification est dispatchée comme un job

### 3. Exécution des Jobs

-   Le worker de queue traite les jobs un par un
-   Chaque job marque la notification comme envoyée (`sent_at`)
-   Les logs sont créés pour le suivi

## 🛠️ Dépannage

### Problèmes Courants

#### 1. Jobs qui ne s'exécutent pas

```bash
# Vérifier que le worker fonctionne
php artisan queue:work --once

# Vérifier les jobs en attente
php artisan queue:monitor
```

#### 2. Scheduler qui ne fonctionne pas

```bash
# Tester le scheduler manuellement
php artisan schedule:run

# Vérifier la configuration cron
crontab -l
```

#### 3. Notifications non envoyées

```bash
# Vérifier les notifications programmées
php artisan tinker
>>> App\Models\Notification::where('active', true)->whereNotNull('scheduled_at')->where('scheduled_at', '<=', now())->whereNull('sent_at')->get()
```

### Commandes Utiles

```bash
# Redémarrer les workers
php artisan queue:restart

# Vider la queue
php artisan queue:flush

# Relancer les jobs échoués
php artisan queue:retry all
```

## 📝 Exemples d'Utilisation

### 1. Créer une Notification Immédiate

```php
$notification = Notification::create([
    'title' => 'Promotion Flash',
    'message' => '20% de réduction sur tous les produits !',
    'type' => 'promotion',
    'target_audience' => 'all',
    'active' => true,
    // Pas de scheduled_at = envoi immédiat
]);

SendNotification::dispatch($notification);
```

### 2. Créer une Notification Programmée

```php
$notification = Notification::create([
    'title' => 'Maintenance Planifiée',
    'message' => 'Le site sera en maintenance demain à 2h du matin',
    'type' => 'system',
    'target_audience' => 'all',
    'scheduled_at' => now()->addDay()->setTime(2, 0),
    'active' => true,
]);
// Le scheduler la traitera automatiquement
```

## 🎯 Bonnes Pratiques

1. **Toujours utiliser les queues** pour les opérations longues
2. **Configurer le monitoring** pour détecter les problèmes
3. **Utiliser Supervisor** en production pour la fiabilité
4. **Tester régulièrement** le système avec des notifications de test
5. **Surveiller les logs** pour détecter les erreurs

## 🔗 Ressources

-   [Documentation Laravel Queues](https://laravel.com/docs/10.x/queues)
-   [Documentation Laravel Scheduling](https://laravel.com/docs/10.x/scheduling)
-   [Documentation Supervisor](http://supervisord.org/)
