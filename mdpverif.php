<?php
$password = 'motdepasse1';
$hash = '$2y$10$cr858ndLzdvt7uKsaznaiu.K50JuI0EPYECJpx1mLHsR1Jn40F9uq'; // hash que tu as inséré

if (password_verify($password, $hash)) {
    echo "Le hash est correct !";
} else {
    echo "Le hash NE correspond pas.";
}
?>
