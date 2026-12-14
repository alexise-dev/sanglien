<?php

namespace App\Support;

/**
 * Compatibilite sanguine pour la transfusion de globules rouges.
 *
 * Cle   = groupe du receveur (le patient)
 * Valeur = groupes des donneurs dont le sang est compatible
 */
class Compatibilite
{
    public const TABLE = [
        'O-'  => ['O-'],
        'O+'  => ['O-', 'O+'],
        'A-'  => ['O-', 'A-'],
        'A+'  => ['O-', 'O+', 'A-', 'A+'],
        'B-'  => ['O-', 'B-'],
        'B+'  => ['O-', 'O+', 'B-', 'B+'],
        'AB-' => ['O-', 'A-', 'B-', 'AB-'],
        'AB+' => ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'],
    ];

    /** Groupes de donneurs compatibles avec un receveur. */
    public static function donneursPour(string $receveur): array
    {
        return self::TABLE[strtoupper($receveur)] ?? [];
    }

    /** Groupes de receveurs auxquels un donneur peut donner. */
    public static function receveursPour(string $donneur): array
    {
        $donneur = strtoupper($donneur);
        $liste = [];

        foreach (self::TABLE as $receveur => $donneurs) {
            if (in_array($donneur, $donneurs, true)) {
                $liste[] = $receveur;
            }
        }

        return $liste;
    }
}
