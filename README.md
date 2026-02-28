# FormBuilder — Constructeur de formulaire (ZwiiCMS)

Module **FormBuilder** (v1.1.0) : constructeur visuel *drag & drop* (grille 12 colonnes) pour créer des formulaires riches, sans coder.

## Compatibilité
- ZwiiCMS **13.x → 14.x** (testé sur la branche moderne ; ZwiiCMS 14.1.05 est annoncé comme version courante au 18/02/2026).
- PHP **8.1+** (ok PHP 8.3).
- Aucune base SQL : stockage dans `site/data/<lang>/module.json` (structure standard Zwii).

## Installation
### Méthode FTP (la plus universelle)
1. Dézippe l’archive.
2. Transfère le dossier `module/` à la racine de ton site (comme les modules Zwii classiques).

### Méthode “Installer un module” (admin)
Selon ta version de Zwii : **Modules → Installer / Importer**, puis envoie le ZIP.

## Utilisation rapide (en 2 minutes)
1. Crée une page dans Zwii (ou édite une page existante).
2. Choisis le module **FormBuilder** pour cette page.
3. Ouvre le constructeur :
   - clique l’icône “roue dentée” puis “Constructeur”
   - ou va directement à : `/TA-PAGE/builder`
4. Glisse des champs depuis la palette vers la zone de travail.
5. Clique un champ pour régler ses propriétés à droite.
6. Clique **Enregistrer**.
7. Teste en visiteur : va sur la page.

## Captcha “lettres” de ZwiiCMS
Le module s’appuie sur le captcha natif de Zwii (images + calcul), via `template::captcha()`.
- Si tu actives le captcha dans **FormBuilder → Configuration**, il respecte :
  - `config/connect/captchaStrong` (mode “fort” = opérations variées)
  - `config/connect/captchaType` (`alpha` = “lettres”, `num` = numérique)

## Export / Soumissions
- Les réponses sont accessibles en admin : `/TA-PAGE/submissions`
- Export CSV : bouton dans la page “Soumissions”.

## Dépendances
Les bibliothèques JS externes sont incluses dans le module :
- `module/formbuilder/vendor/js/sortable.min.js` (SortableJS — MIT)

## Notes
- Le constructeur travaille sur une **grille 12 colonnes** (1 → 12).
- Redimensionnement : poignée en bas à droite de chaque champ.
- “Annuler / Rétablir” (Ctrl+Z / Ctrl+Y) est prévu côté UI (historique en mémoire).

Bon build 🚀


## Upload de fichiers
- Ajoute un champ **Fichier** dans le constructeur.
- Les fichiers sont stockés dans `site/file/source/formbuilder/<pageId>/YYYY/MM/`.
- Limites : via Configuration (taille max / fichiers max / extensions) + surcharges possibles par champ.
