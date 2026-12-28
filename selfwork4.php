
<?php

$users = [
    ['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'NB'],
];

foreach ($users as $user) {
    if ($user['gender'] == 'M') {
        $title = 'Sig.';
    } elseif ($user['gender'] == 'F') {
        $title = 'Sig.ra';
    } else {
        $title = '';
    }

    echo "Buongiorno " . $title . " " . $user['name'] . " " . $user['surname'] . "<br>";
}

?>
