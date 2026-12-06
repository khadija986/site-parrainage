const $ = id => document.getElementById(id);
const suivant = $("btn-suivant");
const pause = $("btn-pause");
const reset = $("btn-reset");
const message = $("etat-tirage");

let manche = "INF";
let etat = null;
let tires = 0;
let total = 0;
let occupe = false;

async function requete(action, champs = null) {
  const url = "php/api.php?" + new URLSearchParams({ action, option: manche });
  const options = champs === null ? {} : {
    method: "POST",
    body: new URLSearchParams({ ...champs, csrf: suivant.dataset.csrf })
  };
  const response = await fetch(url, options);
  const resultat = await response.json();
  if (!response.ok) throw new Error(resultat.erreur);
  return resultat;
}

function afficher(cote, personne) {
  $('photo-' + cote).src = personne.photo || "/uploads/defaut.svg";
  $('photo-' + cote).alt = 'Photo de ' + personne.nom;
  $('nom-' + cote).textContent = personne.nom;
}

function afficherVide(cote) {
  $('photo-' + cote).src =
    'data:image/svg+xml;charset=utf-8,' +
    encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300">' +
    '<rect width="300" height="300" fill="#2b3d6e"/>' +
    '<text x="150" y="150" font-family="Arial" font-size="120" fill="#9fb0d6" ' +
    'text-anchor="middle" dominant-baseline="central">?</text></svg>');
  $('photo-' + cote).alt = '';
  $('nom-' + cote).textContent = 'En attente';
}

function majProgression() {
  $('nb-tires').textContent = tires;
  $('nb-total').textContent = total;
  $('barre').style.width = (total ? Math.round(tires / total * 100) : 0) + '%';
}


function actualiserBoutons() {
  const termine = etat !== null && tires === total;
  suivant.disabled = occupe || !etat || etat.pause || etat.places_manquantes > 0 || (termine && manche === "TR");
  pause.disabled = occupe || !etat || termine;
  reset.disabled = occupe || !etat || tires === 0;
  pause.textContent = etat?.pause ? "Reprendre" : "Pause";
  suivant.textContent = termine && manche === "INF" ? "Passer à la manche TR" : "Filleul suivant";
  $("lien-resultats").hidden = !termine || manche !== "TR";
  document.querySelectorAll(".pastille").forEach(bouton => {
    bouton.disabled = occupe;
    bouton.classList.toggle("actif", bouton.dataset.manche === manche);
  });
}

async function charger() {
  etat = await requete("etat");
  total = etat.total;
  tires = etat.couples.length;
  $("manche-titre").textContent = "Manche " + manche;
  const lignes = etat.couples.map(couple => {
    const li = document.createElement("li");
    li.textContent = couple.filleul + " → " + couple.parrain;
    return li;
  });
  $("liste-couples").replaceChildren(...lignes);
  majProgression();
  message.textContent = etat.places_manquantes
    ? "Il manque " + etat.places_manquantes + " place(s). Vérifie la capacité des parrains."
    : etat.pause ? "Manche en pause." : tires === total ? "Manche terminée." : "";
}

async function executer(action) {
  if (occupe) return;
  occupe = true;
  actualiserBoutons();
  try {
    await action();
  } catch (erreur) {
    message.textContent = erreur.message;
  } finally {
    occupe = false;
    actualiserBoutons();
  }
}

async function initialiser(option) {
  manche = option;
  etat = null;
  $("carte-parrain").classList.remove("revele");
  afficherVide("filleul");
  afficherVide("parrain");
  await charger();
}

async function animer(parrains) {
  let ecoule = 0;
  let delai = 70;
  let index = 0;
  while (ecoule < 2600 && parrains.length > 0) {
    afficher("parrain", parrains[index % parrains.length]);
    await new Promise(fin => setTimeout(fin, delai));
    index++;
    ecoule += delai;
    delai *= 1.1;
  }
}

suivant.addEventListener("click", () => executer(async () => {
  if (tires === total) {
    await initialiser("TR");
    return;
  }
  $("carte-parrain").classList.remove("revele");
  const { filleul } = await requete("piocher", {});
  if (filleul) {
    const { parrain } = await requete("attribuer", { filleul: filleul.telephone });
    afficher("filleul", filleul);
    await animer(etat.parrains);
    afficher("parrain", parrain);
    $("carte-parrain").classList.add("revele");
  }
  await charger();
}));

pause.addEventListener("click", () => executer(async () => {
  await requete("pause", { pause: etat.pause ? "0" : "1" });
  await charger();
}));

reset.addEventListener("click", () => {
  if (!confirm("Effacer les associations de la manche " + manche + " ?")) return;
  if (prompt("Saisis OUI pour confirmer.") !== "OUI") return;
  executer(async () => {
    await requete("reinitialiser", { confirmation: "OUI" });
    await initialiser(manche);
  });
});

document.querySelectorAll(".pastille").forEach(bouton => {
  bouton.addEventListener("click", () => executer(() => initialiser(bouton.dataset.manche)));
});

executer(() => initialiser("INF"));
