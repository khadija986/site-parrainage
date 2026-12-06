const obtenir = id => document.getElementById(id);
const suivant = obtenir("btn-suivant");
const pause = obtenir("btn-pause");
const rejouer = obtenir("btn-rejouer");
const projection = obtenir("ouvrir-projection");
const lienProjection = obtenir("lien-projection");
const rythme = obtenir("rythme");
const reset = obtenir("btn-reset");
const choixReset = obtenir("option-reset");
const dialogue = obtenir("confirmation-reset");
const formulaire = obtenir("form-reset");
const message = obtenir("etat-tirage");
const erreurReset = obtenir("erreur-reset");
const dernierNom = obtenir("apercu-tirage");
let etat, occupe = false, minuterie = 0, attenteAutomatique = null;

async function requete(action, donnees) {
  const options = donnees ? {
    method: "POST",
    body: new URLSearchParams({ ...donnees, version: etat.scene.version, csrf: suivant.dataset.csrf }),
  } : {};
  const reponse = await fetch("php/api.php?action=" + action, options);
  const resultat = await reponse.json();
  if (!reponse.ok) {
    const erreur = new Error(resultat.erreur);
    erreur.statut = reponse.status;
    throw erreur;
  }
  return resultat;
}

function afficher() {
  const scene = etat?.scene;
  if (!scene) return;
  const complet = scene.total > 0 && scene.revelees === scene.total;
  const bloque = Object.values(etat.options).some(bilan => bilan.manquantes > 0);
  suivant.textContent = scene.phase === "filleul" ? "Révéler le parrainage"
    : complet ? "Clore la cérémonie" : "Présenter le filleul";
  suivant.disabled = occupe || scene.pause || scene.phase === "fin" ||
    (scene.phase !== "filleul" && !complet && (bloque || !scene.total));
  pause.textContent = scene.pause ? "Reprendre" : "Pause";
  pause.disabled = occupe || scene.phase === "fin";
  rejouer.disabled = occupe || scene.phase !== "association";
  projection.disabled = occupe;
  reset.disabled = occupe || etat.options[choixReset.value].associes === 0;
  obtenir("nb-tires").textContent = scene.revelees;
  obtenir("nb-total").textContent = scene.total;
  obtenir("barre").style.width = (scene.total ? 100 * scene.revelees / scene.total : 0) + "%";
  obtenir("lien-resultats").hidden = !complet;
  dernierNom.textContent = [scene.filleul, scene.parrain].filter(Boolean)
    .map(personne => personne.prenom + " " + personne.nom).join("  →  ");
  const cartes = Object.entries(etat.options).map(([option, bilan]) => {
    const carte = document.createElement("article");
    const titre = document.createElement("h3");
    titre.textContent = option;
    carte.append(titre);
    const lignes = [
      bilan.revelees + " / " + bilan.filleuls + " révélées · " + bilan.associes + " enregistrées",
      bilan.parrains + " parrains ou marraines · " + bilan.portraits_manquants + " portraits à vérifier",
      bilan.manquantes ? "Capacité insuffisante : " + bilan.manquantes + " place(s) manquante(s)." : "Capacité suffisante",
    ];
    for (const texte of lignes) {
      const ligne = document.createElement("p");
      ligne.textContent = texte;
      carte.append(ligne);
    }
    return carte;
  });
  obtenir("bilan-options").replaceChildren(...cartes);
}

async function executer(operation, cible = message) {
  if (occupe) return;
  occupe = true;
  afficher();
  try {
    cible.textContent = "";
    await operation();
  } catch (erreur) {
    if (erreur.statut === 409) {
      try { etat = await requete("etat"); } catch { /* Garder le dernier état connu. */ }
    }
    cible.textContent = erreur.message;
  } finally {
    occupe = false;
    afficher();
    programmer();
  }
}

function programmer() {
  const scene = etat?.scene;
  const cle = scene?.phase === "filleul" && !scene.pause && rythme.value !== "manuel" && !dialogue.open
    ? scene.version + ":" + rythme.value : null;
  if (cle === attenteAutomatique) return;
  clearTimeout(minuterie);
  attenteAutomatique = cle;
  if (cle !== null) {
    minuterie = setTimeout(() => {
      if (!occupe && attenteAutomatique === cle) avancer();
      else attenteAutomatique = null;
    }, rythme.value === "rapide" ? 1500 : 3000);
  }
}

function avancer() {
  if (suivant.disabled) return;
  const scene = etat.scene;
  const action = scene.phase === "filleul" ? "reveler"
    : scene.revelees === scene.total ? "terminer" : "suivant";
  executer(async () => { etat = await requete(action, {}); });
}

suivant.addEventListener("click", avancer);
pause.addEventListener("click", () => executer(async () => { etat = await requete("pause", {}); }));
rejouer.addEventListener("click", () => executer(async () => { etat = await requete("rejouer", {}); }));
rythme.addEventListener("change", programmer);
document.addEventListener("keydown", evenement => {
  if (evenement.code !== "Space" || evenement.repeat || dialogue.open ||
      evenement.target.closest("button, input, select, textarea, a, summary")) return;
  evenement.preventDefault();
  avancer();
});

function presenterLien(cle) {
  lienProjection.href = "projection.html#" + cle;
  lienProjection.hidden = false;
  projection.textContent = "Renouveler le lien";
}
const cleProjection = sessionStorage.getItem("cle-projection");
if (cleProjection) presenterLien(cleProjection);
projection.addEventListener("click", () => {
  if (!lienProjection.hidden && !confirm("Renouveler le lien et déconnecter les écrans existants ?")) return;
  executer(async () => {
    const { cle } = await requete("projection", {});
    sessionStorage.setItem("cle-projection", cle);
    presenterLien(cle);
    lienProjection.focus();
  });
});

choixReset.addEventListener("change", afficher);
reset.addEventListener("click", () => {
  obtenir("manche-reset").textContent = choixReset.value;
  dialogue.showModal();
  programmer();
});
const valider = obtenir("valider-reset");
const annuler = obtenir("annuler-reset");
annuler.addEventListener("click", () => dialogue.close());
dialogue.addEventListener("cancel", evenement => {
  if (valider.disabled) evenement.preventDefault();
});
dialogue.addEventListener("close", () => {
  formulaire.reset();
  erreurReset.textContent = "";
  programmer();
});
formulaire.addEventListener("submit", evenement => {
  evenement.preventDefault();
  if (occupe) return;
  const champ = obtenir("mot-de-passe-reset");
  const motDePasse = champ.value;
  champ.value = "";
  valider.disabled = annuler.disabled = true;
  executer(async () => {
    try {
      etat = await requete("reinitialiser", { option: choixReset.value, confirmation: "OUI", mot_de_passe: motDePasse });
      dialogue.close();
      message.textContent = "L’option a été réinitialisée.";
    } finally {
      valider.disabled = annuler.disabled = false;
      if (dialogue.open) champ.focus();
    }
  }, erreurReset);
});

executer(async () => { etat = await requete("etat"); });
setInterval(() => {
  if (occupe || dialogue.open) return;
  executer(async () => { etat = await requete("etat"); });
}, 5000);
