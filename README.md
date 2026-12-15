⚡ MINATO — TEXT TO VIDEO

THE YELLOW FLASH · AI VIDEO GENERATOR

<p align="center">
  <strong>𝙼𝙸𝙽𝙰𝚃𝙾</strong><br>
  <em>Transform your imagination into motion.</em>
</p>---

📌 1. Présentation du projet

MINATO Text to Video est une application web permettant de transformer une description textuelle (prompt) en une courte vidéo.

Le visiteur décrit simplement la scène qu'il souhaite voir apparaître, lance la génération et attend que le moteur vidéo retourne le résultat.

L'application dispose d'une interface moderne inspirée de Minato Namikaze, le célèbre Éclair Jaune de Konoha.

Le projet a été conçu pour proposer une expérience simple, élégante et adaptée aux appareils mobiles.

Informations générales

Information| Détail
Nom| MINATO
Type| Text to Video
Développeur| Chris st
Langage frontend| HTML, CSS, JavaScript
Backend| PHP
Format vidéo| MP4
Conteneurisation| Docker
Interface| Responsive
Univers graphique| Minato Namikaze

---

🎯 2. Objectifs du projet

Les principaux objectifs sont :

- Transformer des descriptions en vidéos.
- Proposer une interface intuitive.
- Permettre de visualiser les vidéos générées.
- Télécharger les résultats au format MP4.
- Faciliter la création de descriptions.
- Conserver les derniers prompts utilisés.
- Personnaliser l'apparence de l'application.
- Apprendre à utiliser les technologies du développement web.

---

✨ 3. Fonctionnalités principales

🎬 Génération vidéo

L'utilisateur peut saisir une description de 800 caractères maximum.

Exemples de descriptions :

A futuristic city at night,
with beautiful blue neon lights.

A cinematic anime scene of a ninja
running through a forest.

Après avoir appuyé sur le bouton de génération, l'application transmet la description au service de génération vidéo.

⚡ Terminal animé MINATO

Pendant le traitement, une interface inspirée d'un terminal informatique apparaît.

Elle affiche différentes étapes visuelles :

[SYSTEM] Initialisation du moteur MINATO…
[SYSTEM] Connexion au moteur vidéo…
[PROMPT] Analyse de la description…
[RENDER] Construction de la scène…
[RENDER] Génération des mouvements…
[ENCODE] Assemblage des images…
[CHECK] Vérification du résultat…
[STATUS] TERMINÉ — Vidéo prête !

Remarque : les lignes du terminal sont des animations d'interface. Elles ne représentent pas nécessairement les étapes réelles exécutées par le serveur.

▶️ Lecteur vidéo

Lorsqu'une vidéo est disponible :

- Le lecteur affiche le résultat.
- La vidéo peut être lancée.
- La vidéo peut être mise en pause.
- Le visiteur peut revoir le résultat.

📥 Téléchargement MP4

L'application propose un bouton permettant de télécharger la vidéo.

Le système utilise plusieurs méthodes pour récupérer le fichier vidéo, notamment une récupération directe et une méthode passant par le backend PHP.

⚙️ Paramètres

Le panneau des paramètres permet de personnaliser l'expérience.

Fonctionnalités disponibles :

- Mode sombre Minato.
- Mode clair.
- Activation ou désactivation des animations.
- Réglage de l'intensité des effets.
- Conservation du dernier prompt.
- Affichage des suggestions.
- Notifications de fin de génération.
- Consultation de l'historique.
- Suppression de l'historique.
- Réinitialisation des paramètres.

ℹ️ Section À propos

Cette section présente :

- Le projet MINATO.
- Son fonctionnement.
- Son identité visuelle.
- Son propriétaire et administrateur.
- Le lien Facebook de contact.

---

🗂️ 4. Structure des fichiers

Voici la structure principale du projet :

MINATO-VIDEO-GENERATOR/
│
├── index.html
│
├── Minato.png
│
├── api.php
│
├── Dockerfile
│
└── README.md

Explication de chaque fichier

1. "index.html"

C'est le fichier principal de l'application.

Il contient :

- La structure HTML.
- Les styles CSS.
- Les animations.
- Le lecteur vidéo.
- Le formulaire de description.
- Les paramètres.
- La fenêtre À propos.
- Les fonctions JavaScript.

C'est le cœur de l'interface MINATO.

2. "Minato.png"

C'est l'image utilisée pour représenter Minato dans l'en-tête de l'application.

Elle doit rester à la racine du projet.

Attention : le nom doit respecter exactement les majuscules et minuscules :

Minato.png

3. "api.php"

Ce fichier correspond à la partie PHP du projet.

Le frontend l'utilise notamment pour :

- Envoyer une description au backend.
- Récupérer une réponse JSON.
- Construire une adresse de téléchargement.
- Demander le téléchargement d'une vidéo.

Le fonctionnement précis du traitement côté PHP dépend du contenu de ce fichier.

4. "Dockerfile"

Ce fichier contient les instructions nécessaires à la construction d'une image Docker.

Il sert à préparer l'environnement dans lequel l'application peut être exécutée.

5. "README.md"

Ce fichier contient la documentation complète du projet.

---

💻 5. Explication de certaines parties du code

Cette section explique plusieurs fonctions importantes présentes dans le fichier "index.html".

A. Récupération des éléments HTML

Dans le JavaScript, on retrouve :

const $ = (id) => document.getElementById(id);

Cette fonction permet de retrouver facilement un élément HTML grâce à son identifiant.

Exemple :

const promptEl = $("prompt");

Cela signifie que JavaScript récupère l'élément HTML qui possède :

<textarea id="prompt"></textarea>

Pourquoi est-ce utile ?

Parce que JavaScript peut ensuite lire le texte saisi par le visiteur ou modifier certains éléments de la page.

B. Fonction "generate()"

C'est l'une des fonctions les plus importantes du projet.

Son rôle est de lancer le processus de génération.

Voici son fonctionnement simplifié :

async function generate() {

  const text = promptEl.value.trim();

  if (!text) {
    setMsg("Écris d’abord une description.", "err");
    return;
  }

  busy(true);

  try {

    // Communication avec le service vidéo.

    // Récupération de la réponse.

    // Affichage du résultat.

  } catch (err) {

    setMsg("La génération a échoué.", "err");

  } finally {

    busy(false);

  }
}

Explication :

1. Récupération du texte.
2. Vérification de la description.
3. Activation de l'animation de chargement.
4. Communication avec le service vidéo.
5. Récupération du résultat.
6. Affichage de la vidéo ou d'un message d'erreur.

Le mot "async" permet d'utiliser "await" pour attendre les réponses des requêtes réseau.

C. Fonction "viaPhp()"

Cette fonction communique avec le backend PHP.

async function viaPhp(text, signal) {

  const api = apiBase();

  if (!api) return null;

  const res = await fetch(
    api + "?text=" + encodeURIComponent(text),
    {
      signal,
      credentials: "omit",
      headers: {
        Accept: "application/json"
      }
    }
  );

  return parseBody(res);
}

Explication :

- "apiBase()" trouve l'adresse du fichier PHP.
- "fetch()" envoie une requête HTTP.
- "encodeURIComponent()" prépare le texte pour son envoi dans une URL.
- "Accept: application/json" indique que l'application attend une réponse JSON.
- "parseBody()" tente de transformer la réponse en objet JavaScript.

D. Fonction "viaUpstream()"

Cette fonction permet de communiquer directement avec le service externe de génération vidéo.

Elle utilise une requête POST :

async function viaUpstream(text, signal) {

  const res = await fetch(UPSTREAM, {
    method: "POST",
    signal,
    mode: "cors",
    credentials: "omit",

    headers: {
      "Content-Type": "application/json",
      Accept: "application/json"
    },

    body: JSON.stringify({
      prompt: text,
      aspect_ratio: "16:9",
      ai_sound: true
    })
  });

  return parseBody(res);
}

Explication des paramètres :

Paramètre| Fonction
"method: POST"| Envoie une requête POST
"prompt"| Description de la vidéo
"aspect_ratio"| Format demandé
"ai_sound"| Option audio transmise au service
"JSON.stringify()"| Convertit les données en JSON
"fetch()"| Effectue la communication réseau

Le moteur externe reste responsable de la création réelle de la vidéo.

E. Fonction "detectStyle()"

Cette fonction recherche des mots-clés dans la description pour identifier un style.

Exemples :

Mots détectés| Style
cinematic, movie| Cinématique
anime, manga| Anime
realistic, photorealistic| Réaliste
3D, blender| 3D
painting, illustration| Artistique

Si aucun mot-clé n'est détecté, la fonction retourne :

return "standard";

Cette détection sert à classer la description. Elle ne modifie pas directement le moteur de génération.

F. Fonction "videoFilename()"

Cette fonction fabrique automatiquement un nom de fichier pour chaque vidéo.

Exemple :

function videoFilename(prompt) {

  let slug = (prompt || "")
    .toLowerCase()
    .trim()
    .replace(/[^\p{L}\p{N}]+/gu, "_");

  if (!slug) slug = "video";

  slug = slug.slice(0, 60);

  return "MINATO_Text2Video_" + slug + ".mp4";
}

Si le prompt est :

A beautiful blue sky

Le nom du fichier sera proche de :

MINATO_Text2Video_a_beautiful_blue_sky.mp4

L'objectif est de créer des noms de fichiers faciles à reconnaître.

G. Fonction "stopTerminal()"

Cette fonction contrôle la fin de l'animation du terminal.

function stopTerminal(success) {

  if (terminalTimer) {
    clearInterval(terminalTimer);
  }

  terminalTimer = null;

  if (success) {
    terminalLog(
      "[STATUS] TERMINÉ — Vidéo prête !",
      "terminal-done"
    );
  } else {
    terminalLog(
      "[ERROR] Génération interrompue. Réessaie.",
      "terminal-system"
    );
  }
}

Explication :

- "clearInterval()" arrête l'animation répétitive.
- "terminalTimer = null" réinitialise la variable.
- Si la génération réussit, le terminal affiche TERMINÉ.
- Si elle échoue, un message d'erreur apparaît.

H. Fonction "saveBlob()"

Cette fonction permet d'enregistrer un fichier vidéo dans l'appareil du visiteur.

async function saveBlob(blob, name) {

  const objectUrl = URL.createObjectURL(blob);

  const a = document.createElement("a");

  a.href = objectUrl;
  a.download = name;

  document.body.appendChild(a);

  a.click();

  setTimeout(() => {
    URL.revokeObjectURL(objectUrl);
    a.remove();
  }, 2500);
}

Explication :

- "Blob" représente les données du fichier.
- "URL.createObjectURL()" crée une adresse temporaire.
- "download" définit le nom du fichier.
- "click()" déclenche le téléchargement.
- "URL.revokeObjectURL()" libère l'adresse temporaire.

---

🔄 6. Fonctionnement général de la génération

Voici le parcours simplifié d'une demande :

        VISITEUR
           |
           v
    Écrit une description
           |
           v
    Clique sur Générer
           |
           v
   Vérification du prompt
           |
           v
     Activation du terminal
           |
           v
      Requête via PHP
           |
           v
   Si nécessaire, requête
       au service externe
           |
           v
     Réception du JSON
           |
           v
      Récupération URL
           |
           v
      Lecteur vidéo
           |
           v
    Téléchargement MP4

Le frontend essaie d'abord la communication PHP. Si elle ne fournit pas de résultat utilisable, il essaie la communication directe avec le service externe.

---

💾 7. Historique et paramètres

Le projet utilise "localStorage".

C'est une fonctionnalité du navigateur qui permet de conserver certaines informations localement.

Exemple :

localStorage.setItem(
  "minato_dark",
  JSON.stringify(true)
);

Cette instruction sauvegarde une préférence.

Pour récupérer une préférence :

const value = localStorage.getItem("minato_dark");

Dans MINATO, le stockage local sert notamment à conserver :

- Les préférences d'affichage.
- L'intensité des effets.
- Les notifications.
- Les suggestions.
- L'historique des prompts.

L'historique conserve au maximum les huit derniers prompts.

Ces données sont enregistrées sur l'appareil du visiteur, et non dans une base de données centrale.

---

🌐 8. Technologies utilisées

Technologie| Rôle
HTML5| Structure de l'interface
CSS3| Design et animations
JavaScript| Logique interactive
PHP| Communication avec le backend
JSON| Échange des informations
Fetch API| Requêtes réseau
LocalStorage| Sauvegarde des préférences
Docker| Environnement de déploiement
MP4| Format de sortie vidéo

---

🚀 9. Installation du projet

Étape 1 — Télécharger les fichiers

Récupère les fichiers du projet.

Étape 2 — Créer un dépôt GitHub

1. Connecte-toi à GitHub.
2. Clique sur New repository.
3. Donne un nom au dépôt, par exemple "MINATO-VIDEO-GENERATOR".
4. Crée le dépôt.

Étape 3 — Envoyer les fichiers

Envoie les fichiers directement à la racine du dépôt.

Vérifie que la structure ressemble à ceci :

MINATO-VIDEO-GENERATOR/
├── index.html
├── Minato.png
├── api.php
├── Dockerfile
└── README.md

Étape 4 — Déploiement

Le projet comprend un backend PHP. Il doit donc être exécuté sur un hébergement compatible PHP ou dans un environnement Docker adapté.

Attention : GitHub Pages ne peut pas exécuter PHP.

Le fichier "Dockerfile" doit être conservé pour le processus de déploiement prévu par ton environnement.

---

⚠️ 10. Points importants

Dépendance au service externe

La génération dépend d'un service vidéo externe.

Si ce service change son fonctionnement, devient indisponible ou modifie son format de réponse, la génération peut échouer.

Connexion Internet

Une connexion Internet est nécessaire pour contacter le moteur vidéo et récupérer le résultat.

Compatibilité vidéo

Le navigateur doit prendre en charge la lecture du format vidéo retourné.

Sécurité

- Ne publie jamais de clés API privées.
- Ne place pas de secrets dans le JavaScript.
- Vérifie les URL de téléchargement côté serveur.
- Évite les téléchargements depuis des domaines non autorisés.
- Utilise HTTPS.
- Respecte les conditions d'utilisation du service vidéo.

---

🛠️ 11. Améliorations futures

Voici quelques idées pour les prochaines versions :

Version| Améliorations envisagées
1.0| Génération vidéo et lecteur
1.1| Interface MINATO améliorée
1.2| Paramètres et historique
1.3| Terminal de génération
1.4| Optimisation du téléchargement
2.0| Nouvelles fonctionnalités et architecture améliorée

Ces évolutions sont des idées pour l'avenir et ne signifient pas qu'elles sont déjà intégrées.

---

👨‍💻 12. Auteur

Projet : MINATO — Text to Video

Développeur : Chris st

Identité : MINATO · THE YELLOW FLASH

Propriétaire et administrateur : Chris st

Contact Facebook :

"Contacter Chris st sur Facebook" (https://www.facebook.com/profile.php?id=61568806302361)

---

📜 13. Licence et utilisation

Ce projet est destiné à l'apprentissage et à la démonstration.

Avant de redistribuer le projet, vérifie les licences des ressources, bibliothèques et services externes utilisés.

Les utilisateurs doivent respecter les règles du service de génération vidéo.

---

⚡ 14. Message final

MINATO n'est pas simplement une interface de génération vidéo.

C'est un projet qui rassemble créativité, programmation et technologie.

Chaque description représente une idée. Chaque génération est une nouvelle expérience.

THE YELLOW FLASH — MINATO

Developed with passion by Chris st.
