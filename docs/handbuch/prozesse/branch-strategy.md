# Branch Strategy & Versionsmanagement

## Ziel
Eine klare, reproduzierbare Branch-Strategie sorgt dafür, dass das Projekt jederzeit zurückgesetzt werden kann und Entwicklungsschritte nachvollziehbar bleiben.

## Branch-Architektur

- `main` - Produktionszweig, nur nach Review und Merge.
- `develop` - Integrationszweig für fertige Features vor Release.
- `feature/<name>` - jeder neue Funktionszweig.
- `bugfix/<name>` - Fehlerbehebungen.
- `hotfix/<name>` - kritische Korrekturen für `main`.
- `release/<version>` - Vorbereitung auf Releases.

## Automatische Anwendung

Das Repository enthält eine Git-Hook-Automatisierung in `.githooks/pre-commit`.
Diese prüft:
- keine direkten Commits auf `main`
- Branch-Namen müssen eines der erlaubten Präfixe nutzen

### Einrichtung

Ausführen:

```bash
bash scripts/setup-githooks.sh
```

Damit wird `git config core.hooksPath .githooks` gesetzt und der Hook aktiviert.

## Versionierung

- `CHANGELOG.md` dokumentiert Änderungen und Releases.
- Für jeden neuen Meilenstein sollte ein neuer Eintrag in `CHANGELOG.md` angelegt werden.
- Releases können mit Tags erstellt werden:

```bash
git tag -a vX.Y.Z -m "Release vX.Y.Z"
git push origin vX.Y.Z
```

## Wiederherstellung

Für einen sicheren Rücksprung auf den aktuellen Stand von `main` ist das Skript verfügbar:

```bash
bash scripts/revert-to-main.sh
```

Das Skript checkt `main` aus und zieht den aktuellen Remote-Stand.

## Empfehlung für Verteidigung

- Zeige den Branch-Lifecycle: `feature/*` → `develop` → `main`.
- Erkläre die Automatisierung durch `.githooks/pre-commit`.
- Betone, dass `CHANGELOG.md` und `docs/handbuch/prozesse/branch-strategy.md` die Governance dokumentieren.
