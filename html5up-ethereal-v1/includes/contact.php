<?php
require_once 'form.php';

$fields = [
    ['name' => 'name', 'type' => 'text', 'label' => 'Name', 'class' => 'half'],
    ['name' => 'email', 'type' => 'email', 'label' => 'Email', 'class' => 'half'],
    ['name' => 'message', 'type' => 'textarea', 'label' => 'Message', 'rows' => 4]
];

echo genererFormulaire($fields);
?>

