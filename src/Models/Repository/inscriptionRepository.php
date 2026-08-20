<?php

require_once dirname(__DIR__,2)."/Core/database.php";
require_once dirname(__DIR__,2)."/Core/debeug.php";

class InscriptionRepository
{
    public static function getAllInscriptionsAndEleves(int $idAnnee): array
    {
        $sql = "select i.id, i.statut, e.nomcomplet, e.matricule, c.nom as classe, r.nom as nomresponsable, r.prenom as prenomresponsable, r.numero, et.nom as nometablissement, e.id as eleve_id, c.id as classe_id, r.id as responsable_id, et.id as etablissement_id
            from inscriptions i
            inner join eleves e on e.id = i.id_eleve
            inner join responsables r on r.id = e.id_responsable
            inner join classes c on c.id = i.id_classe
            inner join etablissements et on et.id = c.id_etablissement
            where i.id_annee = :idAnnee";

        return Database::executeQuery($sql, ["idAnnee" => $idAnnee], false);
    }

    public static function getAllClasses(): array
    {
        return Database::getAllData("classes");
    }

    public static function getInscriptionsPaginees(int $idAnnee, int $limit, int $offset, string $classeId, string $statut, string $recherche): array
    {
        $sql = "select i.id, i.statut, e.nomcomplet, e.matricule, c.nom as classe, r.nom as nomresponsable, r.prenom as prenomresponsable, r.numero, et.nom as nometablissement, e.id as eleve_id, c.id as classe_id, r.id as responsable_id, et.id as etablissement_id
            from inscriptions i
            inner join eleves e on e.id = i.id_eleve
            inner join responsables r on r.id = e.id_responsable
            inner join classes c on c.id = i.id_classe
            inner join etablissements et on et.id = c.id_etablissement
            where i.id_annee = :idAnnee";

        $params = ["idAnnee" => $idAnnee];

        if ($classeId !== '') {
            $sql .= " and c.id = :classeId";
            $params["classeId"] = $classeId;
        }

        if ($statut !== '') {
            $sql .= " and i.statut = :statut";
            $params["statut"] = $statut;
        }

        if ($recherche !== '') {
            $sql .= " and (e.nomcomplet ilike :recherche
                        or e.matricule  ilike :recherche
                        or r.nom        ilike :recherche
                        or r.prenom     ilike :recherche)";
            $params["recherche"] = "%$recherche%";
        }


        $limit  = (int) $limit;
        $offset = (int) $offset;
        $sql .= " order by e.nomcomplet limit $limit offset $offset";

        return Database::executeQuery($sql, $params, false);
    }

    public static function countInscriptions(int $idAnnee, string $classeId, string $statut, string $recherche): int
    {
        $sql = "select count(*) as total
            from inscriptions i
            inner join eleves e on e.id = i.id_eleve
            inner join responsables r on r.id = e.id_responsable
            inner join classes c on c.id = i.id_classe
            where i.id_annee = :idAnnee";

        $params = ["idAnnee" => $idAnnee];

        if ($classeId !== '') {
            $sql .= " and c.id = :classeId";
            $params["classeId"] = $classeId;
        }

        if ($statut !== '') {
            $sql .= " and i.statut = :statut";
            $params["statut"] = $statut;
        }

        if ($recherche !== '') {
            $sql .= " and (e.nomcomplet ilike :recherche
                        or e.matricule  ilike :recherche
                        or r.nom        ilike :recherche
                        or r.prenom     ilike :recherche)";
            $params["recherche"] = "%$recherche%";
        }

        $ligne = Database::executeQuery($sql, $params, true);

        return (int) $ligne->total;
    }
}