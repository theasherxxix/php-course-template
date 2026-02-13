<h1>🧙♂️ Подготовка хоббитов к путешествию</h1>

<?php
$allHobbits = [ "Фродо", "Сэм", "Мерри", "Пиппин", "Бильбо", "Фатти", "Фредегар", "Рози", "Гамилькар", "Хэмфаст", "Голлас" ];
$partySize = rand(2, 5);
shuffle($allHobbits);
$party = array_slice($allHobbits, 0, $partySize);
$names = implode(", ", $party);
$countParty = count($party);
?>

<div class='block'>
В поход отправятся <?= $countParty ?> хоббитов <?= $names ?><br>
</div>

<?php
$transports = [ "Пони", "Телега", "Повозка", "Лодка", "бычья упряжка", "осёл", "плот", "буксируемая тележка", "хоббитская тачка", "ручная тележка", "нет транспорта" ];
$transport = $transports[rand(0, count($transports) - 1)];
?>

<div class='block'>
<?php if ($transport == "нет транспорта") { ?>
К сожалению, транспорта нет. Хоббитам придётся идти пешком!
<?php } else { ?>
Хоббиты нашли транспорт: <?= $transport ?>
<?php } ?>
</div>

<?php
$allSupplies = [ "Лембас", "Сыр из Шира", "Копчёная ветчина", "Яблоки из Сторожевых холмов", "Пирог миссис Маггот", "Травяной чай" ];
shuffle($allSupplies);
$supplies = array_slice($allSupplies, 0, rand(2, 6));
?>

<div class='block'>
Собраны припасы:<br>
<?php foreach ($supplies as $supply) {
    echo "- $supply <br>";
} ?>
</div>

<?php
$partyEvents = [
    "{hobbit} забыл закрыть окно, и ветер разнёс бумаги по всему дому.",
    "{hobbit} нашёл старый мешок печенья и устроил перекус перед выходом.",
    "{hobbit} вспомнил про недоваренный суп и побежал выключать печь.",
    "{hobbit} забыл карту дома и пришлось возвращаться.",
    "{hobbit} вдруг объявил, что пора спешить, и все ускорились!"
];

$delayDays = count($supplies);
$events = array_slice($partyEvents, 0, rand(1, 3));
?>

<div class='block'>
Случились события:<br>
<?php
foreach ($events as $event) {
    $randomHobbit = $party[array_rand($party)];
    $eventText = str_replace("{hobbit}", $randomHobbit, $event);
    echo "- $eventText <br>";
    $delayDays++;
}
?>
</div>

<?php
$nazgulDays = 5;
?>

<div class='block'>
Сколько дней собирались хоббиты: <?= $delayDays ?><br>
<?php
if ($delayDays < $nazgulDays) {
    echo "✨ Хоббиты успели выйти в путь раньше назгулов!";
} elseif ($delayDays == $nazgulDays) {
    echo "✨ Хоббиты успели от назгулов в самый последний момент!";
} else {
    $late = $delayDays - $nazgulDays;
    echo "⚔️ Назгулы настигли хоббитов! Опоздали на $late дней!";
}
?>
</div>