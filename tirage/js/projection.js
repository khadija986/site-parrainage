const $ = id => document.getElementById(id);
const scene = document.querySelector(".scene");
const message = $("etat-projection");
const messageCommandes = $("etat-commandes");
const mouvementReduit = matchMedia("(prefers-reduced-motion: reduce)");
let cle = location.hash.slice(1);
let courant = null;
let audio = null;
let active = true;
let generation = 0;
let repriseVisuelle = 0;

function remplir(id, personne) {
  const article = $(id);
  const photo = article.querySelector("img");
  const nom = article.querySelector("h2");
  const role = article.querySelector(".role");
  if (!personne) {
    photo.hidden = true;
    photo.removeAttribute("src");
    nom.textContent = "";
    role.textContent = id === "parrain" ? "Révélation à suivre" : "";
    return;
  }
  photo.onerror = () => {
    photo.onerror = null;
    photo.src = "/uploads/defaut.svg";
  };
  const source = personne.photo || "/uploads/defaut.svg";
  if (photo.getAttribute("src") !== source) photo.src = source;
  photo.hidden = false;
  nom.textContent = personne.prenom + " " + personne.nom;
  role.textContent = { filleul: "Filleul", parrain: "Parrain", marraine: "Marraine" }[personne.role];
}

function jouerSon(phase) {
  if (!audio || audio.state !== "running" || $("son").getAttribute("aria-pressed") !== "true") return;
  const notes = phase === "filleul" ? [220, 330] : [261.63, 329.63, 392, 523.25];
  const debut = audio.currentTime;
  notes.forEach((frequence, index) => {
    const oscillateur = audio.createOscillator();
    const volume = audio.createGain();
    const instant = debut + index * .09;
    oscillateur.type = "sine";
    oscillateur.frequency.value = frequence;
    volume.gain.setValueAtTime(0, instant);
    volume.gain.linearRampToValueAtTime(.055, instant + .035);
    volume.gain.exponentialRampToValueAtTime(.001, instant + .36);
    oscillateur.connect(volume).connect(audio.destination);
    oscillateur.start(instant);
    oscillateur.stop(instant + .37);
  });
}

function animer(phase) {
  if (mouvementReduit.matches || !scene.animate) return;
  scene.getAnimations({ subtree: true }).forEach(animation => animation.cancel());
  scene.querySelector(".eclat")?.remove();
  const options = { duration: 680, easing: "cubic-bezier(.16, 1, .3, 1)" };
  if (phase === "fin") {
    $("titre").animate([{ opacity: 0, transform: "translateY(22px)" }, { opacity: 1, transform: "none" }], options);
    return;
  }
  if (phase !== "filleul" && phase !== "association") return;
  const portrait = $(phase === "filleul" ? "filleul" : "parrain");
  portrait.querySelector(".cadre").animate([
    { clipPath: "inset(0 0 100% 0 round 1rem)", transform: "translateY(22px) scale(.95)" },
    { clipPath: "inset(0 0 0 0 round 1rem)", transform: "none" },
  ], options);
  portrait.querySelector("h2").animate([
    { opacity: 0, transform: "translateY(15px)" }, { opacity: 1, transform: "none" },
  ], { ...options, delay: 130, fill: "backwards" });
  if (phase === "association") {
    scene.querySelector(".liaison").animate([{ transform: "scaleX(0)" }, { transform: "scaleX(1)" }], {
      ...options, delay: 220, fill: "backwards",
    });
    const eclat = document.createElement("div");
    eclat.className = "eclat";
    scene.append(eclat);
    eclat.animate([{ opacity: 0 }, { opacity: 1, offset: .3 }, { opacity: 0 }], 1200)
      .finished.catch(() => {}).finally(() => eclat.remove());
  }
}

function afficher(etat) {
  const precedent = courant;
  const nouvellePhase = precedent?.phase !== etat.phase || precedent?.passage !== etat.passage;
  const rejoue = precedent && precedent.replay !== etat.replay;
  courant = etat;
  if (nouvellePhase || etat.pause) {
    clearTimeout(repriseVisuelle);
    repriseVisuelle = 0;
  }
  if (rejoue && etat.phase === "association" && !etat.pause && !mouvementReduit.matches) {
    clearTimeout(repriseVisuelle);
    scene.dataset.phase = "filleul";
    remplir("filleul", etat.filleul);
    remplir("parrain");
    animer("filleul");
    repriseVisuelle = setTimeout(() => {
      repriseVisuelle = 0;
      scene.dataset.phase = "association";
      remplir("parrain", etat.parrain);
      animer("association");
      jouerSon("association");
    }, 950);
  } else if (!nouvellePhase && etat.pause && scene.dataset.phase !== etat.phase) {
    scene.dataset.phase = etat.phase;
    remplir("parrain", etat.parrain);
  } else if (nouvellePhase || rejoue) {
    remplir("filleul", etat.filleul);
    remplir("parrain", etat.parrain);
    scene.dataset.phase = etat.phase;
    $("titre").textContent = etat.phase === "fin" ? "Bravo à toutes et à tous" : "Parrainage";
    $("sous-titre").textContent = etat.phase === "fin"
      ? etat.revelees + " parrainages révélés · Retrouvez votre résultat dans votre espace"
      : "La cérémonie va commencer";
    animer(etat.phase);
    if (precedent && !etat.pause && etat.phase !== "attente") jouerSon(etat.phase);
  }
  $("progression").textContent = etat.total ? etat.revelees + " / " + etat.total + " révélés" : "";
  message.textContent = etat.pause ? "Cérémonie en pause" : "";
}

async function actualiser() {
  const requete = generation;
  try {
    const reponse = await fetch("php/projection.php", {
      headers: { Authorization: "Bearer " + cle },
      credentials: "omit",
      signal: AbortSignal.timeout(4500),
    });
    if (requete !== generation) return;
    if (reponse.status === 401) {
      active = false;
      scene.dataset.phase = "attente";
      remplir("filleul");
      remplir("parrain");
      $("progression").textContent = "";
      $("titre").textContent = "Projection déconnectée";
      $("sous-titre").textContent = "Rouvre la projection depuis le tableau de bord.";
      message.textContent = "";
      return;
    }
    if (!reponse.ok) throw new Error();
    const etat = await reponse.json();
    if (requete === generation) afficher(etat);
  } catch {
    if (requete === generation) message.textContent = "Connexion interrompue · Reconnexion en cours";
  } finally {
    if (active && requete === generation) setTimeout(() => {
      if (requete === generation) actualiser();
    }, 850);
  }
}

window.addEventListener("hashchange", () => {
  cle = location.hash.slice(1);
  generation++;
  active = true;
  courant = null;
  actualiser();
});

$("plein-ecran").addEventListener("click", async () => {
  try {
    if (document.fullscreenElement) await document.exitFullscreen();
    else await scene.requestFullscreen();
    messageCommandes.textContent = "";
  } catch {
    messageCommandes.textContent = "Le plein écran intégré est indisponible. Utilise le mode plein écran de ton navigateur.";
  }
});
document.addEventListener("fullscreenchange", () => {
  $("plein-ecran").textContent = document.fullscreenElement ? "Quitter le plein écran" : "Plein écran";
});
$("son").addEventListener("click", async () => {
  if ($("son").getAttribute("aria-pressed") === "true") {
    $("son").setAttribute("aria-pressed", "false");
    return;
  }
  try {
    audio ??= new AudioContext();
    await audio.resume();
    $("son").setAttribute("aria-pressed", "true");
    messageCommandes.textContent = "";
    jouerSon("filleul");
  } catch {
    messageCommandes.textContent = "Son indisponible.";
  }
});

actualiser();
