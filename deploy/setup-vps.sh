#!/usr/bin/env bash
# Préparation initiale d'un VPS Hostinger (Ubuntu 22.04/24.04). À lancer UNE fois, en root :
#   bash setup-vps.sh <utilisateur> "<clé publique SSH>"
set -euo pipefail

USER_NAME="${1:?Usage: setup-vps.sh <utilisateur> \"<cle publique ssh>\"}"
PUBKEY="${2:?Clé publique SSH manquante}"

export DEBIAN_FRONTEND=noninteractive
apt-get update && apt-get -y upgrade
apt-get install -y ca-certificates curl git ufw fail2ban unattended-upgrades

# --- Utilisateur de déploiement avec sudo + clé SSH ---
if ! id "$USER_NAME" >/dev/null 2>&1; then
  adduser --disabled-password --gecos "" "$USER_NAME"
fi
usermod -aG sudo "$USER_NAME"
install -d -m 700 -o "$USER_NAME" -g "$USER_NAME" "/home/$USER_NAME/.ssh"
grep -qxF "$PUBKEY" "/home/$USER_NAME/.ssh/authorized_keys" 2>/dev/null \
  || echo "$PUBKEY" >> "/home/$USER_NAME/.ssh/authorized_keys"
chown "$USER_NAME:$USER_NAME" "/home/$USER_NAME/.ssh/authorized_keys"
chmod 600 "/home/$USER_NAME/.ssh/authorized_keys"

# --- Docker (dépôt officiel) ---
if ! command -v docker >/dev/null; then
  curl -fsSL https://get.docker.com | sh
fi
usermod -aG docker "$USER_NAME"

# --- Pare-feu : SSH + HTTP/HTTPS uniquement ---
ufw default deny incoming
ufw default allow outgoing
ufw allow OpenSSH
ufw allow 80/tcp
ufw allow 443/tcp
ufw allow 443/udp
ufw --force enable

# --- Mises à jour de sécurité automatiques + fail2ban ---
dpkg-reconfigure -f noninteractive unattended-upgrades
systemctl enable --now fail2ban

echo
echo "OK. Testez d'abord la connexion :  ssh $USER_NAME@<IP_VPS>"
echo "Ensuite seulement, désactivez le login root/mot de passe (voir guide, étape 3)."
