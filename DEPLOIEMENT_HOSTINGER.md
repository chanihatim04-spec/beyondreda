# Déploiement sur un VPS Hostinger

Architecture : **Docker** sur le VPS → conteneur `app` (Laravel 12 + Apache, non exposé) derrière **Caddy** qui gère le HTTPS (certificat Let's Encrypt automatique et renouvelé tout seul). Pas de base de données nécessaire (sessions et cache en fichiers).

```
Internet ──443/80──> Caddy (HTTPS) ──> app:80 (Laravel/Apache)
```

## 0. Prérequis

- Un VPS Hostinger (KVM 1 suffit) avec **Ubuntu 24.04** (hPanel → VPS → OS & Panel → *Ubuntu 24.04*, sans panel).
- Un nom de domaine.
- Une clé SSH sur votre PC. Si vous n'en avez pas (PowerShell) :
  ```powershell
  ssh-keygen -t ed25519
  ```
  La clé publique est dans `C:\Users\<vous>\.ssh\id_ed25519.pub`.

## 1. DNS

Dans la zone DNS du domaine (hPanel → Domaines → DNS) :

| Type | Nom | Valeur |
|------|-----|--------|
| A | `@` | IP du VPS |
| A | `www` | IP du VPS |

Supprimez les anciens enregistrements A/AAAA de `@` et `www` qui pointent ailleurs. La propagation peut prendre quelques minutes à quelques heures — le HTTPS ne marchera qu'une fois le DNS propagé.

## 2. Pousser le code sur GitHub

Sur votre PC, dans le projet : committez les nouveaux fichiers (`docker-compose.prod.yml`, `deploy/`, `.env.production.example`, `.gitattributes`…) et poussez.

> Le guide suppose que le code est sur la branche `main`. Le travail actuel est sur `beyond-reda-rebrand` : fusionnez-la dans `main`, ou remplacez `main` par le nom de la branche dans les commandes (`git clone -b beyond-reda-rebrand ...`).
>
> Si le dépôt GitHub est **privé**, il faudra une *deploy key* sur le VPS (étape 4).

## 3. Préparer le VPS (une seule fois)

Connectez-vous en root (mot de passe défini dans hPanel) :

```powershell
ssh root@IP_DU_VPS
```

Puis sur le VPS :

```bash
curl -fsSL https://raw.githubusercontent.com/bevvee/Iptv/main/deploy/setup-vps.sh -o setup-vps.sh
# (ou copiez le fichier avec scp si le dépôt est privé)
bash setup-vps.sh deploy "ssh-ed25519 AAAA...votre clé publique..."
```

Le script : met à jour le système, crée l'utilisateur `deploy` (sudo + votre clé SSH), installe Docker, active le pare-feu (22/80/443 seulement), fail2ban et les mises à jour de sécurité automatiques.

**Dans un AUTRE terminal**, vérifiez que vous entrez bien avec la clé :

```powershell
ssh deploy@IP_DU_VPS
```

Seulement si ça marche, désactivez root et les mots de passe :

```bash
sudo sed -i -E 's/^#?PermitRootLogin.*/PermitRootLogin no/; s/^#?PasswordAuthentication.*/PasswordAuthentication no/' /etc/ssh/sshd_config
sudo sshd -t && sudo systemctl restart ssh
```

> Hostinger propose aussi un pare-feu dans hPanel (VPS → Sécurité → Pare-feu) : si vous l'activez, autorisez 22, 80 et 443.

## 4. Récupérer le projet

En tant que `deploy` :

```bash
sudo mkdir -p /opt/beyond-reda && sudo chown deploy:deploy /opt/beyond-reda
git clone https://github.com/bevvee/Iptv.git /opt/beyond-reda
cd /opt/beyond-reda
```

Dépôt privé : `ssh-keygen -t ed25519 -f ~/.ssh/github_deploy -N ""`, ajoutez `~/.ssh/github_deploy.pub` dans GitHub → Repo → Settings → Deploy keys (lecture seule), puis clonez avec `git@github.com:bevvee/Iptv.git` (et `GIT_SSH_COMMAND="ssh -i ~/.ssh/github_deploy"`).

## 5. Configurer `.env`

```bash
cp .env.production.example .env
nano .env
```

À modifier obligatoirement :
- `APP_URL=https://votre-domaine.com`
- `DOMAIN=votre-domaine.com` (sans `https://`, sans `www`)
- `ACME_EMAIL=` votre email (pour Let's Encrypt)

`APP_KEY` est généré automatiquement au premier déploiement. Gardez `APP_DEBUG=false`.

## 6. Déployer

```bash
bash deploy/deploy.sh
```

Le script fait `git pull`, génère la clé, construit l'image, démarre `app` + `caddy` et met en cache la config Laravel. Ouvrez `https://votre-domaine.com` (le premier certificat peut prendre ~30 s).

## Mises à jour

Sur le PC : modifiez, committez, poussez. Puis sur le VPS :

```bash
cd /opt/beyond-reda && bash deploy/deploy.sh
```

## Commandes utiles

```bash
cd /opt/beyond-reda
docker compose -f docker-compose.prod.yml ps                 # état
docker compose -f docker-compose.prod.yml logs -f caddy      # HTTPS / certificats
docker compose -f docker-compose.prod.yml logs -f app        # Apache
docker compose -f docker-compose.prod.yml exec app tail -n 50 storage/logs/laravel-$(date +%F).log
docker compose -f docker-compose.prod.yml restart
```

Les messages du formulaire de contact sont écrits dans les logs Laravel (aucun email n'est envoyé).

## Dépannage

| Symptôme | Cause probable |
|----------|----------------|
| Caddy : `challenge failed` / pas de HTTPS | DNS pas encore propagé, ou ports 80/443 bloqués (pare-feu hPanel) |
| Page 500 | `.env` incomplet ; voir les logs `app` et `storage/logs` |
| CSS/images en `http://` | `APP_URL` doit être en `https://`, puis relancer `deploy.sh` |
| `permission denied` sur docker | Se déconnecter/reconnecter après `setup-vps.sh` (groupe docker) |
