FROM php:8.2-apache

WORKDIR /var/www/html

COPY . /var/www/html/

# Hardening konfigurasi PHP
RUN { \
      echo "expose_php = Off"; \
      echo "display_errors = Off"; \
      echo "log_errors = On"; \
      echo "allow_url_include = Off"; \
      echo "allow_url_fopen = Off"; \
      echo "open_basedir = /var/www/html:/tmp"; \
      echo "file_uploads = On"; \
      echo "upload_max_filesize = 2M"; \
      echo "post_max_size = 3M"; \
    } > /usr/local/etc/php/conf.d/99-security.ini

# Hardening konfigurasi Apache (mengurangi information disclosure & memblokir eksekusi di folder upload)
RUN { \
      echo "ServerTokens Prod"; \
      echo "ServerSignature Off"; \
      echo "<Directory /var/www/html>"; \
      echo "    Options -Indexes"; \
      echo "</Directory>"; \
      echo "<Directory /var/www/html/uploads_private>"; \
      echo "    Options -Indexes -ExecCGI"; \
      echo "    AllowOverride All"; \
      echo "    Require all denied"; \
      echo "</Directory>"; \
    } > /etc/apache2/conf-available/zz-security-hardening.conf \
    && a2enconf zz-security-hardening

RUN mkdir -p /var/www/html/uploads_private \
    && chown -R www-data:www-data /var/www/html/uploads_private \
    && chmod -R 755 /var/www/html \
    && chmod -R 750 /var/www/html/uploads_private

EXPOSE 80
