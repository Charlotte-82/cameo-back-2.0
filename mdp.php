<?php
$password = 'M072P4553!';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Affichera le mot de passe haché que tu peux copier dans ta base de données
echo $hashed_password;
?>