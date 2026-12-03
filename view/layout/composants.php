<?php
// Morceaux de HTML réutilisés par plusieurs vues.

// Un cours dans une liste : titre, résumé, puis une phrase d'informations
function ligne_cours($c, $avecMatiere = true)
{
    $infos = [];
    if ($avecMatiere) {
        $infos[] = '<span class="ligne-matiere">' . e($c['subject_name']) . '</span>';
    }
    $infos[] = 'niveau ' . level_label($c['level']);
    $infos[] = $c['is_official'] ? 'cours officiel' : 'par ' . e($c['pseudo']);
    if ($c['likes']) {
        $infos[] = pluriel((int) $c['likes'], 'mention utile', 'mentions utile');
    }
    if ($c['nb_comments']) {
        $infos[] = pluriel((int) $c['nb_comments'], 'commentaire');
    }
    if (!empty($c['has_qcm'])) {
        $infos[] = 'avec QCM';
    }
    if ($c['attachment']) {
        $infos[] = 'PDF joint';
    }
    if (!$avecMatiere) {
        $infos[0] = ucfirst($infos[0]);
    }
    return '<li class="ligne" style="--c:' . e($c['color'] ?? '') . '">'
        . '<a class="ligne-titre" href="index.php?page=lecon&amp;id=' . (int) $c['id'] . '">' . e($c['title']) . '</a>'
        . '<p>' . e($c['summary']) . '</p>'
        . '<p class="meta">' . implode(', ', $infos) . '.</p></li>';
}

// Un sujet du forum dans une liste
function ligne_sujet($t, $avecMatiere = true)
{
    $infos = [];
    if ($avecMatiere) {
        $infos[] = $t['subject_name'] ? e($t['subject_name']) : 'Général';
    }
    $infos[] = 'par ' . e($t['pseudo']);
    $infos[] = time_ago($t['last_activity']);
    $infos[] = $t['nb_posts'] ? pluriel((int) $t['nb_posts'], 'réponse') : 'pas encore de réponse';
    if ($t['resolved']) {
        $infos[] = 'résolu';
    }
    return '<li class="ligne">'
        . '<a class="ligne-titre" href="index.php?page=sujet&amp;id=' . (int) $t['id'] . '">' . e($t['title']) . '</a>'
        . '<p class="meta">' . ucfirst(implode(', ', $infos)) . '.</p></li>';
}

// Matières d'une catégorie : nom, description et nombre de cours, avec le filet de couleur de la matière
function liste_matieres($matieres)
{
    $html = '<ul class="matieres">';
    foreach ($matieres as $m) {
        $html .= '<li style="--c:' . e($m['color']) . '"><a href="index.php?page=matiere&amp;slug=' . e($m['slug']) . '">'
            . '<strong>' . e($m['name']) . '</strong>'
            . '<span class="matiere-desc">' . e($m['description']) . '</span>'
            . '<span class="matiere-nb">' . pluriel((int) $m['nb_courses'], 'cours', 'cours') . '</span></a></li>';
    }
    return $html . '</ul>';
}

// Zone de saisie Markdown avec onglet d'aperçu
function editeur_markdown($nom, $valeur, $placeholder, $lignes = 8, $obligatoire = true)
{
    return '<div class="md-editor" data-md-editor>'
        . '<div class="md-tabs"><button type="button" class="active" data-tab="write">Écrire</button><button type="button" data-tab="preview">Aperçu</button>'
        . '<span class="muted small">Markdown accepté : **gras**, `code`, blocs ```, titres #, listes -. <a href="index.php?page=aide_qcm" target="_blank">Ajouter un QCM</a></span></div>'
        . '<textarea name="' . e($nom) . '" rows="' . (int) $lignes . '" placeholder="' . e($placeholder) . '"' . ($obligatoire ? ' required' : '') . '>' . e($valeur) . '</textarea>'
        . '<div class="md-preview prose" hidden></div></div>';
}

// Liste d'erreurs de formulaire
function erreurs_formulaire($erreurs)
{
    if (!$erreurs) {
        return '';
    }
    $html = '<div class="flash flash-error">';
    foreach ($erreurs as $err) {
        $html .= '<div>' . e($err) . '</div>';
    }
    return $html . '</div>';
}
