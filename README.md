# Bokmalen

En fullstack-applikation byggd i vanilla PHP där användare kan skapa och dela boktankar kring böcker de läst.

Projektet innehåller:
- registrering och login
- skapa, redigera och radera bokinlägg
- användarfiltrering av boktankar
- separat adminpanel
- responsiv design med scss

![Startsidan](app/public/assets/readme-images/home_page.png "Bokmalens startsida")

## Tankar bakom Bokmalen och designidé

Bokmalen skapades som en plats för personliga boktankar snarare än traditionella recensioner. Tanken är att användare ska kunna dela känslor, reflektioner och associationer kring böcker de läst.

Bokmalen som appnamn känns rätt i sammanhanget och jag valde att göra en app med böcker som tema, eftersom jag själv älskar böcker och har behov av att skriva ner de tankar som uppstår av att ha läst en bok.

Designen inspireras av äldre bibliotek och gamla böcker, med mörka bruna toner och guldiga detaljer för att skapa en varm och litterär känsla. Den mörkgröna färgen är inspirerad av de klassiska gröna lampskärmarna på skrivbordslampor i gamla bibliotek. Adminpanelen skiljer sig från den publika delen framförallt genom att ha en sidebar med logotypen högst upp.

Logotypen började som en handritad skiss och vidareutvecklades sedan med hjälp av AI till en färdig logotyp för projektet (ev. ska jag rita den utefter skissen i ett ritprogram istället). Den sammanfattar idén kring läsaren som en bokmal samt läsning av böcker och med en ring runt om som både antyder en bokcirkel där man delar med sig av lästa böcker och som återger känslan av böckernas magiska värld.

---

## Installation

1. Ladda ner eller klona projektet från GitHub
2. Starta Docker Desktop
3. Öppna projektet i VS Code
4. Gör en kopia på filen '.env-example' och namnge den till '.env'
(se vidare instruktioner under Miljövariabler nedan)
5. Öppna terminalen och kör: docker compose up
6. Öppna därefter i webbläsaren: http://localhost:8050
I webbläsaren bör du nu se "Bokmalen - välkommen till din bokcirkel"
7. Installera databastabeller genom att gå till: http://localhost:8050/_setup.php

---

## phpMyAdmin

Databasen kan visas i phpMyAdmin via: http://localhost:8051

Logga in med:
- Server: mysql
- Användarnamn: det värde du angett för MYSQL_USER i .env
- Lösenord: det värde du angett för MYSQL_PASSWORD i .env

I phpMyAdmin kan du nu se den databas som finns: `db_template`

---

## Funktioner

- Skapa konto
- Logga in och logga ut
- Skriva boktankar
- Redigera boktankar
- Radera boktankar
- Filtrera boktankar per användare

![Admin Dashboard ](app/public/assets/readme-images/dashboard.png "Användarens dashboardsida")
---

## Tekniker

- PHP
- PDO
- MySQL
- HTML
- SCSS
- Docker


---

Informationen ovan (portar, variabler) baseras på filen `docker-compose.yml`

---

## Miljövariabler

Instruktion om hur man använder filen '.env':

Gör en kopia på filen '.env-example' och namnge den till '.env'

Här lägger du in de uppgifter som gäller för din miljö, exempelvis känslig data som namn på databas, rättigheter till databas osv.

Filen '.env' innehåller lokala miljövariabler och ska inte versionshanteras.

Detta säkerställs genom att '.env' finns angiven i projektets '.gitignore'.

Filen '.env-example' innehåller exempelvärden och versionshanteras så att andra kan använda den som mall när de skapar sin egen '.env'.

Filen '.env-example' innehåller inte några riktiga lösenord.

---

## Installation av tabeller i databas

För att applikationen ska kunna köras som det är tänkt så ska följande tabeller finnas

Tabellen users

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL, -- Lagrar hashat lösenord
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Tabellen posts

```sql
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,             -- Vem som skrev inlägget
    book VARCHAR(255) NOT NULL,      -- Inläggets titel
    review TEXT NOT NULL,               -- Innehållet i inlägget
    image_path VARCHAR(255) NULL,     -- Sökväg till uppladdad bild (valfritt)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, -- När inlägget senast ändrades
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE -- Koppling till users. Om användaren raderas, raderas även hens inlägg.
);
```

---

![Boklista](app/public/assets/readme-images/library.png "Den publika boklistan med användarnas publicerade bokinlägg")

Möjliga vidareutvecklingar:
- snyggare URLs med .htaccess
- publicering på webbhotell
- sökfunktion

## Stänga ner projektet

Om projektet startats med `docker compose up` kan
containrarna stoppas genom att trycka `Ctrl + C` i terminalen.

Om projektet startats i bakgrunden med `docker compose up -d`
stoppas det med kommandot:

`docker compose down`

Databasen sparas i en Docker-volym och finns kvar
nästa gång projektet startas.
