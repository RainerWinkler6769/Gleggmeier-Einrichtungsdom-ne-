<?php
class RechnerModel {
    /**
     * Berechnet die Fläche aus Länge und Breite.
     */
    public function berechneFlaeche($laenge, $breite) {
        $l = max(0, floatval($laenge));
        $b = max(0, floatval($breite));
        return $l * $b;
    }
}