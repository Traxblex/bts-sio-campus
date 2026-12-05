<?php
// Moteur Markdown du site (tout le HTML saisi est échappé) et rendu des QCM.

/* ---------- Mini moteur Markdown (sécurisé : tout le HTML est échappé) ---------- */

function md_inline(string $t): string
{
    $t = e($t);
    // Code en ligne (protégé des autres transformations)
    $codes = [];
    $t = preg_replace_callback('/`([^`]+)`/', function ($m) use (&$codes) {
        $codes[] = '<code>' . $m[1] . '</code>';
        return "\x00" . (count($codes) - 1) . "\x00";
    }, $t);
    $t = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $t);
    $t = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/s', '<em>$1</em>', $t);
    $t = preg_replace('/~~(.+?)~~/s', '<del>$1</del>', $t);
    // Complément booléen (ā, b̄…) : la barre combinante est mal placée dans la police du site,
    // on la remplace par un vrai surlignement CSS.
    $t = str_replace('ā', 'a' . "\u{0304}", $t);
    $t = preg_replace('/([\p{L}\p{N}])[\x{0304}\x{0305}]/u', '<span class="barre">$1</span>', $t);
    $t = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function ($m) {
        $url = html_entity_decode($m[2], ENT_QUOTES);
        if (!preg_match('#^(https?://|/|[a-z0-9_\-]+\.php|\#)#i', $url)) {
            return $m[1];
        }
        $ext = preg_match('#^https?://#i', $url) ? ' target="_blank" rel="noopener noreferrer"' : '';
        return '<a href="' . e($url) . '"' . $ext . '>' . $m[1] . '</a>';
    }, $t);
    return preg_replace_callback("/\x00(\d+)\x00/", fn($m) => $codes[(int) $m[1]], $t);
}

function slugify(string $s): string
{
    $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-') ?: 'section';
}

/**
 * Convertit du Markdown en HTML. Retourne [html, toc] où toc liste les titres de niveau 2.
 */
function markdown(string $src, bool $withToc = false): array|string
{
    $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $src));
    $html = '';
    $toc = [];
    $ids = [];
    $para = [];
    $n = count($lines);

    $flush = function () use (&$para, &$html) {
        if ($para) {
            $html .= '<p>' . implode('<br>', array_map('md_inline', $para)) . "</p>\n";
            $para = [];
        }
    };

    for ($i = 0; $i < $n; $i++) {
        $line = $lines[$i];

        // Bloc de code ```lang
        if (preg_match('/^```\s*([\w+#-]*)\s*$/', $line, $m)) {
            $flush();
            $code = [];
            while (++$i < $n && !preg_match('/^```\s*$/', $lines[$i])) {
                $code[] = $lines[$i];
            }
            if (strtolower($m[1]) === 'qcm') {
                $html .= render_qcm($code);
                continue;
            }
            $lang = $m[1] ? ' class="language-' . e(strtolower($m[1])) . '"' : '';
            $label = $m[1] ? '<span class="code-lang">' . e($m[1]) . '</span>' : '';
            $html .= '<div class="code-block">' . $label . '<button type="button" class="copy-btn" aria-label="Copier le code">Copier</button><pre><code' . $lang . '>' . e(implode("\n", $code)) . "</code></pre></div>\n";
            continue;
        }

        // Titres
        if (preg_match('/^(#{1,4})\s+(.+)$/', $line, $m)) {
            $flush();
            $level = strlen($m[1]);
            $level = max(2, $level); // le h1 est réservé au titre de la page
            $id = slugify($m[2]);
            $base = $id;
            $k = 2;
            while (isset($ids[$id])) {
                $id = $base . '-' . $k++;
            }
            $ids[$id] = true;
            if ($level === 2) {
                $toc[] = ['id' => $id, 'text' => html_entity_decode(strip_tags(md_inline($m[2])), ENT_QUOTES, 'UTF-8')];
            }
            $html .= "<h$level id=\"$id\">" . md_inline($m[2]) . "</h$level>\n";
            continue;
        }

        // Ligne horizontale
        if (preg_match('/^(-{3,}|\*{3,})\s*$/', $line)) {
            $flush();
            $html .= "<hr>\n";
            continue;
        }

        // Citation / encadré
        if (preg_match('/^>\s?(.*)$/', $line)) {
            $flush();
            $quote = [];
            while ($i < $n && preg_match('/^>\s?(.*)$/', $lines[$i], $q)) {
                $quote[] = $q[1];
                $i++;
            }
            $i--;
            $inner = markdown(implode("\n", $quote));
            $class = 'note';
            if (preg_match('/^<p><strong>(Attention|Piège|Erreur)/u', $inner)) {
                $class = 'note warn';
            } elseif (preg_match('/^<p><strong>(Astuce|À retenir|Méthode|Exemple)/u', $inner)) {
                $class = 'note tip';
            }
            $html .= "<blockquote class=\"$class\">$inner</blockquote>\n";
            continue;
        }

        // Tableau
        if (str_starts_with(trim($line), '|') && isset($lines[$i + 1]) && preg_match('/^\s*\|?\s*:?-{2,}/', $lines[$i + 1])) {
            $flush();
            $cells = fn($l) => array_map('trim', explode('|', trim(trim($l), '|')));
            $html .= '<div class="table-wrap"><table><thead><tr>';
            foreach ($cells($line) as $c) {
                $html .= '<th>' . md_inline($c) . '</th>';
            }
            $html .= '</tr></thead><tbody>';
            $i += 2;
            while ($i < $n && str_starts_with(trim($lines[$i]), '|')) {
                $html .= '<tr>';
                foreach ($cells($lines[$i]) as $c) {
                    $html .= '<td>' . md_inline($c) . '</td>';
                }
                $html .= '</tr>';
                $i++;
            }
            $i--;
            $html .= "</tbody></table></div>\n";
            continue;
        }

        // Listes
        if (preg_match('/^\s*([-*+]|\d+[.)])\s+(.*)$/', $line, $m)) {
            $flush();
            $ordered = ctype_digit($m[1][0]);
            $tag = $ordered ? 'ol' : 'ul';
            $html .= "<$tag>";
            while ($i < $n && preg_match('/^\s*([-*+]|\d+[.)])\s+(.*)$/', $lines[$i], $li)) {
                $item = $li[2];
                // lignes de continuation indentées
                while (isset($lines[$i + 1]) && preg_match('/^\s{2,}(?![-*+]\s|\d+[.)]\s)(\S.*)$/', $lines[$i + 1], $cont)) {
                    $item .= ' ' . $cont[1];
                    $i++;
                }
                if (preg_match('/^\[( |x)\]\s+(.*)$/i', $item, $cb)) {
                    $item = ($cb[1] === ' ' ? '[ ] ' : '[x] ') . $cb[2];
                }
                $html .= '<li>' . md_inline($item) . '</li>';
                $i++;
            }
            $i--;
            $html .= "</$tag>\n";
            continue;
        }

        if (trim($line) === '') {
            $flush();
            continue;
        }
        $para[] = $line;
    }
    $flush();

    return $withToc ? [$html, $toc] : $html;
}

/* ---------- QCM ---------- */

/**
 * Analyse un bloc ```qcm :
 *   ? Texte de la question
 *   + bonne réponse          (plusieurs « + » = plusieurs bonnes réponses)
 *   - mauvaise réponse
 *   > explication affichée après correction (facultative)
 */
function parse_qcm(array $lines): array
{
    $questions = [];
    $q = null;
    foreach ($lines as $line) {
        $line = rtrim($line);
        if (preg_match('/^\?\s*(.+)$/', $line, $m)) {
            if ($q) $questions[] = $q;
            $q = ['text' => $m[1], 'options' => [], 'explanation' => ''];
        } elseif ($q && preg_match('/^([+-])\s*(.+)$/', $line, $m)) {
            $q['options'][] = ['text' => $m[2], 'ok' => $m[1] === '+'];
        } elseif ($q && preg_match('/^>\s*(.+)$/', $line, $m)) {
            $q['explanation'] .= ($q['explanation'] ? ' ' : '') . $m[1];
        }
    }
    if ($q) $questions[] = $q;
    // On ne garde que les questions valides : au moins 2 réponses dont au moins une bonne
    return array_values(array_filter($questions, fn($q) =>
        count($q['options']) >= 2 && in_array(true, array_column($q['options'], 'ok'), true)));
}

function render_qcm(array $lines, ?string $entete = null): string
{
    static $quizNo = 0;
    $questions = parse_qcm($lines);
    if (!$questions) {
        return '<p class="muted">Ce QCM est invalide : chaque question « ? » doit avoir au moins deux réponses, dont une bonne (« + »).</p>';
    }
    $quizNo++;
    $total = count($questions);
    $h = '<div class="quiz" role="group" aria-label="QCM d’auto-évaluation" data-quiz data-quiz-index="' . ($quizNo - 1) . '">'
        . '<p class="quiz-head">' . ($entete ?? 'QCM d’auto-évaluation, ' . $total . ' question' . ($total > 1 ? 's' : '') . '.') . '</p>';
    foreach ($questions as $qi => $q) {
        $multi = count(array_filter($q['options'], fn($o) => $o['ok'])) > 1;
        $name = "quiz{$quizNo}_q{$qi}";
        $h .= '<fieldset class="quiz-q"><legend>' . md_inline($q['text'])
            . ($multi ? ' <span class="quiz-multi">(plusieurs réponses possibles)</span>' : '') . '</legend>';
        foreach ($q['options'] as $oi => $o) {
            $h .= '<label class="quiz-opt"><input type="' . ($multi ? 'checkbox' : 'radio') . '" name="' . $name . ($multi ? '[]' : '') . '" value="' . $oi . '"'
                . ($o['ok'] ? ' data-ok' : '') . '><span>' . md_inline($o['text']) . '</span></label>';
        }
        if ($q['explanation'] !== '') {
            $h .= '<p class="quiz-expl" hidden>' . md_inline($q['explanation']) . '</p>';
        }
        $h .= '</fieldset>';
    }
    $h .= '<div class="quiz-actions"><button class="btn" type="button" data-quiz-check>Corriger</button>'
        . '<button class="btn btn-ghost" type="button" data-quiz-retry hidden>Recommencer</button>'
        . '<span class="quiz-result" aria-live="polite"></span></div></div>';
    return $h . "\n";
}
