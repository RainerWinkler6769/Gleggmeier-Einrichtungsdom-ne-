#!/usr/bin/env bash
set -euo pipefail

fail=0

note_fail() {
  echo "[arch] FAIL: $1"
  fail=1
}

echo "[arch] Starte Architekturvalidierung..."

if find src -name '*.java' | grep -q .; then
  # Java-Basis-Check
  ./scripts/test-java.sh

  if [[ -f src/volleyball/VolleyballspielerTeamManager.java ]]; then
    # OOP-Guardrails: Keine mutierenden Setter fuer interne Teamlisten
    if grep -nE "setStartaufstellung\(|setErsatzBank\(" src/volleyball/VolleyballspielerTeamManager.java >/dev/null 2>&1; then
      note_fail "Model kapselt interne Listen nicht sauber (mutierende Setter gefunden)."
    fi

    # Null-Sentinel im Model vermeiden
    if grep -nE "default:[[:space:]]*return[[:space:]]+null;" src/volleyball/VolleyballspielerTeamManager.java >/dev/null 2>&1; then
      note_fail "Model liefert null als Kontrollflusswert (bitte leere Sammlung/Exception nutzen)."
    fi
  else
    echo "[arch] Java-Modelldatei src/volleyball/VolleyballspielerTeamManager.java nicht gefunden. Architektur-Java-Regeln übersprungen."
  fi
else
  echo "[arch] Kein Java-Quellcode gefunden. Architektur-Java-Prüfung übersprungen."
fi

if [[ $fail -ne 0 ]]; then
  echo "[arch] Architekturvalidierung fehlgeschlagen"
  exit 1
fi

echo "[arch] Architekturvalidierung erfolgreich"
