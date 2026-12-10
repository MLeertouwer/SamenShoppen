# 🛒 Samenshoppen - Laravel Applicatie

Welkom bij de repository van **Samenshoppen**. Dit project is een Laravel-webapplicatie met een beheerdersdashboard, ledenbeheer, ritten-systeem en een Tikkie sandbox webhook-integratie.

---

## 🔗 Repository
Je kunt het project clonen vanaf GitHub:
https://github.com/MLeertouwer/SamenShoppen.git

---

## ⚙️ Systeemvereisten

Zorg ervoor dat de volgende software op je computer is geïnstalleerd:
- PHP (versie 8.2 of hoger)
- Composer (PHP-pakketbeheerder)
- Node.js & NPM
- MySQL Workbench (of een vergelijkbare MySQL-databaseomgeving)
- Git

---

## 🚀 Lokale Installatie

Volg deze stappen om het project lokaal op te starten:

1. Clone de repository:
   git clone https://github.com/MLeertouwer/SamenShoppen.git
   cd SamenShoppen

2. Installeer de PHP-dependencies:
   composer install

3. Kopieer het configuratiebestand:
   cp .env.example .env

4. Genereer een unieke Application Key:
   php artisan key:generate

5. Configureer de Database (MySQL Workbench):
   Maak een nieuwe lege database aan in MySQL Workbench (bijvoorbeeld genaamd `samenshoppen`). Open daarna je `.env`-bestand en pas de database-instellingen aan:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=samenshoppen
   DB_USERNAME=root
   DB_PASSWORD=jouw_wachtwoord

6. Voer de database migraties uit:
   php artisan migrate --seed

7. Voer de development server uit (nodig voor frontend assets/ritten):
   php artisan serve
   *(Optioneel in een apart terminalvenster voor Vite/frontend: npm run dev)*

---

## 🔑 API Configuratie & Sleutels

Voeg de volgende configuraties toe aan je `.env`-bestand om Stripe en de Tikkie Sandbox-integratie direct werkend te hebben:

STRIPE_KEY=pk_test_51UNrGD5qT2SZod9KUBkC5MH2i3rO1t5a3vjDO07GgoEhtdh2QthfKU26CePgspRoFLB132AI6izlDoSSqfh4ucV0003GzF3DXq
STRIPE_SECRET=sk_test_51UNrGD5qT2SZod9K4jur6sMMkrhqtriomRgTR6gQFMhpvAbFsFvts0apHYqvHJ949bcxXqHHEiLwgFlAYfzVegqU00VlccefTy

TIKKIE_API_KEY=c0rr6zPR60kd5giLcOBw8UDGc8yj4FH3
TIKKIE_APP_TOKEN=5aec44e9-c1d2-47a7-95cd-7f12a11c281b

---

## 📡 Webhook & Tikkie Integratie Testen

Voor het testen van de Tikkie-betaalstatus via webhooks kun je gebruikmaken van een Ngrok-tunnel of de lokale route. 

Handmatig een webhook simuleren via cURL / PowerShell:
curl.exe -X POST "http://127.0.0.1:8000/tikkie/webhook" -H "Content-Type: application/json" -d '{"paymentRequestToken": "JOUW_TOKEN_HIER"}'