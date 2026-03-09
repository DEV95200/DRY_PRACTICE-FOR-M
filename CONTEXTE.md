# CONTEXTE - TP Test Partie Pratique

## 📚 Présentation du projet

Ce projet est un **TP (Travaux Pratiques)** dont l'objectif est d'apprendre et d'appliquer le **principe DRY** (Don't Repeat Yourself) en développement web avec PHP.

---

## 🎯 Objectif pédagogique

> **"Utiliser le principe DRY Don't Repeat Yourself en créant une fonction réutilisable dans plusieurs sites Web pour générer le formulaire de contact"**

Le but est de :
1. Comprendre pourquoi on évite de dupliquer du code
2. Savoir créer une **fonction PHP** réutilisable
3. Utiliser des **tableaux associatifs** pour configurer dynamiquement du HTML
4. Appliquer cette fonction sur **deux sites différents**

---

## 🌐 Les deux sites utilisés

### Site 1 : Ethereal
- **URL originale** : https://html5up.net/ethereal
- **Style du formulaire** : Utilise des **labels** (étiquettes au-dessus des champs)
- **Apparence** : Section "Contact" avec fond sombre

### Site 2 : Paradigm Shift  
- **URL originale** : https://html5up.net/paradigm-shift
- **Style du formulaire** : Utilise des **placeholders** (texte dans les champs)
- **Apparence** : Section "Get in touch"

Ces deux templates gratuits proviennent de [HTML5 UP](https://html5up.net).

---

## 📋 Consignes du TP

### Question principale :
> "Écrire une fonction unique en PHP qui permet de générer ce formulaire quand on l'appelle dans les fichiers index des deux sites. Cette fonction est sauvegardée dans le fichier appelé **form.php**"

### Contraintes :
- Respecter l'**arborescence** demandée (sinon -5 points)
- Utiliser des **tableaux PHP** pour la concision du code
- La fonction doit être **opérationnelle** (le formulaire doit s'afficher)

---

## 📊 Barème de notation

| Critère | Points |
|---------|--------|
| Pertinence des paramètres | /2 |
| Pertinence des valeurs des arguments | /2 |
| Concision du code (utilisation des tableaux PHP) | /6 |
| Fonction opérationnelle (génération/affichage du formulaire) | /10 |
| **Non-respect de l'arborescence du site** | **-5** |

**Total maximal : 20 points**

---

## 📁 Arborescence obligatoire

```
portfolio/
├── html5up-ethereal            ← Site original
├── html5up-ethereal-v1         ← Version modifiée avec PHP
│   ├── assets/
│   ├── images/
│   ├── includes/
│   │   ├── contact.php
│   │   └── form.php
│   ├── index copy.html
│   ├── index.php
│   ├── LICENSE.txt
│   └── README.txt
│
├── html5up-paradigm-shift      ← Site original
└── html5up-paradigm-shift-v1   ← Version modifiée avec PHP
    ├── assets/
    ├── images/
    ├── includes/
    │   ├── contact.php
    │   └── form.php
    ├── index copy.html
    ├── index.php
    ├── LICENSE.txt
    └── README.txt
```

---

## 🖼️ Aperçu des formulaires

### Formulaire Ethereal
Le formulaire du site Ethereal possède :
- Champ **Name** (demi-largeur)
- Champ **Email** (demi-largeur)  
- Champ **Message** (pleine largeur, textarea)
- Bouton **Send Message**

### Formulaire Paradigm Shift
Le formulaire du site Paradigm Shift possède la même structure mais avec des placeholders au lieu de labels.

---

## 💡 Pourquoi le principe DRY est important ?

### Problème sans DRY :
- Code dupliqué = plus de risques d'erreurs
- Maintenance difficile (modifier à plusieurs endroits)
- Temps perdu à copier-coller

### Avantages avec DRY :
- **Un seul endroit** pour modifier le code
- Code plus **lisible** et **maintenable**
- Moins de bugs potentiels
- Travail en équipe facilité

---

## 🛠️ Technologies utilisées

- **PHP** : Langage serveur pour la fonction et la logique
- **HTML5** : Structure des pages
- **CSS3** : Styles (fournis par les templates HTML5 UP)
- **JavaScript** : Interactions (fournis par les templates)

---

## 📝 Notes importantes

1. Les dossiers `html5up-ethereal` et `html5up-paradigm-shift` sont les **originaux** (ne pas modifier)
2. Les dossiers `v1` sont nos **versions de travail**
3. Le fichier `index copy.html` est une **sauvegarde** de l'original
4. Le fichier `form.php` contient la **même fonction** dans les deux sites

---

## 🚀 Lancement du projet

Pour tester localement :

```bash
# Site Ethereal
cd html5up-ethereal-v1
php -S localhost:8000

# Site Paradigm Shift (dans un autre terminal)
cd html5up-paradigm-shift-v1
php -S localhost:8001
```

Puis ouvrir dans le navigateur :
- http://localhost:8000 pour Ethereal
- http://localhost:8001 pour Paradigm Shift

---

**Date du TP** : Mars 2026  
**Licence des templates** : CCA 3.0 - [HTML5 UP](https://html5up.net)
