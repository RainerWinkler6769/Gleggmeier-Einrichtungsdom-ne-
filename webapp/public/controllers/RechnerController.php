<?php
require_once 'models/RechnerModel.php';

class RechnerController {
    public function handleRequest() {
        $model = new RechnerModel();
        
        // Initialisierung der Variablen für die View
        $laenge = '';
        $breite = '';
        $ergebnis = null;

        // Wenn das Formular abgeschickt wurde
        if (isset($_POST['submit_calc'])) {
            $laenge = $_POST['laenge'];
            $breite = $_POST['breite'];
            
            // Berechnung über das Model
            $ergebnis = $model->berechneFlaeche($laenge, $breite);
        }

        // View laden. Die Variablen $laenge, $breite und $ergebnis 
        // sind innerhalb der View jetzt verfügbar.
        include 'views/RechnerView.php';
    }
}