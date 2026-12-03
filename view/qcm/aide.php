<div class="narrow">
  <div class="page-head">
    <h1>Ajouter un QCM à un cours</h1>
    <p class="lead">Place un bloc <code>```qcm</code> dans ton cours, en général à la fin. Il s’affiche sous forme de quiz corrigé automatiquement.</p>
  </div>
  <div class="prose">
    <?= markdown("## La syntaxe\n\n| Ligne | Signification |\n|---|---|\n| `? texte` | une nouvelle question |\n| `+ texte` | une **bonne** réponse (plusieurs `+` donnent une question à plusieurs réponses) |\n| `- texte` | une mauvaise réponse |\n| `> texte` | l’explication affichée après la correction (facultative) |\n\nChaque question doit avoir au moins deux réponses, dont une bonne. Le Markdown en ligne (`code`, **gras**) est accepté.\n\n## Exemple à copier\n") ?>
    <div class="code-block"><span class="code-lang">qcm</span><button type="button" class="copy-btn" aria-label="Copier le code">Copier</button><pre><code><?= e($exemple) ?></code></pre></div>
    <?= markdown("## Ce que ça donne") ?>
    <?= markdown($exemple) ?>
  </div>
</div>
