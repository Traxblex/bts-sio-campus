// Menu mobile
document.querySelector('[data-toggle-nav]')?.addEventListener('click', (e) => {
  const nav = document.getElementById('mainnav');
  const open = nav.classList.toggle('open');
  e.currentTarget.setAttribute('aria-expanded', open);
});

// Confirmation avant suppression
document.querySelectorAll('form[data-confirm]').forEach((form) => {
  form.addEventListener('submit', (e) => {
    if (!confirm(form.dataset.confirm)) e.preventDefault();
  });
});

// Coloration syntaxique (highlight.js chargé depuis un CDN ; ignoré si hors ligne)
function highlight(root = document) {
  if (!window.hljs) return;
  root.querySelectorAll('pre code').forEach((el) => {
    if (!el.dataset.highlighted) window.hljs.highlightElement(el);
  });
}
window.addEventListener('load', () => highlight());

// Bouton « Copier » des blocs de code
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('.copy-btn');
  if (!btn) return;
  const code = btn.parentElement.querySelector('code').innerText;
  try {
    await navigator.clipboard.writeText(code);
    btn.textContent = 'Copié';
  } catch {
    btn.textContent = 'Copie impossible';
  }
  setTimeout(() => (btn.textContent = 'Copier'), 1500);
});

// Éditeur Markdown : onglets Écrire / Aperçu (rendu fait par le serveur, même moteur que l'affichage)
document.querySelectorAll('[data-md-editor]').forEach((editor) => {
  const textarea = editor.querySelector('textarea');
  const preview = editor.querySelector('.md-preview');
  const csrf = editor.closest('form')?.querySelector('input[name=csrf]')?.value;
  editor.querySelectorAll('.md-tabs button').forEach((tab) => {
    tab.addEventListener('click', async () => {
      editor.querySelectorAll('.md-tabs button').forEach((b) => b.classList.toggle('active', b === tab));
      const showPreview = tab.dataset.tab === 'preview';
      textarea.hidden = showPreview;
      preview.hidden = !showPreview;
      if (!showPreview) return textarea.focus();
      preview.innerHTML = '<p class="muted">L’aperçu se charge…</p>';
      const body = new URLSearchParams({ content: textarea.value, csrf });
      const res = await fetch('index.php?page=apercu', { method: 'POST', body });
      preview.innerHTML = res.ok ? (await res.text()) || '<p class="muted">Le texte est vide, il n’y a rien à prévisualiser.</p>' : '<p class="muted">L’aperçu n’a pas pu être chargé.</p>';
      highlight(preview);
      preview.querySelectorAll('[data-quiz]').forEach(initQuiz);
    });
  });
  // Tabulation = 4 espaces dans l'éditeur (pratique pour le code)
  textarea.addEventListener('keydown', (e) => {
    if (e.key !== 'Tab' || e.shiftKey) return;
    e.preventDefault();
    const { selectionStart: s, selectionEnd: end } = textarea;
    textarea.setRangeText('    ', s, end, 'end');
  });
});

// Sommaire : surligne la section en cours de lecture
const tocLinks = document.querySelectorAll('.toc a');
if (tocLinks.length) {
  const titres = [...tocLinks]
    .map((a) => [document.getElementById(decodeURIComponent(a.hash.slice(1))), a])
    .filter(([h]) => h);
  let enAttente = false;
  const surligner = () => {
    enAttente = false;
    // Dernier titre déjà passé sous le haut de l'écran
    let courant = titres[0];
    titres.forEach((t) => { if (t[0].getBoundingClientRect().top < 120) courant = t; });
    tocLinks.forEach((a) => a.classList.toggle('active', a === courant[1]));
  };
  window.addEventListener('scroll', () => {
    if (!enAttente) { enAttente = true; requestAnimationFrame(surligner); }
  }, { passive: true });
  surligner();
}

// ---------- QCM ----------
const lesson = document.querySelector('.lesson[data-course-id]');
const savedScores = lesson?.dataset.quizScores ? JSON.parse(lesson.dataset.quizScores) : {};

function showBest(form, data) {
  if (!data) return;
  let ligne = form.querySelector('.quiz-best');
  if (!ligne) {
    ligne = document.createElement('span');
    ligne.className = 'quiz-best';
    form.querySelector('.quiz-head').append(ligne);
  }
  ligne.textContent = `Ton meilleur score est de ${data.best_score} sur ${data.total}, en ${data.attempts} essai${data.attempts > 1 ? 's' : ''}.`;
}

function initQuiz(form) {
  const index = form.dataset.quizIndex;
  // Seuls les QCM du contenu du cours (pas ceux d'un commentaire ou d'un aperçu) sont enregistrés
  const inCourse = Boolean(lesson) && form.closest('.prose')?.parentElement === lesson;
  if (inCourse) showBest(form, savedScores[index]);

  form.querySelector('[data-quiz-check]').addEventListener('click', async () => {
    const questions = [...form.querySelectorAll('.quiz-q')];
    const unanswered = questions.filter((q) => !q.querySelector('input:checked'));
    if (unanswered.length && !confirm(`Tu n’as pas répondu à ${unanswered.length} question(s). Veux-tu corriger quand même ?`)) return;

    let score = 0;
    questions.forEach((q) => {
      const inputs = [...q.querySelectorAll('input')];
      const ok = inputs.every((i) => i.checked === i.hasAttribute('data-ok'));
      if (ok) score++;
      q.classList.add(ok ? 'is-right' : 'is-wrong');
      inputs.forEach((i) => {
        i.disabled = true;
        const label = i.closest('.quiz-opt');
        let verdict = '';
        if (i.hasAttribute('data-ok')) { label.classList.add('opt-good'); verdict = 'bonne réponse'; }
        else if (i.checked) { label.classList.add('opt-bad'); verdict = 'ta réponse, fausse'; }
        if (verdict) label.insertAdjacentHTML('beforeend', `<span class="quiz-verdict">(${verdict})</span>`);
      });
      q.querySelector('.quiz-expl')?.removeAttribute('hidden');
    });

    const total = questions.length;
    const pct = Math.round((score / total) * 100);
    const result = form.querySelector('.quiz-result');
    result.textContent = `Tu as ${score} bonne${score > 1 ? 's' : ''} réponse${score > 1 ? 's' : ''} sur ${total}, soit ${pct} %.`;
    form.querySelector('[data-quiz-check]').hidden = true;
    form.querySelector('[data-quiz-retry]').hidden = false;

    // Enregistrement du score si l'utilisateur est connecté et qu'on est sur une page de cours
    if (inCourse && lesson.dataset.csrf) {
      try {
        const body = new URLSearchParams({ course_id: lesson.dataset.courseId, quiz_index: index, score, total, csrf: lesson.dataset.csrf });
        const res = await fetch('index.php?page=qcm_score', { method: 'POST', body });
        if (res.ok) showBest(form, await res.json());
      } catch { /* hors ligne : on garde juste le résultat affiché */ }
    } else if (inCourse) {
      result.textContent += ' Connecte-toi pour enregistrer tes scores.';
    }
  });

  form.querySelector('[data-quiz-retry]').addEventListener('click', () => {
    form.querySelectorAll('.quiz-q').forEach((q) => q.classList.remove('is-right', 'is-wrong'));
    form.querySelectorAll('.quiz-opt').forEach((l) => l.classList.remove('opt-good', 'opt-bad'));
    form.querySelectorAll('.quiz-verdict').forEach((v) => v.remove());
    form.querySelectorAll('input').forEach((i) => { i.disabled = false; i.checked = false; });
    form.querySelectorAll('.quiz-expl').forEach((p) => (p.hidden = true));
    form.querySelector('.quiz-result').textContent = '';
    form.querySelector('[data-quiz-check]').hidden = false;
    form.querySelector('[data-quiz-retry]').hidden = true;
    form.scrollIntoView({ block: 'start' });
  });
}
document.querySelectorAll('[data-quiz]').forEach(initQuiz);
