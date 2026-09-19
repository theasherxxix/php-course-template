<?php
/*
 * Лабораторная работа №8
 * Студент: Шерстнёв Александр Сергеевич
 * Группа: С024
 */
?>

<h2>Лабораторная работа №8: Функции в PHP</h2>

<!-- 1. Функция printHelloWorld() -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>Задача 1: Функция printHelloWorld()</h3>
    <p><em>Функция печатает «Привет, мир!»:</em></p>
    <div class="alert alert-secondary">
        <?php
        function printHelloWorld() {
            echo "Привет, мир!";
        }
        printHelloWorld();
        ?>
    </div>
</div>

<!-- 2. Функция getHelloWorld() -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>Задача 2: Функция getHelloWorld()</h3>
    <p><em>Функция возвращает текст «Привет, мир!», результат сохраняется в $res и печатается:</em></p>
    <div class="alert alert-secondary">
        <?php
        function getHelloWorld() {
            return "Привет, мир!";
        }
        $res = getHelloWorld();
        echo $res;
        ?>
    </div>
</div>

<!-- 3 (а). Функция printHelloWorldWithName($name) -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>Задача 3a: Функция printHelloWorldWithName($name)</h3>
    <p><em>Функция принимает имя в параметр $name и печатает «Привет, [содержимое name]!»:</em></p>
    <div class="alert alert-secondary">
        <?php
        function printHelloWorldWithName($name) {
            echo "Привет, " . $name . "!";
        }
        printHelloWorldWithName("Александр");
        ?>
    </div>
</div>

<!-- 3 (б). Функция getHelloWorldWithName($name) -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>Задача 3b: Функция getHelloWorldWithName($name)</h3>
    <p><em>Функция принимает имя в параметр $name, возвращает строку в переменную $hello и печатает ее:</em></p>
    <div class="alert alert-secondary">
        <?php
        function getHelloWorldWithName($name) {
            return "Привет, " . $name . "!";
        }
        $hello = getHelloWorldWithName("Шерстнёв Александр");
        echo $hello;
        ?>
    </div>
</div>

<!-- 4. Функция calculateTotal($price, $count) -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>Задача 4: Функция calculateTotal($price, $count)</h3>
    <p><em>Функция возвращает итоговую стоимость ($price * $count). Вызываем 5 раз:</em></p>
    <div class="alert alert-secondary">
        <?php
        function calculateTotal($price, $count) {
            return $price * $count;
        }

        $testCases = [
            ["price" => 150, "count" => 3],
            ["price" => 450, "count" => 10],
            ["price" => 1200, "count" => 2],
            ["price" => 85, "count" => 25],
            ["price" => 3200, "count" => 5]
        ];

        foreach ($testCases as $index => $item) {
            $total = calculateTotal($item['price'], $item['count']);
            echo "Вызов " . ($index + 1) . ": Цена = {$item['price']} руб., Кол-во = {$item['count']} шт. => <strong>Итоговая сумма: {$total} руб.</strong><br>";
        }
        ?>
    </div>
</div>

<!-- 5. Функция isEven($number) -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>Задача 5: Функция isEven($number)</h3>
    <p><em>Проверка случайного числа на чётность:</em></p>
    <div class="alert alert-secondary">
        <?php
        function isEven($number) {
            return $number % 2 === 0;
        }

        $randomNumber = rand(1, 100);
        $isCheck = isEven($randomNumber);

        echo "Переданное случайное число: <strong>{$randomNumber}</strong><br>";
        echo "Результат: <strong>";
        if ($isCheck === true) {
            echo "Четное";
        } else {
            echo "Не четное";
        }
        echo "</strong>";
        ?>
    </div>
</div>

<!-- 6. Функция compare($a, $b) -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>Задача 6: Функция compare($a, $b)</h3>
    <p><em>Функция печатает большее из двух чисел. Несколько вызовов со случайными числами:</em></p>
    <div class="alert alert-secondary">
        <?php
        function compare($a, $b) {
            if ($a > $b) {
                echo "Сравнение ({$a} и {$b}): Большее число — <strong>{$a}</strong><br>";
            } elseif ($b > $a) {
                echo "Сравнение ({$a} и {$b}): Большее число — <strong>{$b}</strong><br>";
            } else {
                echo "Сравнение ({$a} и {$b}): Числа равны (<strong>{$a}</strong>)<br>";
            }
        }

        for ($i = 1; $i <= 5; $i++) {
            $num1 = rand(1, 500);
            $num2 = rand(1, 500);
            compare($num1, $num2);
        }
        ?>
    </div>
</div>
