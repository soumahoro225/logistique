/* GéoPrisme · Onglet « Matériels Sikany » dans Gestion > Matériel
   Affiche l'application /logistique/ sous l'inventaire du cabinet, sans toucher à materiel.js. */
const mat = document.getElementById('sub-mat');
if (mat && !document.getElementById('matSub')) {
  const cab = document.createElement('div');
  cab.id = 'matCab';
  while (mat.firstChild) cab.appendChild(mat.firstChild);

  const bar = document.createElement('section');
  bar.className = 'card noprint';
  bar.innerHTML = '<div class="subtabs" id="matSub" role="tablist" aria-label="Matériel" style="margin-top:0">'
    + '<button type="button" role="tab" data-m="cab" aria-selected="true">Matériel du cabinet</button>'
    + '<button type="button" role="tab" data-m="sik" aria-selected="false">Matériels Sikany</button></div>';

  const sik = document.createElement('div');
  sik.id = 'matSik';
  sik.className = 'hide';
  sik.innerHTML = '<section class="card" style="padding:0;overflow:hidden">'
    + '<iframe id="sikFrame" title="Matériels Sikany" style="display:block;width:100%;height:900px;border:0" loading="lazy"></iframe></section>';

  mat.append(bar, cab, sik);

  const frame = sik.querySelector('iframe');
  let ro = null;
  const fit = () => {
    try {
      const d = frame.contentDocument;
      if (!d || !d.body) return;
      frame.style.height = Math.max(600, d.documentElement.scrollHeight) + 'px';
      if (!ro) { ro = new ResizeObserver(fit); ro.observe(d.body); }
    } catch (e) { /* autre domaine : on garde la hauteur fixe */ }
  };
  frame.addEventListener('load', () => { ro = null; fit(); });

  const show = m => {
    bar.querySelectorAll('[data-m]').forEach(b => b.setAttribute('aria-selected', String(b.dataset.m === m)));
    cab.classList.toggle('hide', m !== 'cab');
    sik.classList.toggle('hide', m !== 'sik');
    if (m === 'sik' && !frame.src) frame.src = '/logistique/';
    try { localStorage.setItem('gp-mat-onglet', m); } catch (e) {}
  };
  bar.addEventListener('click', e => { const b = e.target.closest('[data-m]'); if (b) show(b.dataset.m); });
  let last = 'cab';
  try { last = localStorage.getItem('gp-mat-onglet') || 'cab'; } catch (e) {}
  show(last === 'sik' ? 'sik' : 'cab');
}
