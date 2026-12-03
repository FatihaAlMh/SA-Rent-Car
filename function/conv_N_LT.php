<?php
 
/**
 * Classe convertissant les nombres en toutes lettres
 */
class NumToStr
{
    /**
     * Convertit un numérique en toutes lettres : français
     * Arrondi le nombre à 2 décimales (cents)
     * Gestion des nombres négatifs (moins ...)
     *
     * Règles orthographiques :
     *
     * 20 et 100 s'accordent quand ils sont multipliés par un nombre sans être suivis par un autre nombre
     * Ex : quatre-vingts / quatre-vingt-trois / quatre cents / quatre cent vingt-et-un
     *
     * Mille est toujours invariable : trois mille / dix mille deux
     *
     * Millier, million et milliard... sont des noms et non des adjectifs -> accord au pluriel :
     * Ex : quatre cents millions / deux cent mille ( <- ATTENTION CA CHOQUE) / deux cents milliers
     *
     * L'accord au pluriel ne commence qu'à partir de 2 :
     *
     * @param  numeric $p
     * @param  bool    $show_cent   Toujours afficher les centimes même s'ils sont nuls
     * @param  bool    $capitalize
     * @return string
     */
    public static function eurosFr($p, $show_cent = false, $capitalize = true)
    {
        $is_neg = ($p < 0);
        if ($is_neg) {
            $p = substr($p, 1);
        }
 
 
        $is_decimal = (stripos($p, '.') !== false);
        if ($is_decimal) {
            $numbers = explode('.', $p);
            $parts   = array(
                'int' => $numbers[0],
                'dec' => ltrim(round((float)"0.{$numbers[1]}", 2), '0.')
            );
        }
        else {
            $parts = array(
                'int' => $p,
                'dec' => 0
            );
        }
 
 
        $currency = '';
        $cent     = '';
        $neg_sign = '';
        $macro    = array(
            '', 'mille', 'million', 'milliard', 'billion', 'billiard', 'trillion',
            'trilliard', 'quadrillion', 'quadrilliard', 'quintillon', 'quintillard',
            'sextillion', 'sextilliard', 'septillion', 'septilliard',
            'octillion', 'octilliard', 'nonillion', 'nonilliard', 'décillion', 'décilliard'
        );
 
        $int_part = self::convert($parts['int']);
        $str      = '';
        $num      = '';
 
        foreach($int_part as $key => $value) {
            // indicateur de série de blocs successifs à 000 (milliers, millions...)
            if ($value[0] == 0) {
                $num = $value[0].$num;
                continue;
            }
 
            // closure : pluriel si nécessaire
            $ss =
                function() use (&$value)
                {
                    $end = $value[0][1] . $value[0][2];
                    // s à cent
                    if (($value[0][0] > 1) && ($end == 0)) {
                        $value[1] .= '';
                    }
                    // s à quatre-vingt
                    if ($end == 80) {
                        $value[1] .= '';
                    }
                };
 
            if ($key == 0) {
                $ss();
                $str = $value[1].$str;
            }
            else {
                $unit = $macro[$key];
                if ($key > 1) {
                    if ($value[0] > 1) {
                        $unit .= '';
                    }
                    if ($num == 0) {
                        $ss();
                    }
                }
                $str = "{$value[1]} {$unit} {$str}";
            }
            $num = $value[0].$num;
        }
 
        // SUPERIEUR A 2 -> PLURIEL
        if ($parts['int'] >= 2) {
            $currency .= '';
        }
        // FIN PARTIE ENTIERE
 
        // PARTIE DECIMALE
        if ($parts['dec'] > 1) {
            $cent .= '';
        }
 
        // CAS : ZERO CENT
        if ($parts['dec'] == 0) {
            $dec = ($show_cent) ? ' virgule zero ' . $cent : null;
        }
        else {
            // conversion des décimales en toutes lettres
            $dec = self::convert($parts['dec']);
            $dec = 'virgule ' . $dec[0][1] . ' ' . $cent;
        }
        // FIN PARTIE DECIMALE
 
        // CAS PARTICULIERS
        $str = str_replace('un cent', 'cent', $str);
        $str = str_replace('un mille', 'mille', $str);
 
        // MONTANT NEGATIF : AFFICHAGE DU MOINS
        if ($is_neg) {
            $str = "{$neg_sign} {$str}";
        }
 
        $str .= " {$currency} {$dec}";
 
        return ($capitalize) ? strtoupper($str) : $str;
    }
 
    /**
     * Conversion d'un nombre en toute lettres en français
     * Renvoie le tableau des triplettes numériques avec leur conversion en lettres
     * dans l'ordre inverse de leur présentation : les unités sont en position 0, milliers en 1, millions en 2 ...
     * @param int $p
     * @return array array([] => array(numeric, string related))
     */
    private static function convert($p)
    {
        $units     = array('', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf');
        $tens      = array('', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf');
        $decades   = array('', 'dix', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante', 'quatre-vingt', 'quatre-vingt');
        $hundred   = 'cent';
        $irregular = array(
            '',
            10 => 'dix',             21 => 'vingt et un',    31 => 'trente et un', 41 => 'quarante et un',
            51 => 'cinquante et un', 61 => 'soixante et un', 70 => 'soixante-dix', 71 => 'soixante et onze',
            90 => 'quatre-vingt-dix'
        );
 
        $result = array();
        $len    = strlen($p);
 
        // Les valeurs numériques sont toujours divisés par groupe de 3 digits
        // si la longueur du numérique est inférieure à 3 alors elle est complétée par des zéros
        if ($len <= 3) {
            $tri[] = str_pad($p, 3, '0', STR_PAD_LEFT);
        }
        else {
            $modulo = $len % 3;
            $tri    = str_split(substr($p, $modulo), 3);
            if ($modulo > 0) {
                array_unshift($tri, str_pad(substr($p, 0, $modulo), 3, '0', STR_PAD_LEFT));
            }
            $tri = array_reverse($tri);
        }
 
        // value[0] -> centaines
        // value[1] -> dizaines
        // value[2] -> unités
 
        foreach($tri as $key => $value) {
 
            // end[0] -> dizaines
            // end[1] -> unités
 
            $str = $end = '';
            $end = $value[1] . $value[2];
 
            // on passe les blocs de 000
            if ($value == 0) {
                $result[] = array($value, '');
                continue;
            }
 
            // centaines
            if ($value[0] > 0) {
                $str = $units[$value[0]].' '.$hundred;
            }
 
            // interception des cas irréguliers : valeurs à 2 chiffres
            if (isset($irregular[$end])) {
                $result[] = array($value, trim($str.' '.$irregular[$end]));
                continue;
            }
 
            $str .= ' ';
 
            if ($end[0] == 0) {
                // dizaines = 0
                $str .= $units[$end[1]];
            }
            else
            if ($end[0] == 1) {
                // dizaines = 1
                $str .= $tens[$end[1]];
            }
            else {
                $str .= $decades[$end[0]];
                // interception dizaines = 7 || 9
                if (($end[0] == 7) || ($end[0] == 9)) {
                    $str .= '-' . $tens[$end[1]];
                }
                else
                if ($end[1] > 0) {
                    // unités > 0
                    $str .= '-' . $units[$end[1]];
                }
            }
            $result[] = array($value, trim($str));
        }
 
        return $result;
    }
}
 

 
 
?>