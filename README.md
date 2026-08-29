# Abalo – Plattform

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue.js-35495E?style=for-the-badge&logo=vuedotjs&logoColor=4FC08D)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-316192?style=for-the-badge&logo=postgresql&logoColor=white)
![PrimeVue](https://img.shields.io/badge/PrimeVue-06b6d4?style=for-the-badge&logo=vuedotjs&logoColor=white)

<br>

![Abalo Preview](media/preview.gif)

## <img src="https://raw.githubusercontent.com/lucide-icons/lucide/main/icons/map-pin.svg" width="24" height="24" align="top"> Projektübersicht
Dieses Repository enthält den Quellcode für **Abalo**, eine prototypische E-Commerce-Plattform, die im Rahmen des Moduls **Datenbanken und Webtechnologien 2** an der FH Aachen entwickelt wurde. Das Projekt demonstriert den Aufbau einer modernen Webanwendung, von der initialen Datenbankstruktur bis hin zu reaktiven Frontend-Komponenten und Echtzeit-Kommunikation.

## <img src="https://raw.githubusercontent.com/lucide-icons/lucide/main/icons/wrench.svg" width="24" height="24" align="top"> Tech Stack
- **Backend:** Laravel, PHP, PostgreSQL
- **Frontend:** Vue.js 3, PrimeVue, Blade Templates, SCSS (Custom Glassmorphism UI)
- **Echtzeit-Kommunikation:** WebSockets (Laravel Reverb, Pusher)
- **Architektur & Tools:** RESTful API, Axios, Vite, MVC-Pattern

---

## <img src="https://raw.githubusercontent.com/lucide-icons/lucide/main/icons/rocket.svg" width="24" height="24" align="top"> Praktikums-Fortschritt (Meilensteine)

Im Laufe des 4.Semesters wurde das Projekt iterativ in fünf Praktika ausgebaut:

| Praktikum | Fokus | Kern-Implementierungen |
| :--- | :--- | :--- |
| **Praktikum 1** | **Basics & UI** | Erstellung von statischen Layouts mit HTML & CSS, Mockups der Artikelansicht. |
| **Praktikum 2** | **Backend MVC** | Setup Laravel, Routing, Controller, Query Builder & erste dynamische Blade-Templates. |
| **Praktikum 3** | **REST API & DOM** | Bereitstellung von API-Endpunkten, asynchrone Datenabfrage (AJAX/Fetch) und Vanilla JS Manipulation. |
| **Praktikum 4** | **Vue.js & Reaktivität** | Migration des Frontends zu Vue.js, Single File Components, State-Management (`ref`) & Axios. |
| **Praktikum 5** | **Echtzeit-Systeme** | Integration von WebSockets (Pub/Sub) via Laravel Reverb für Live-Benachrichtigungen & Polling. |

---

## <img src="https://raw.githubusercontent.com/lucide-icons/lucide/main/icons/sparkles.svg" width="24" height="24" align="top"> Post-Milestone Updates (AI-Assisted)
Nach der offiziellen Abgabe des letzten Praktikums wurde das Projekt mithilfe von **Antigravity Gemini Pro 3.1** eigenständig erweitert und massiv verfeinert:

* **UI/UX Refresh & Responsiveness:** Umfassende Modernisierung der Benutzeroberfläche (Glassmorphism-Effekte, Dark/Light Mode Toggle, responsive Mobile-Navigation mit Lucide Icons).
* **Vollständiges Auth-System:** Erfolgreiche Implementierung von Registrierung und Login inklusive sicherem Passwort-Hashing (bcrypt + Salt).
* **Kassen-System (Checkout):** Entwicklung einer dynamischen `/checkout`-Seite mit Warenkorb-Summenberechnung (API-gestützt) und einem stylischen Payment-Modal.
* **Admin Dashboard & Live-Events:** Geschützter Bereich für Administratoren (`admin`) inklusive eines Buttons, der über WebSockets ein globales "Wartungsmodus"-Banner bei allen aktiven Usern in Echtzeit einblendet.
* **Database Seeding:** Automatisierte Erstellung von Test-Benutzern und Dummy-Artikeln für ein reibungsloses lokales Setup.

---

## <img src="https://raw.githubusercontent.com/lucide-icons/lucide/main/icons/settings.svg" width="24" height="24" align="top"> Lokales Setup (Entwicklungsumgebung)

Folgende Schritte sind notwendig, um das Projekt lokal auf macOS oder Linux auszuführen:

**1. Repository klonen & Abhängigkeiten installieren**
```bash
git clone https://github.com/0x70776c/abalo.git
cd dbwt2-abalo
composer install
npm install
```

**2. Umgebungsvariablen konfigurieren**
```bash
cp .env.example .env
php artisan key:generate
```
*(Wichtig: Die Datenbank-Verbindung für PostgreSQL sowie die `VITE_REVERB_`-Ports in der `.env` entsprechend der lokalen Umgebung anpassen).*

**3. Datenbank & Testdaten migrieren**
Mit diesem Befehl wird die Datenbank frisch aufgesetzt und direkt mit unserem Test-Admin (`admin` / `admin`) sowie einigen Dummy-Artikeln befüllt:
```bash
php artisan migrate:fresh --seed
```

**4. Server & Dienste starten**
Für die vollständige Funktionalität (inklusive WebSockets) müssen drei Terminal-Instanzen parallel laufen:

```bash
# Terminal 1: Laravel Backend
php artisan serve

# Terminal 2: Vite Frontend Build
npm run dev

# Terminal 3: WebSocket Server (Reverb)
php artisan reverb:start --port=8080
```

---

## <img src="https://raw.githubusercontent.com/lucide-icons/lucide/main/icons/user.svg" width="24" height="24" align="top"> Autor
Entwickelt von **[0xLambda]** *Informatik, FH Aachen* , Readme by Gemini Pro 3.1(Additional features implemented independently after the university assignment.)
