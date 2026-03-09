<?php
/**
 * Génère un formulaire de contact réutilisable
 * @param array $fields Tableau associatif des champs du formulaire
 * @return string HTML du formulaire
 */
function genererFormulaire($fields) {
    $html = '<form method="post" action="#">';
    $html .= '<div class="fields">';
    
    foreach ($fields as $field) {
        $class = isset($field['class']) ? $field['class'] : '';
        $html .= '<div class="field ' . $class . '">';
        
        if (isset($field['label'])) {
            $html .= '<label for="' . $field['name'] . '">' . $field['label'] . '</label>';
        }
        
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
