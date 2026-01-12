NETFISH - HTML/CSS skeleton (PHP project)

Beschrijving

Dit is een visuele skeleton van de NETFISH applicatie. Bestanden zijn PHP omdat de uiteindelijke applicatie in PHP komt, maar op dit moment bevatten de bestanden alleen HTML/CSS (geen backend- of database-logica).

Structuur (belangrijkste mappen)

- assets/css/style.css   - centrale stylesheet (Verdana, kleuren: zwart / wit / #f41313)
- assets/img/            - afbeeldingen (plaats hier logo's en covers)
- admin/                 - beheerderspagina's (add_video.php, manage.php)
- videos/                - video bekijkpagina (view.php)
- index.php              - startpagina
- login.php/register.php/forgot.php - formulieren (HTML/CSS only)

Hoe lokaal testen (XAMPP op Windows)

1. Zorg dat XAMPP draait (Apache).
2. Plaats deze projectmap in: C:\xampp\htdocs\Netfish
3. Open in je browser: http://localhost/Netfish/index.php

Noot

- De pagina's zijn visuele mockups. Voeg je eigen PHP, databaseconnectie, authenticatie en file-upload handling toe wanneer je klaar bent.
- Admin account (zoals afgesproken): gebruikersnaam "mboRijnland", wachtwoord "2c4s#" zal later ingebouwd moeten worden door jou in de auth-logic.

Volgende stappen (voor later)

- Implementeer authenticatie en sessies
- Voeg database (MySQL) toe voor users, videos, subscriptions
- Maak uploads veilig (validatie + opslag)
- Implementeer abonnementsbeheer en video-geschiedenis
