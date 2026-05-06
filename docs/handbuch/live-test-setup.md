# Live-Test Setup für Webapp & Datenbank

Diese Anleitung beschreibt, wie das bestehende Projekt in diesem Repository als lokale Entwicklungs- und Live-Testumgebung mit Docker gestartet wird.

Der Fokus liegt auf dem aktuellen PHP-Webprojekt in `webapp/public/gleggmire_domane` sowie der Anbindung an die MySQL-Datenbank und die Python-API.

## Voraussetzungen

- Docker und Docker Compose müssen im Codespace verfügbar sein.
- `bash` ist vorhanden.
- Eine lokale `.env`-Datei wird benötigt, um sensible Verbindungsdaten außerhalb des Repos zu halten.
- Der Benutzer muss Zugriff auf die Ports `8080`, `8000` und `3306` haben.

> Hinweis: Für den aktuellen Web-Test ist kein VNC erforderlich. Die Webanwendung wird direkt über den Browser erreichbar gemacht. Falls zukünftig ein Desktop-basiertes Test-Setup notwendig ist, kann ein zusätzlicher VNC-Container ergänzt werden.

## 1. Projekt vorbereiten

1. Repository in den Codespace oder Entwicklungsordner klonen.
2. Prüfen, ob eine `.env`-Datei existiert.
3. Falls nicht vorhanden, aus der Musterdatei kopieren:

```bash
cp .env.example .env
```

4. Öffne `.env` und ersetze die Platzhalterwerte:

```bash
MYSQL_ROOT_PASSWORD=SuperSecureRoot123!
MYSQL_DATABASE=appdb
MYSQL_USER=appuser
MYSQL_PASSWORD=AppUserPass123!
MYSQL_HOST=mysql
MYSQL_PORT=3306
PYTHON_API_PORT=8000
PHP_WEB_PORT=8080
```

> Wichtig: `.env` ist im Repository ignoriert und darf nicht in Git committet werden.

## 2. Bootstrap ausführen

Nutze das vorhandene Bootstrap-Skript, um die lokale Umgebung vorzubereiten:

```bash
bash scripts/bootstrap.sh
```

Dieses Skript erzeugt die `.env` aus `.env.example` (falls nötig) und setzt die Ausführungsrechte für die Shell-Skripte.

## 3. Dienste starten

Die Projekt-Dienste werden mit Docker Compose gestartet:

```bash
bash scripts/start-services.sh
```

Nach dem Start sind folgende Dienste erreichbar:

- PHP-Webapp: http://localhost:8080
- Python-API Health: http://localhost:8000/health
- MySQL: `localhost:3306`

Wenn du im Codespace arbeitest, öffne die Ports über die VS Code-Portweiterleitung.

## 4. Überprüfen im Browser

Öffne im Browser:

- `http://localhost:8080` → die PHP-Anwendung
- `http://localhost:8000/health` → Health-Check der Python-API

Falls der Codespace Port-Forwarding nutzt, verwende die automatisch freigegebenen URLs in der VS Code-Portansicht.

## 5. Automatischen Test durchführen

Nutze die vorhandene Test-Routine, um Backend und Frontend zu prüfen:

```bash
bash scripts/test-services.sh
```

Die Routine überprüft:

- Python-API Health Endpoint
- JSON-Daten-Service
- PHP-Webseite
- MySQL-Datenbankzugriff
- optional Java-Smoketest (nur bei vorhandenem Java-Quellcode)

## 6. Dienste stoppen

Nach der Arbeit kannst du die Container stoppen:

```bash
bash scripts/stop-services.sh
```

## 7. Weiterentwicklung und Live-Entwicklung

- Änderungen an `webapp/public` werden über das gemountete Volume direkt im PHP-Container sichtbar.
- Neue Datenbanktabellen und Normalisierung können im `docker/mysql/init/`-Verzeichnis vorbereitet werden.
- Erweiterungen der Python-API sind im `services/python-api/`-Ordner möglich.

## 8. Falls VNC später erforderlich ist

Für eine echte Desktop-basierte Testumgebung kann später ein VNC-Container ergänzt werden. Aktuell reicht aber der Browserzugriff auf die Webanwendung.

## 9. Kontrollpunkte für zukünftige Tests

- `.env` darf nicht ins Git
- `bash scripts/bootstrap.sh` bereitet die Umgebung vor
- `bash scripts/start-services.sh` startet alle benötigten Container
- `bash scripts/test-services.sh` validiert die aktuelle Anwendung
- `bash scripts/stop-services.sh` beendet die Umgebung sauber
