<?php
$name = 'Шерстнёв Александр Сергеевич';
$age = 22;
?>

<title><?= $name?></title>
<?for ($age; $age > 0; $age-- ) :?>
    <p> <?= $age?> Статичный текст </p>
<?endfor;?>