# 🔄 DRY Practice - Formulaires PHP Réutilisables

[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)](https://html5up.net/)

## 📖 Description

Projet de **TP (Travaux Pratiques)** démontrant l'application du **principe DRY** (Don't Repeat Yourself) en créant une fonction PHP unique pour générer des formulaires de contact sur plusieurs sites web.

## 🎯 Objectif

Créer une fonction `genererFormulaire()` qui :
- Prend un **tableau associatif** de champs en paramètre
- Génère le HTML du formulaire automatiquement
- Est réutilisable sur **différents sites** avec des configurations différentes

## 📁 Structure du projet

```
DRY_PRACTICE/
│
├── 📄 README.md              ← Ce fichier
├── 📄 EXPLICATION.md         ← Guide pédagogique détaillé
├── 📄 CONTEXTE.md            ← Contexte et consignes du TP
│
├── 📁 html5up-ethereal/      ← Template original
├── 📁 html5up-ethereal-v1/   ← ✅ Version avec PHP
│   └── includes/
│       ├── form.php          ← Fonction réutilisable
│       └── contact.php       ← Configuration des champs
│
├── 📁 html5up-paradigm-shift/    ← Template original
└── 📁 html5up-paradigm-shift-v1/ ← ✅ Version avec PHP
    └── includes/
        ├── form.php
        └── contact.php
```

## 🚀 Démarrage rapide

```bash
# Cloner le repo
git clone https://github.com/DEV95200/DRY_PRACTICE-FOR-M-.git

# Aller dans le dossier d'un site
cd html5up-ethereal-v1

# Lancer le serveur PHP
php -S localhost:8000

# Ouvrir http://localhost:8000 dans le navigateur
```

## 💡 Le principe DRY en action

### Avant (code dupliqué) ❌
```html
<!-- Site 1 -->
<form>
  <input type="text" name="name" />
  <input type="email" name="email" />
  <textarea name="message"></textarea>
</form>

<!-- Site 2 - MÊME CODE copié-collé -->
<form>
  <input type="text" name="name" />
  ...
</form>
```

### Après (fonction réutilisable) ✅
```php
// form.php - UNE SEULE FOIS
function genererFormulaire($fields) {
    // Génère le HTML dynamiquement
}

// contact.php - Configuration
$fields = [
    ['name' => 'name', 'type' => 'text', 'label' => 'Name'],
    ['name' => 'email', 'type' => 'email', 'label' => 'Email'],
    ['name' => 'message', 'type' => 'textarea']
];
echo genererFormulaire($fields);
```

## 📊 Barème du TP

| Critère | Points |
|---------|--------|
| Pertinence des paramètres | /2 |
| Pertinence des valeurs | /2 |
| Utilisation des tableaux PHP | /6 |
| Fonction opérationnelle | /10 |
| Arborescence respectée | -5 si non |

## 📚 Documentation

- [EXPLICATION.md](EXPLICATION.md) - Guide pas à pas avec explications détaillées
- [CONTEXTE.md](CONTEXTE.md) - Contexte du TP et consignes

## 🙏 Crédits

- Templates : [HTML5 UP](https://html5up.net) - Licence CCA 3.0
- Ethereal : https://html5up.net/ethereal
- Paradigm Shift : https://html5up.net/paradigm-shift

---

*TP Partie Pratique - Principe DRY - Mars 2026*
