# Eszköznyilvántartó és Szerződéskezelő REST API

Modern backend alkalmazás **szerződések** és **eszközök** kapcsolatának kezelésére, tiszta architektúrával (**Clean Code / SOLID**) és teljes Docker alapú futtatási környezettel.

A rendszer főbb jellemzői:

* Docker-alapú, azonnal indítható környezet
* REST API végpontok
* Automatikus API forgalom naplózás (Audit Log)
* Integrációs (Feature) tesztek
* OpenAPI / Swagger dokumentáció
* HTTP Basic Auth védelem a dokumentációhoz
* Eszközök és szerződések N:N kapcsolatai
* Validáció gyári szám (serial number) alapján

---

# 🚀 Gyors indítás

Ha a projektet már korábban klónoztad, vagy egy másik fejlesztő szeretné elindítani:

## 1. Legfrissebb kód letöltése és konténerek indítása

```bash
# Legfrissebb módosítások letöltése
git pull

# Docker konténerek indítása
docker-compose up -d

# PHP függőségek telepítése
docker-compose exec app composer install
```

---

## 2. Alkalmazás és adatbázis inicializálása

```bash
# Adatbázis migrációk futtatása
docker-compose exec app php artisan migrate

# Teszt adatbázis létrehozása
docker-compose exec db mysql -u root -proot_password -e "CREATE DATABASE IF NOT EXISTS testing;"

# Jogosultságok megadása
docker-compose exec db mysql -u root -proot_password -e "GRANT ALL PRIVILEGES ON testing.* TO 'laravel_user'@'%'; FLUSH PRIVILEGES;"

# Swagger dokumentáció generálása
docker-compose exec app php artisan l5-swagger:generate
```

---

# 📖 API Dokumentáció (Swagger UI)

Az alkalmazás indulása után az API dokumentáció elérhető:

**URL:**

```text
http://localhost:8080/api/documentation
```

## Védelem

**HTTP Basic Authentication**

---

# 🧪 Gyors teszt parancsok (Cheat Sheet)

Az alábbi parancsokkal gyorsan ellenőrizhető a rendszer működése.

---

# 1. Eszközök (Devices)

## Új eszköz létrehozása

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->post('http://nginx/api/devices', ['brand' => 'Dell', 'model' => 'Latitude 5540', 'type_name' => 'Dell Latitude Laptop'])->json());"
```

## Eszközök listázása

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->get('http://nginx/api/devices')->json());"
```

## Eszköz lekérése ID alapján

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->get('http://nginx/api/devices/1')->json());"
```

## Eszköz módosítása

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->put('http://nginx/api/devices/1', ['brand' => 'Dell', 'model' => 'Latitude 5540', 'type_name' => 'Dell Fejlesztői Laptop'])->json());"
```

---

# 2. Szerződések (Contracts)

## Új szerződés létrehozása

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->post('http://nginx/api/contracts', ['contract_number' => 'CON-2026-0001', 'title' => 'Irodai Eszköz Bérlet', 'client_name' => 'Teszt Kft.', 'signed_at' => '2026-06-24'])->json());"
```

## Szerződések listázása

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->get('http://nginx/api/contracts')->json());"
```

## Egy szerződés részletei

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->get('http://nginx/api/contracts/1')->json());"
```

## Szerződés módosítása

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->put('http://nginx/api/contracts/1', ['contract_number' => 'CON-2026-0001', 'title' => 'Módosított Irodai Bérlet', 'client_name' => 'Teszt Kft.', 'signed_at' => '2026-06-24'])->json());"
```

---

# 3. Összerendelések (N:N Kapcsolatok)

## Eszköz hozzárendelése szerződéshez

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->post('http://nginx/api/contracts/1/devices', ['device_type_id' => 1, 'serial_number' => 'DELL-SN-2026-XYZ'])->json());"
```

## Duplikált serial number validáció teszt

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->post('http://nginx/api/contracts/1/devices', ['device_type_id' => 1, 'serial_number' => 'DELL-SN-2026-XYZ'])->json());"
```

## Eszköz eltávolítása szerződésből

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->withBody(json_encode(['serial_number' => 'DELL-SN-2026-XYZ']), 'application/json')->delete('http://nginx/api/contracts/1/devices')->json());"
```

---

# 4. Törlések (Clean-up)

## Szerződés törlése

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->delete('http://nginx/api/contracts/1')->status());"
```

## Eszköz törlése

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->delete('http://nginx/api/devices/1')->status());"
```

---

# 5. Hibakezelés és Audit Log

## 404-es hibateszt

```bash
docker-compose exec app php artisan tinker --execute="print_r(Http::withHeaders(['Accept' => 'application/json'])->get('http://nginx/api/contracts/999')->json());"
```

## Legutóbbi audit logok ellenőrzése

```bash
docker-compose exec app php artisan tinker --execute="print_r(App\Models\ApiLog::latest()->take(3)->get()->toArray());"
```

---

# 🧪 Automatizált integrációs tesztek

A projekt beépített **PHPUnit Feature tesztekkel** rendelkezik.

A tesztek külön `testing` adatbázisban futnak, így a fejlesztői adatok érintetlenek maradnak.

## Futtatás:

```bash
docker-compose exec app php artisan test
```

---

# 🧹 Karbantartási parancsok

## Adatbázis teljes újraépítése

```bash
docker-compose exec app php artisan migrate:fresh
```

## Cache törlése

```bash
docker-compose exec app php artisan optimize:clear
```

## Konténerek leállítása

```bash
docker-compose down
```

---

# 📌 Megjegyzés

A projekt teljesen Dockerizált, így lokális PHP vagy MySQL telepítés nem szükséges.

Elég:

* Docker
* Docker Compose
* Git

és az alkalmazás azonnal indítható.
