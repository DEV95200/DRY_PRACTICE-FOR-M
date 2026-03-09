# EXPLICATION - TP Principe DRY (Don't Repeat Yourself)

## 📌 Objectif du TP

Créer une **fonction PHP unique et réutilisable** qui génère un formulaire de contact identique sur **deux sites web différents**, sans copier-coller le code du formulaire.

---

## 🗂️ Arborescence du projet

Voici la structure des dossiers à respecter (sinon -5 points !) :

```
portfolio/
│
├── html5up-ethereal/              ← Site original (ne pas toucher)
│   └── index.html
│
├── html5up-ethereal-v1/           ← Notre version modifiée
│   ├── assets/
│   ├── images/
│   ├── includes/
│   │   ├── contact.php            ← Configuration des champs
│   │   └── form.php               ← LA FONCTION RÉUTILISABLE
│   ├── index copy.html            ← Sauvegarde de l'original
│   ├── index.php                  ← Fichier principal (appelle contact.php)
│   ├── LICENSE.txt
│   └── README.txt
│
├── html5up-paradigm-shift/        ← Site original (ne pas toucher)
│   └── index.html
│
└── html5up-paradigm-shift-v1/     ← Notre version modifiée
    ├── assets/
    ├── images/
    ├── includes/
    │   ├── contact.php            ← Configuration des champs
    │   └── form.php               ← LA MÊME FONCTION
    ├── index copy.html
    ├── index.php
    ├── LICENSE.txt
    └── README.txt
```

---

## 🔧 Étape par étape

### Étape 1 : Créer la structure des dossiers

On crée les dossiers `v1` pour chaque site avec un sous-dossier `includes/` :

```bash
mkdir -p html5up-ethereal-v1/includes
mkdir -p html5up-paradigm-shift-v1/includes
```

### Étape 2 : Copier les fichiers de base

On copie les assets, images et fichiers depuis les sites originaux vers les versions `v1`.

---

### Étape 3 : Créer `form.php` - LA FONCTION RÉUTILISABLE

C'est le cœur du projet ! Cette fonction utilise un **tableau associatif** pour générer le HTML du formulaire.

**Fichier : `includes/form.php`**

```php
<?php
/**
 * Génère un formulaire de contact réutilisable
 * @param array $fields Tableau associatif des champs du formulaire
 * @return string HTML du formulaire
 */
function genererFormulaire($fields) {
    $html = '<form method="post" action="#">';
    $html .= '<div class="fields">';
    
    // On parcourt le tableau de champs
    foreach ($fields as $field) {
        $class = isset($field['class']) ? $field['class'] : '';
        $html .= '<div class="field ' . $class . '">';
        
        // Si le champ a un label, on l'affiche
        if (isset($field['label'])) {
            $html .= '<label for="' . $field['name'] . '">' . $field['label'] . '</label>';
        }
        
        // Selon le type : textarea ou input
        if ($field['type'] === 'textarea') {
            $rows = isset($field['rows']) ? $field['rows'] : 4;
            $placeholder = isset($field['placeholder']) ? ' placeholder="' . $field['placeholder'] . '"' : '';
            $html .= '<textarea name="' . $field['name'] . '" id="' . $field['name'] . '"' . $placeholder . ' rows="' . $rows . '"></textarea>';
        } else {
            $placeholder = isset($field['placeholder']) ? ' placeholder="' . $field['placeholder'] . '"' : '';
            $html .= '<input type="' . $field['type'] . '" name="' . $field['name'] . '" id="' . $field['name'] . '"' . $placeholder . ' />';
        }
        
        $html .= '</div>';
    }
    
    $html .= '</div>';
    $html .= '<ul class="actions">';
    $html .= '<li><input type="submit" value="Send Message" class="button primary" /></li>';
    $html .= '</ul>';
    $html .= '</form>';
    
    return $html;
}
?>
```

#### 💡 Explication simple :

1. La fonction **reçoit un tableau** `$fields` qui contient tous les champs du formulaire
2. Elle **boucle** sur chaque champ avec `foreach`
3. Pour chaque champ, elle regarde ses propriétés (name, type, label, placeholder, etc.)
4. Elle **construit le HTML** au fur et à mesure dans `$html`
5. Elle **retourne** le HTML complet

---

### Étape 4 : Créer `contact.php` - Configuration des champs

Ce fichier définit **quels champs** on veut dans le formulaire pour chaque site.

**Pour Ethereal (`html5up-ethereal-v1/includes/contact.php`)** :

```php
<?php
require_once 'form.php';

$fields = [
    ['name' => 'name', 'type' => 'text', 'label' => 'Name', 'class' => 'half'],
    ['name' => 'email', 'type' => 'email', 'label' => 'Email', 'class' => 'half'],
    ['name' => 'message', 'type' => 'textarea', 'label' => 'Message', 'rows' => 4]
];

echo genererFormulaire($fields);
?>
```

**Pour Paradigm Shift (`html5up-paradigm-shift-v1/includes/contact.php`)** :

```php
<?php
require_once 'form.php';

$fields = [
    ['name' => 'name', 'type' => 'text', 'placeholder' => 'Name', 'class' => 'half'],
    ['name' => 'email', 'type' => 'email', 'placeholder' => 'Email', 'class' => 'half'],
    ['name' => 'message', 'type' => 'textarea', 'placeholder' => 'Message', 'rows' => 7]
];

echo genererFormulaire($fields);
?>
```

#### 💡 Différences entre les deux :
- **Ethereal** utilise des `label` (étiquettes visibles au-dessus du champ)
- **Paradigm Shift** utilise des `placeholder` (texte grisé dans le champ)
- Les `rows` du textarea sont différents (4 vs 7)

---

### Étape 5 : Créer `index.php` - Le fichier principal

On transforme `index.html` en `index.php` et on remplace le formulaire HTML par un simple `include` :

```php
<!-- Dans la section Contact, on remplace tout le <form>...</form> par : -->
<?php include 'includes/contact.php'; ?>
```

C'est tout ! Le formulaire sera généré automatiquement.

---

## 🎯 Principe DRY expliqué

**DRY = Don't Repeat Yourself** (Ne te répète pas)

### ❌ AVANT (sans DRY) :
- Le formulaire HTML est copié-collé dans chaque `index.html`
- Si on veut changer quelque chose, il faut modifier **tous** les fichiers

### ✅ APRÈS (avec DRY) :
- La fonction `genererFormulaire()` est écrite **une seule fois** dans `form.php`
- Chaque site configure ses champs dans `contact.php`
- Si on veut modifier le formulaire, on change **un seul fichier**

---

## 📊 Comment utiliser le tableau associatif

Un **tableau associatif** en PHP, c'est un tableau où chaque valeur a un nom (clé) :

```php
$field = [
    'name' => 'email',      // Le nom du champ
    'type' => 'email',      // Le type HTML (text, email, textarea...)
    'label' => 'Email',     // Le texte du label
    'class' => 'half',      // La classe CSS
    'rows' => 4             // Nombre de lignes (pour textarea)
];
```

On peut ensuite accéder aux valeurs avec :
```php
$field['name']   // Donne : 'email'
$field['type']   // Donne : 'email'
```

---

## 🧪 Comment tester

1. Ouvrir un terminal dans le dossier du site
2. Lancer un serveur PHP :
   ```bash
   cd html5up-ethereal-v1
   php -S localhost:8000
   ```
3. Ouvrir le navigateur sur `http://localhost:8000`
4. Vérifier que le formulaire s'affiche correctement !

---

## ✅ Récapitulatif du barème

| Critère | Points | ✓ |
|---------|--------|---|
| Pertinence des paramètres | /2 | `$fields` (tableau) |
| Pertinence des valeurs des arguments | /2 | name, type, label, placeholder, class, rows |
| Concision du code (tableaux PHP) | /6 | Utilisation de tableaux + foreach |
| Fonction opérationnelle | /10 | Le formulaire s'affiche sur le site |
| Non-respect de l'arborescence | -5 | Structure respectée |

---

**Auteur** : TP Partie Pratique - Principe DRY
