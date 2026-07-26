const $ = (selector, scope = document) => scope.querySelector(selector);
const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];

$('.menu-toggle').addEventListener('click', (event) => {
  const nav = $('.nav');
  nav.classList.toggle('open');
  event.currentTarget.setAttribute('aria-expanded', nav.classList.contains('open'));
});
$$('.nav a').forEach(link => link.addEventListener('click', () => $('.nav').classList.remove('open')));

const observer = new IntersectionObserver(entries => entries.forEach(entry => {
  if (entry.isIntersecting) entry.target.classList.add('visible');
}), { threshold: .12 });
$$('.reveal').forEach(element => observer.observe(element));

const form = $('#quizForm');
const steps = $$('.quiz-step');
let currentStep = 0;

function updateStep() {
  steps.forEach((step, index) => step.classList.toggle('active', index === currentStep));
  $('#stepLabel').textContent = `Question ${currentStep + 1} sur ${steps.length}`;
  const percentage = Math.round((currentStep + 1) / steps.length * 100);
  $('#progressPercent').textContent = `${percentage}%`;
  $('#progressBar').style.width = `${percentage}%`;
  $('#prevBtn').disabled = currentStep === 0;
  $('#nextBtn').textContent = currentStep === steps.length - 1 ? 'Voir ma recommandation →' : 'Continuer →';
  $('#quizError').textContent = '';
}

function validCurrentStep() {
  const field = steps[currentStep].dataset.field;
  return $$(`input[name="${field}"]:checked`, steps[currentStep]).length > 0;
}

$('#nextBtn').addEventListener('click', async () => {
  if (!validCurrentStep()) {
    $('#quizError').textContent = 'Sélectionnez au moins une réponse pour continuer.';
    return;
  }
  if (currentStep < steps.length - 1) {
    currentStep++;
    updateStep();
    return;
  }
  await submitQuiz();
});
$('#prevBtn').addEventListener('click', () => { if (currentStep > 0) { currentStep--; updateStep(); } });

async function submitQuiz() {
  const data = new FormData(form);
  const payload = Object.fromEntries(data.entries());
  payload.uses = data.getAll('uses');
  form.hidden = true;
  $('#analyzing').hidden = false;
  try {
    const [response] = await Promise.all([
      fetch('api/recommend.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }),
      new Promise(resolve => setTimeout(resolve, 1100))
    ]);
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Une erreur est survenue.');
    renderResult(result);
  } catch (error) {
    form.hidden = false;
    $('#quizError').textContent = error.message;
  } finally {
    $('#analyzing').hidden = true;
  }
}

function money(value) { return Number(value).toLocaleString('fr-TN', { minimumFractionDigits: 1, maximumFractionDigits: 1 }); }
function renderResult(result) {
  const offer = result.recommended;
  $('#resultContent').innerHTML = `<div class="recommendation">
    <article class="recommended-card"><div class="result-top"><div><span class="result-badge">Choix recommandé</span><h3>${offer.nom_offre}</h3></div><div class="result-price"><b>${money(offer.prix)}</b> DT<small>/mois</small></div></div>
    <p>${offer.description}</p><div class="result-specs"><span><b>${offer.debit} Méga</b>Débit maximum</span><span><b>${offer.technologie}</b>Technologie</span><span><b>${offer.engagement}</b>Engagement</span></div>
    <div class="why"><b>Pourquoi cette offre ?</b><br>${result.explanation}</div></article>
    <aside class="consumption-card"><h3>Consommation estimée</h3><div class="gauge"><b>${result.consumption} Go</b></div><p>par mois selon vos usages<br><small>Débit conseillé : ${result.neededSpeed} Méga ou plus</small></p></aside>
    <div class="alternatives">${result.alternatives.map(item => `<article class="alternative-card"><div><span class="tech">Alternative</span><h3>${item.nom_offre}</h3><p>${item.debit} Méga · ${item.technologie}</p></div><div class="result-price"><b>${money(item.prix)}</b> DT</div></article>`).join('')}</div>
  </div>`;
  $('#resultats').hidden = false;
  $('#resultats').scrollIntoView({ behavior: 'smooth' });
}

const selectedOffers = [];
$$('.compare-add').forEach(button => button.addEventListener('click', () => {
  const offer = JSON.parse(button.dataset.offer);
  const existing = selectedOffers.findIndex(item => String(item.id) === String(offer.id));
  if (existing >= 0) {
    selectedOffers.splice(existing, 1); button.textContent = 'Ajouter au comparateur';
  } else if (selectedOffers.length < 3) {
    selectedOffers.push(offer); button.textContent = 'Retirer';
  } else {
    alert('Vous pouvez comparer jusqu’à trois offres.');
  }
  $('#compareCount').textContent = selectedOffers.length;
  $('#compareBar').hidden = selectedOffers.length === 0;
}));

$('#showCompare').addEventListener('click', () => {
  if (selectedOffers.length < 2) { alert('Sélectionnez au moins deux offres.'); return; }
  const rows = [
    ['Prix', offer => `${money(offer.prix)} DT/mois`], ['Débit', offer => `${offer.debit} Méga`],
    ['Technologie', offer => offer.technologie], ['Engagement', offer => offer.engagement],
    ['Installation', offer => offer.installation], ['Idéal pour', offer => offer.ideal_pour]
  ];
  $('#compareTable').innerHTML = `<thead><tr><th>Caractéristique</th>${selectedOffers.map(offer => `<th>${offer.nom_offre}</th>`).join('')}</tr></thead><tbody>${rows.map(([label, value]) => `<tr><td>${label}</td>${selectedOffers.map(offer => `<td>${value(offer)}</td>`).join('')}</tr>`).join('')}</tbody>`;
  $('#comparaison').hidden = false;
  $('#comparaison').scrollIntoView({ behavior: 'smooth' });
});

$('#contactForm').addEventListener('submit', async event => {
  event.preventDefault();
  const contactForm = event.currentTarget;
  const button = $('button', contactForm);
  const status = $('#contactStatus');
  button.disabled = true; status.textContent = 'Envoi en cours…';
  try {
    const response = await fetch('api/contact.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(Object.fromEntries(new FormData(contactForm))) });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error);
    status.textContent = result.message; status.style.color = '#087f5b'; contactForm.reset();
  } catch (error) {
    status.textContent = error.message || 'Impossible d’envoyer la demande.'; status.style.color = '#c92a2a';
  } finally { button.disabled = false; }
});

