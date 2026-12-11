#!/usr/bin/env bash
# =====================================================================
# Hermagas SL - Instalar o actualizar la web en el servidor de Oracle Cloud
#
# Servidor: máquina virtual «Always Free» de Oracle Cloud con Ubuntu 24.04.
# Lo deja todo como nuestro XAMPP, pero en Linux: Apache + PHP + MariaDB,
# con HTTPS (Let's Encrypt), cortafuegos y copias de seguridad diarias.
#
# Uso, desde la carpeta donde se han subido web/, hermagas.sql y este fichero:
#     sudo bash instalar-oracle.sh          instala, o actualiza la web
#     sudo bash instalar-oracle.sh --bd     además vuelve a cargar la base
#                                           de datos (BORRA pedidos, clientes...)
# Con dominio propio (si un día se compra hermagas.es):
#     sudo DOMINIO=hermagas.es bash instalar-oracle.sh
#
# Se puede ejecutar las veces que haga falta: lo que ya está hecho no lo
# repite. Las contraseñas que crea las guarda en /root/hermagas-claves.txt
# (solo las lee el administrador del servidor) y no salen en pantalla.
# Explicado en el SP6 (apartado «Contratar el hosting y alojar la web»)
# y en la guía del equipo.
# =====================================================================
set -euo pipefail

if [[ $EUID -ne 0 ]]; then
  echo "Hay que ejecutarlo con sudo:  sudo bash $0"
  exit 1
fi

ORIGEN="$(cd "$(dirname "$0")" && pwd)"   # donde se subieron los ficheros
DESTINO=/var/www/hermagas                   # carpeta que sirve Apache
CLAVES=/root/hermagas-claves.txt
CARGAR_BD=no
[[ "${1:-}" == "--bd" ]] && CARGAR_BD=si

paso() { echo; echo "==> $1"; }

[[ -d "$ORIGEN/web" ]] || { echo "Falta la carpeta web/ junto a este fichero."; exit 1; }
[[ -f "$ORIGEN/hermagas.sql" ]] || { echo "Falta hermagas.sql junto a este fichero."; exit 1; }

# ---------------------------------------------------------------------
paso "1. Programas: Apache, PHP, MariaDB y Certbot (HTTPS)"
export DEBIAN_FRONTEND=noninteractive
apt-get update -q
apt-get install -y -q apache2 mariadb-server php libapache2-mod-php php-mysql php-mbstring \
  certbot python3-certbot-apache rsync curl openssl
# La hora de España: los pedidos y los mensajes se guardan con su fecha
timedatectl set-timezone Europe/Madrid
systemctl restart mariadb   # MariaDB lee la zona horaria al arrancar

# ---------------------------------------------------------------------
paso "2. Cortafuegos del propio servidor: abrir la web (80 y 443)"
# Las imágenes de Ubuntu de Oracle traen reglas de iptables que solo dejan
# entrar por SSH (22). Además de esto hay que abrir los dos puertos en la
# «Security List» de la red, desde la consola web de Oracle.
for puerto in 80 443; do
  iptables -C INPUT -p tcp --dport "$puerto" -m state --state NEW -j ACCEPT 2>/dev/null \
    || iptables -I INPUT 1 -p tcp --dport "$puerto" -m state --state NEW -j ACCEPT
done
if command -v netfilter-persistent >/dev/null; then netfilter-persistent save; fi

# ---------------------------------------------------------------------
paso "3. Dirección de la web"
IP="$(curl -fsS https://api.ipify.org)"
# Sin dominio comprado se usa sslip.io: un servicio gratuito que hace que
# 1-2-3-4.sslip.io apunte a la IP 1.2.3.4. Así hay un nombre al que dar
# un certificado HTTPS, cosa que con la IP sola no se puede.
DOMINIO="${DOMINIO:-${IP//./-}.sslip.io}"
echo "IP pública: $IP   Dirección: $DOMINIO"

# ---------------------------------------------------------------------
paso "4. Base de datos"
# Claves al azar, creadas la primera vez y guardadas para las siguientes.
# La de la pasarela firma las respuestas del «banco» simulado: si cambiara,
# los pagos a medias dejarían de valer.
if [[ ! -f "$CLAVES" ]]; then
  umask 077
  {
    echo "CLAVE_BD=$(openssl rand -hex 16)"
    echo "CLAVE_PASARELA=$(openssl rand -hex 32)"
  } > "$CLAVES"
  umask 022
fi
# shellcheck disable=SC1090
source "$CLAVES"

if [[ -z "$(mysql -N -e "SHOW DATABASES LIKE 'hermagas'")" ]]; then
  echo "La base de datos no existe: se carga hermagas.sql."
  mysql < "$ORIGEN/hermagas.sql"
elif [[ "$CARGAR_BD" == si ]]; then
  echo "Se vuelve a cargar hermagas.sql (se borran los datos que hubiera)."
  mysql < "$ORIGEN/hermagas.sql"
else
  echo "La base de datos ya existe: no se toca (para cargarla de nuevo: --bd)."
fi
# Usuario propio para la web, solo con lo que necesita: leer y escribir
# filas. No puede borrar tablas ni crear otras (MariaDB solo deja entrar
# desde el propio servidor: el puerto 3306 no está abierto).
mysql -e "CREATE USER IF NOT EXISTS 'hermagas'@'localhost' IDENTIFIED BY '$CLAVE_BD';
          ALTER USER 'hermagas'@'localhost' IDENTIFIED BY '$CLAVE_BD';
          GRANT SELECT, INSERT, UPDATE, DELETE ON hermagas.* TO 'hermagas'@'localhost';"

# ---------------------------------------------------------------------
paso "5. Ficheros de la web en $DESTINO"
mkdir -p "$DESTINO"
# --delete quita lo que ya no está en web/, salvo lo que solo existe en el
# servidor: config.local.php y las fotos que sube el Administrador.
# Nunca se copia un .php dentro de img/subidas.
rsync -a --delete \
  --exclude 'php/config.local.php' \
  --exclude 'img/subidas/*' \
  "$ORIGEN/web/" "$DESTINO/"
rsync -a --exclude '*.php' "$ORIGEN/web/img/subidas/" "$DESTINO/img/subidas/"

# config.local.php: lo que cambia respecto al XAMPP (php/config.php).
# 'localhost' hace que PHP hable con MariaDB por su conector interno.
cat > "$DESTINO/php/config.local.php" <<FIN
<?php
/* Hecho por servidor/instalar-oracle.sh: no se edita a mano ni se sube a git */
return [
  'bd' => [
    'servidor' => 'localhost',
    'nombre'   => 'hermagas',
    'usuario'  => 'hermagas',
    'clave'    => '$CLAVE_BD',
  ],
  'depuracion' => false,
  /* El primero es el que se usa si alguien llega con otro nombre */
  'dominios' => ['$DOMINIO'],
  'pasarela_clave' => '$CLAVE_PASARELA',
];
FIN

# Dueños y permisos: Apache (www-data) solo puede escribir en img/subidas
chown -R root:root "$DESTINO"
chown -R www-data:www-data "$DESTINO/img/subidas"
chown root:www-data "$DESTINO/php/config.local.php"
chmod 640 "$DESTINO/php/config.local.php"

# ---------------------------------------------------------------------
paso "6. PHP y Apache"
# Fotos de hasta 5 MB y hasta 8 por máquina (php/panel.php); sin decir la
# versión de PHP en las respuestas; hora de España.
for carpeta in /etc/php/*/apache2/conf.d; do
  cat > "$carpeta/99-hermagas.ini" <<'FIN'
upload_max_filesize = 5M
post_max_size = 48M
expose_php = Off
date.timezone = Europe/Madrid
FIN
done

# El sitio se escribe solo la primera vez: después, Certbot le añade el
# paso a HTTPS y no hay que pisarlo.
SITIO=/etc/apache2/sites-available/hermagas.conf
if [[ ! -f "$SITIO" ]]; then
  cat > "$SITIO" <<FIN
<VirtualHost *:80>
  ServerName $DOMINIO
  DocumentRoot $DESTINO
  # AllowOverride All: para que valgan nuestros .htaccess (sin listado de
  # carpetas, ficheros con punto prohibidos, nada ejecutable en img/subidas)
  <Directory $DESTINO>
    AllowOverride All
    Require all granted
  </Directory>
  ErrorLog \${APACHE_LOG_DIR}/hermagas-error.log
  CustomLog \${APACHE_LOG_DIR}/hermagas-acceso.log combined
</VirtualHost>
FIN
fi
# Que Apache no diga su versión en las cabeceras
sed -i 's/^ServerTokens .*/ServerTokens Prod/; s/^ServerSignature .*/ServerSignature Off/' \
  /etc/apache2/conf-available/security.conf
a2ensite -q hermagas
a2dissite -q 000-default || true
systemctl reload apache2 || systemctl restart apache2

# ---------------------------------------------------------------------
paso "7. HTTPS con Let's Encrypt"
# Certificado gratuito de 90 días que Certbot renueva solo. Si falla (por
# ejemplo, los puertos aún no están abiertos en la Security List), la web
# funciona por http y basta con volver a ejecutar este fichero.
if certbot --apache -d "$DOMINIO" --non-interactive --agree-tos \
     --register-unsafely-without-email --redirect --keep-until-expiring; then
  URL="https://$DOMINIO"
else
  echo "AVISO: no se pudo sacar el certificado. Revisar la Security List (puertos 80 y 443)."
  URL="http://$DOMINIO"
fi

# ---------------------------------------------------------------------
paso "8. Copia de seguridad diaria"
# Cada noche: la base de datos y las fotos subidas, en /var/backups/hermagas.
# Se guardan 14 días.
cat > /etc/cron.daily/hermagas-copia <<'FIN'
#!/bin/sh
set -e
mkdir -p /var/backups/hermagas
chmod 700 /var/backups/hermagas
dia=$(date +%F)
mysqldump --single-transaction hermagas | gzip > /var/backups/hermagas/bd-$dia.sql.gz
tar -czf /var/backups/hermagas/fotos-$dia.tar.gz -C /var/www/hermagas/img subidas
find /var/backups/hermagas -type f -mtime +14 -delete
FIN
chmod 755 /etc/cron.daily/hermagas-copia

# ---------------------------------------------------------------------
echo
echo "Listo. La web está en:  $URL"
