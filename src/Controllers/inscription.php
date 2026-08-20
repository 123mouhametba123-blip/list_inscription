<?php

require_once dirname(__DIR__)."/Models/Entity/StatutIncription.php";
require_once dirname(__DIR__)."/Models/Repository/inscriptionRepository.php";
require_once dirname(__DIR__)."/Core/debeug.php";
require_once dirname(__DIR__,2)."/view.php";

function construireUrlPage(int $p, string $classeFiltre, string $statutFiltre, string $recherche): string {
    return '?classe=' . urlencode($classeFiltre) . '&statut=' . urlencode($statutFiltre)
        . '&recherche=' . urlencode($recherche) . '&page=' . $p;
}



class inscription {

    public function index(){

        $idAnnee = 2;
        $parPage = 15;
        $offset =1 ;
        $classeFiltre = trim($_POST['classe'] ?? '');
        $statutFiltre = trim($_POST['statut'] ?? '');
        $recherche  = trim($_POST['recherche'] ?? '');

        $page = (int) ($_GET['page'] ?? 1);
        if ($page < 1) {
            $page = 1;
        }

        $total = InscriptionRepository::countInscriptions($idAnnee, $classeFiltre, $statutFiltre, $recherche);

        $totalPages = (int) ceil($total / $parPage);
        if ($totalPages < 1) {
            $totalPages = 1;
        }
        if ($page > $totalPages) {
            $page = $totalPages;
        }

       $offset = ($page - 1) * $parPage;

        $liste   = InscriptionRepository::getInscriptionsPaginees($idAnnee, $parPage, $offset, $classeFiltre, $statutFiltre, $recherche);
        $classes = InscriptionRepository::getAllClasses();
        $statuts = StatutIncription::cases();
        // $V ='views1';
        // Views1 ::($V);
         require_once dirname(__DIR__,2)."/src/Views/views1.html.php";
    }

}
