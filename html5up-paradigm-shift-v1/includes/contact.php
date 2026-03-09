<?php
require_once 'form.php';

$fields = [
    ['name' => 'name', 'type' => 'text', 'placeholder' => 'Name', 'class' => 'half'],
    ['name' => 'email', 'type' => 'email', 'placeholder' => 'Email', 'class' => 'half'],
    ['name' => 'message', 'type' => 'textarea', 'placeholder' => 'Message', 'rows' => 7]
];

echo genererFormulaire($fields);
?>
