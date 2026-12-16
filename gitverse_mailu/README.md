# Mailu: php-cat.com + php-cat.ru

Отдельный Compose-проект бесплатного почтового сервера Mailu. Все почтовые данные размещаются на сервере в `/home2/maillu`. Веб-панель и Roundcube идут через существующий Caddy; SMTP и IMAP обслуживает Mailu напрямую.

## Перед запуском

1. В `mailu.env` замените `SECRET_KEY` уникальным случайным значением минимум 16 байт. Например, на сервере: `openssl rand -hex 24`.
2. Убедитесь, что Docker-сеть называется `laravel`, а Caddy подключён к ней. Caddy должен разрешать сетевой alias `front`.
3. Добавьте блок из `Caddyfile.mailu.example` в активный Caddyfile и перезагрузите Caddy.
4. Откройте входящие TCP-порты 25, 465, 587, 110, 995, 143, 993, 4190. Для исходящей доставки нужен исходящий TCP 25. Некоторые хостинги блокируют порт 25 — проверьте это у провайдера.
5. Создайте DNS-записи из раздела ниже.

## Размещение на сервере

Скопируйте содержимое `gitverse_mailu` в `/home2/maillu` на сервере, сохранив `.env`, `mailu.env` и `docker-compose.yml` в корне `/home2/maillu`. Затем:

```sh
cd /home2/maillu
docker compose config
docker compose up -d
```

Compose-файл использует `/home2/maillu` для постоянных данных. Каталоги `mailu/*` в Git — только заглушки структуры проекта; на сервере данные фактически окажутся в `/home2/maillu/{certs,data,dkim,filter,mail,overrides,redis,webmail}`.

## Первый администратор

```sh
docker compose exec admin flask mailu user add postmaster@php-cat.com
docker compose exec admin flask mailu admin add postmaster@php-cat.com
```

Перейдите по выданной одноразовой ссылке, задайте пароль и войдите на `https://mail.php-cat.com`. В панели добавьте домен `php-cat.ru`, затем создавайте ящики и переадресации.

## DNS

Пусть `SERVER_IP` — публичный IPv4 сервера:

- `mail.php-cat.com A SERVER_IP`; добавляйте AAAA только если IPv6 сервера настроен и доступен извне.
- `php-cat.com MX 10 mail.php-cat.com.`
- `php-cat.ru MX 10 mail.php-cat.com.`
- SPF TXT для каждого домена: `v=spf1 mx -all` (объедините с существующим SPF; на домен должна быть одна SPF-запись).
- PTR/rDNS адреса сервера настройте у хостинг-провайдера на `mail.php-cat.com`.
- DKIM TXT для обоих доменов создайте по селектору и ключу, которые Mailu покажет после добавления домена.
- DMARC TXT на `_dmarc.php-cat.com` и `_dmarc.php-cat.ru`. Для начала можно использовать `v=DMARC1; p=none; rua=mailto:dmarc@php-cat.com`, затем ужесточить политику после проверки отчётов.

## TLS

`TLS_FLAVOR=mail` рассчитан на внешний HTTPS reverse proxy. HTTPS веб-интерфейса обслуживает Caddy. Для TLS SMTP/IMAP положите сертификат и ключ для `mail.php-cat.com` в `/home2/maillu/certs` с именами, которые ожидает выбранная версия Mailu, либо настройте соответствующие параметры сертификата. Не публикуйте SMTP/IMAP до настройки сертификата.
