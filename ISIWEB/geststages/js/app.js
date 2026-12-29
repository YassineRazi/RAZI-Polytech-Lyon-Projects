// Filtre un tableau pendant la frappe, sans tenir compte des accents ni des majuscules
const simplifier = texte => texte.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

document.querySelectorAll('[data-filtre]').forEach(champ => {
  const lignes = [...document.querySelectorAll(champ.dataset.filtre + ' tbody tr')];
  const vide = document.querySelector('[data-vide]');
  champ.addEventListener('input', () => {
    const mots = simplifier(champ.value).split(/\s+/);
    let visibles = 0;
    lignes.forEach(ligne => {
      const texte = simplifier(ligne.textContent);
      ligne.hidden = !mots.every(mot => texte.includes(mot));
      if (!ligne.hidden) visibles++;
    });
    vide.hidden = visibles > 0;
  });
});

// Demande une confirmation avant une suppression
document.querySelectorAll('form[data-confirmer]').forEach(formulaire => {
  formulaire.addEventListener('submit', evenement => {
    if (!confirm(formulaire.dataset.confirmer)) evenement.preventDefault();
  });
});
