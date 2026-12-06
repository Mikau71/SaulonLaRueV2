# Configuration de l’administration

L’accès est disponible depuis le lien discret « Administration » en bas de page ou directement sur `/admin/login.php`. Il n’existe aucun compte par défaut ni inscription publique.

Les identifiants sont lus dans `storage/admin.properties.php`. Copiez `storage/admin.properties.example.php` vers ce nom et remplissez les deux propriétés :

- `username` : identifiant administrateur.
- `password_hash` : résultat de `password_hash()` pour le mot de passe, jamais le mot de passe en clair.

Pour générer le hash sur un serveur PHP :

```sh
php -r "echo password_hash('choisissez-un-mot-de-passe-long', PASSWORD_DEFAULT), PHP_EOL;"
```

Le fichier `storage/admin.properties.php` est ignoré par Git. Gardez-le privé et ne le publiez pas.

Chaque actualité peut inclure une photo JPEG, PNG ou WebP de 8 Mo maximum. Les trois actualités les plus récentes apparaissent sur la page d’accueil. Les photos ajoutées dans la section « Photos » restent dans la galerie de la page Actualités.

Le dossier `storage/` et le dossier `uploads/` doivent être accessibles en écriture par PHP et conservés lors des déploiements. Le contenu éditorial est dans `storage/site-content.json`; les PDF et images sont enregistrés dans `uploads/`. Les téléversements acceptent uniquement les PDF, JPEG, PNG et WebP, avec une limite de taille affichée dans le formulaire.

Utilisez HTTPS en production : le cookie de session devient alors `Secure`, reste `HttpOnly` et utilise `SameSite=Lax`. PHP 7.3 ou ultérieur est requis.

Pour lancer le serveur PHP en local : 
php -S localhost:8000
