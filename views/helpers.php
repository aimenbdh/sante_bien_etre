<?php
/** Petites fonctions utilisées par les vues */

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function initiales(string $a, string $b = ''): string
{
    $i = mb_strtoupper(mb_substr(trim($a), 0, 1));
    $i .= $b !== '' ? mb_strtoupper(mb_substr(trim($b), 0, 1)) : mb_strtoupper(mb_substr(trim($a), 1, 1));
    return $i;
}

function dateFr(?string $date, bool $heure = false): string
{
    if (!$date) return '—';
    $ts = strtotime($date);
    $jour = date('Y-m-d', $ts);
    if ($jour === date('Y-m-d'))                         $txt = "Aujourd'hui";
    elseif ($jour === date('Y-m-d', strtotime('-1 day'))) $txt = 'Hier';
    else                                                  $txt = date('d/m/Y', $ts);
    return $heure ? $txt . ' · ' . date('H:i', $ts) : $txt;
}

function erreur(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? e($erreurs[$champ]) : '';
}

/** Icônes SVG (style ligne turquoise comme la maquette) */
function icone(string $nom): string
{
    $p = [
        'message' => '<path d="M4 5h16v11H8l-4 4z"/>',
        'horloge' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'tel'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'calendrier' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
        'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'recherche' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'fleche'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'dossier' => '<path d="M3 6h6l2 2h10v11H3z"/>',
    ];
    return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true">' . ($p[$nom] ?? '') . '</svg>';
}
