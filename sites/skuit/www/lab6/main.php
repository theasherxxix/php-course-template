<?php
/*
 * Лабораторная работа №6
 * Студент: Шерстнёв Александр Сергеевич
 * Группа: С024
 */

// ==========================================
// 3. Создание скалярных переменных
// ==========================================

// 1) 15 строковых переменных для названий товаров
$product1 = "Кирпич красный строительный";
$product2 = "Цемент М500 50кг";
$product3 = "Доска обрезная 50х150х6000мм";
$product4 = "Песок строительный речной";
$product5 = "Щебень гранитный фр. 20-40";
$product6 = "Грунтовка глубокого проникновения 10л";
$product7 = "Краска фасадная белая 9л";
$product8 = "Гипсокартон KNAUF 12.5мм 2500х1200";
$product9 = "Профиль оцинкованный ПП 60х27";
$product10 = "Саморезы по металлу 3.5х35 (1000 шт)";
$product11 = "Гвозди строительные 100мм (1кг)";
$product12 = "Пена монтажная всесезонная 750мл";
$product13 = "Герметик силиконовый прозрачный";
$product14 = "Шпаклевка финишная 25кг";
$product15 = "Плитка керамическая настенная 1кв.м";

// 2) 15 переменных с ценами
$price1 = 25;
$price2 = 450;
$price3 = 650;
$price4 = 1200;
$price5 = 1500;
$price6 = 350;
$price7 = 850;
$price8 = 400;
$price9 = 180;
$price10 = 250;
$price11 = 150;
$price12 = 500;
$price13 = 320;
$price14 = 600;
$price15 = 950;

// 3) Помещаем все названия товаров в массив $products
$products = [
    $product1, $product2, $product3, $product4, $product5,
    $product6, $product7, $product8, $product9, $product10,
    $product11, $product12, $product13, $product14, $product15
];

// 4) Помещаем все цены в массив $prices
$prices = [
    $price1, $price2, $price3, $price4, $price5,
    $price6, $price7, $price8, $price9, $price10,
    $price11, $price12, $price13, $price14, $price15
];
?>

<h2>3. Скалярные переменные и циклы</h2>

<h3>Список товаров (через цикл for)</h3>
<div class="product-list">
    <?php for ($i = 0; $i < count($products); $i++): ?>
        <div class="product-card">
            <div class="product-name"><?= $products[$i] ?></div>
            <div class="product-price"><?= $prices[$i] ?> руб.</div>
        </div>
    <?php endfor; ?>
</div>

<div class="alert alert-info mt-3">
    <strong>Ответы на вопросы по теме 3:</strong><br>
    • <strong>Что такое for:</strong> Цикл <code>for</code> используется для повторения блока кода заданное количество раз. Состоит из инициализации счетчика, условия продолжения и изменения счетчика.<br>
    • <strong>Что такое $i++:</strong> Инкремент — увеличение значения переменной <code>$i</code> на 1 после каждого шага цикла.<br>
    • <strong>Что такое count():</strong> Встроенная функция PHP, которая возвращает количество элементов в массиве.<br>
    • <strong>Тип данных $products и $prices:</strong> Переменные <code>$products</code> и <code>$prices</code> имеют тип данных <strong>array</strong> (массив).
</div>

<!-- ==========================================
     4. Создание массивов со значениями 
     ========================================== -->
<?php
// 1) Создаем массивы и сразу заполняем 10 элементами
$products2 = [
    "Молоток малярный 500g",
    "Отвертка крестовая PH2",
    "Пассатижи 180мм",
    "Рулетка измерительная 5м",
    "Уровень строительный 60см",
    "Ножовка по дереву 450мм",
    "Перфоратор SDS-plus 800Вт",
    "Дрель-шуруповерт аккумуляторная",
    "Болгарка (УШМ) 125мм 900Вт",
    "Лобзик электрический 650Вт"
];

$prices2 = [750, 350, 450, 250, 800, 600, 4500, 3200, 2800, 2400];

// 2) Добавляем по 3 элемента с помощью созданных ранее скалярных переменных
$products2[] = $product1;
$products2[] = $product2;
$products2[] = $product3;

$prices2[] = $price1;
$prices2[] = $price2;
$prices2[] = $price3;
?>

<h2>4. Массивы со значениями (13 элементов)</h2>
<div class="product-list">
    <?php for ($j = 0; $j < count($products2); $j++): ?>
        <div class="product-card">
            <div class="product-name"><?= $products2[$j] ?></div>
            <div class="product-price"><?= $prices2[$j] ?> руб.</div>
        </div>
    <?php endfor; ?>
</div>

<!-- ==========================================
     5. Двумерные массивы 
     ========================================== -->
<?php
// 1) Пустой массив $items, заполняем 10 массивами по 2 элемента [название, цена]
$items = [];
$items[] = ["Мастерок строительный 200мм", 260];
$items[] = ["Кисть флейцевая 75мм", 120];
$items[] = ["Валик поролоновый 180мм", 180];
$items[] = ["Лента малярная 50ммх50м", 210];
$items[] = ["Растворитель 646 1л", 190];
$items[] = ["Клей для плитки усиленный 25кг", 420];
$items[] = ["Затирка для швов белая 2кг", 280];
$items[] = ["Сетка малярная серпянка 45м", 340];
$items[] = ["Правило алюминиевое 1.5м", 890];
$items[] = ["Шпатель фасадный 300мм", 230];
?>

<h2>5. Двумерные массивы (индексированные)</h2>
<h3>Вывод с помощью цикла foreach:</h3>
<div class="product-list">
    <?php foreach ($items as $item): ?>
        <div class="product-card">
            <div class="product-name"><?= $item[0] ?></div>
            <div class="product-price"><?= $item[1] ?> руб.</div>
        </div>
    <?php endforeach; ?>
</div>

<div class="alert alert-info mt-3">
    <strong>Ответы на вопросы по теме 5 (двумерные массивы):</strong><br>
    • <strong>Что такое двумерный массив:</strong> Это массив, элементами которого являются другие массивы (массив массивов).<br>
    • <strong>Что логичнее использовать на практике:</strong> На практике логичнее использовать один объединенный (двумерный или ассоциативный) список, так как название товара и его цена образуют единый объект (сущность "Товар") и хранение их вместе предотвращает рассинхронизацию данных.<br>
    • <strong>Что за конструкция foreach:</strong> Специальный цикл в PHP для обхода элементов массива. На каждой итерации значение текущего элемента автоматически помещается в переменную (например, <code>$item</code>).
</div>

<!-- ==========================================
     6. Ассоциативные массивы
     ========================================== -->
<?php
// Создаем массив $goods со структурами ['name' => ..., 'price' => ...]
$goods = [
    ["name" => "Дрель сетевая 500Вт", "price" => 1850],
    ["name" => "Шлифмашина эксцентриковая", "price" => 3100],
    ["name" => "Степлер строительный металлический", "price" => 650],
    ["name" => "Скобы для степлера 10мм (1000 шт)", "price" => 120],
    ["name" => "Уровень лазерный 2 луча", "price" => 4200],
    ["name" => "Очки защитные прозрачные", "price" => 250],
    ["name" => "Перчатки рабочие с КЩС", "price" => 90],
    ["name" => "Каска строительная белая", "price" => 450],
    ["name" => "Респиратор FFP2 с клапаном", "price" => 180],
    ["name" => "Тачка строительная двухколесная", "price" => 3800],
    ["name" => "Ведро строительное 12л", "price" => 210],
    ["name" => "Лопата совковая с черенком", "price" => 550]
];
?>

<h2>6. Ассоциативные массивы</h2>
<div class="product-list">
    <?php foreach ($goods as $good): ?>
        <div class="product-card">
            <div class="product-name"><?= $good['name'] ?></div>
            <div class="product-price"><?= $good['price'] ?> руб.</div>
        </div>
    <?php endforeach; ?>
</div>

<!-- ==========================================
     7. Случайные элементы
     ========================================== -->
<?php
// Создаем $goodsRandom (45 элементов) из случайных сочетаний $products и $prices
$goodsRandom = [];
for ($k = 0; $k < 45; $k++) {
    $randNameIndex = array_rand($products);
    $randPriceIndex = array_rand($prices);
    $goodsRandom[] = [
        "name" => $products[$randNameIndex],
        "price" => $prices[$randPriceIndex]
    ];
}
?>

<h2>7. Случайные элементы (45 товаров)</h2>
<div class="product-list">
    <?php foreach ($goodsRandom as $randGood): ?>
        <div class="product-card">
            <div class="product-name"><?= $randGood['name'] ?></div>
            <div class="product-price"><?= $randGood['price'] ?> руб.</div>
        </div>
    <?php endforeach; ?>
</div>

<!-- ==========================================
     8. Условия
     ========================================== -->
<h2>8. Фильтрация товаров по условиям</h2>

<h3>Товары дороже 100 рублей (> 100 руб.):</h3>
<div class="product-list">
    <?php foreach ($goodsRandom as $item): ?>
        <?php if ($item['price'] > 100): ?>
            <div class="product-card">
                <div class="product-name"><?= $item['name'] ?></div>
                <div class="product-price"><?= $item['price'] ?> руб.</div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<h3>Товары дороже 1000 рублей (> 1000 руб.):</h3>
<div class="product-list">
    <?php foreach ($goodsRandom as $item): ?>
        <?php if ($item['price'] > 1000): ?>
            <div class="product-card">
                <div class="product-name"><?= $item['name'] ?></div>
                <div class="product-price"><?= $item['price'] ?> руб.</div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<h3>Товары от 100 до 1000 рублей (> 100 руб. и < 1000 руб.):</h3>
<div class="product-list">
    <?php foreach ($goodsRandom as $item): ?>
        <?php if ($item['price'] > 100 && $item['price'] < 1000): ?>
            <div class="product-card">
                <div class="product-name"><?= $item['name'] ?></div>
                <div class="product-price"><?= $item['price'] ?> руб.</div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
