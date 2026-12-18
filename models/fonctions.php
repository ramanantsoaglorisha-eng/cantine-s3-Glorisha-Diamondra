<?php
    function R1($nomClient, $couverts, $menu){
        $nomClientTrim = trim($nomClient);
        $menuTrim = trim($menu);
        $statut = 'confirme' ;
        if (strlen($nomClientTrim) < 1 ||
            strlen($nomClientTrim) > 40 ||
            filter_var($couverts, FILTER_VALIDATE_INT) === false ||
            $couverts < 1 ||
            $couverts > 50 ||
            !in_array($menuTrim, $menu, true)){
            $statut = 'non confirme';
        }

        if($statut == 'non confirme'){
            return false;
        }
        if($statut == 'confirme'){
            return true;
        }
    }
    
    function R2($dateDebut, $dateFin): bool {
        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);
        if (!$debut || !$fin || $debut->format('Y-m-d') !== $dateDebut || $fin->format('Y-m-d') !== $dateFin) {
            return false;
        }
        if ($fin < $debut) {
            return false;
        }
        $duree = $debut->diff($fin)->days + 1;
        if ($duree > 5) {
            return false;
        }
        return true;
    }

    function R3($dateDebut): bool {
        $aujourdHui = new DateTime('today');
        $dateMinimum = new DateTime('today');
        $dateMinimum->modify('+2 days');
        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        if (!$debut || $debut->format('Y-m-d') !== $dateDebut) {
            return false;
        }
        if ($debut < $dateMinimum) {
            return false;
        }
        return true;
    }
    function liste_menus(): array{
        $pdo = Database::connexion();
        $sql = "SELECT libelle FROM menus";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    function verif(): bool {
        if(R3($dateDebut) && R2($dateDebut, $dateFin) && R1($nomClient, $couverts, $menu)) {
            insert($client, $menu, $couverts, $date_debut, $date_fin, $date_jour);
        }
    }
?>