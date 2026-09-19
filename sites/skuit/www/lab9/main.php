<?php
/*
 * Лабораторная работа №9: ООП в PHP (Классы и объекты)
 * Студент: Шерстнёв Александр Сергеевич
 * Группа: С024
 */

// ==========================================
// 1, 2, 3. Класс Book
// ==========================================
class Book {
    public string $title;
    public string $author;
    public int $year;

    // 2) Конструктор для автоматической инициализации свойств
    public function __construct(string $title = "", string $author = "", int $year = 0) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
    }

    // 1) Метод getInfo()
    public function getInfo(): string {
        return "Название: «{$this->title}», Автор: {$this->author}, Год: {$this->year}";
    }

    // 3) Метод isOld() — возвращает true, если книге больше 50 лет
    public function isOld(): bool {
        $currentYear = (int)date('Y');
        return ($currentYear - $this->year) > 50;
    }
}
?>

<h2>Лабораторная работа №9: Объектно-Ориентированное Программирование (ООП)</h2>

<!-- 1. Первое знакомство с классом Book (установка свойств вручную) -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>1. Класс Book (ручное заполнение свойств)</h3>
    <div class="alert alert-secondary">
        <?php
        // Создание 2 объектов вручную
        $bookManual1 = new Book();
        $bookManual1->title = "Война и мир";
        $bookManual1->author = "Лев Толстой";
        $bookManual1->year = 1869;

        $bookManual2 = new Book();
        $bookManual2->title = "Мастер и Маргарита";
        $bookManual2->author = "Михаил Булгаков";
        $bookManual2->year = 1967;

        echo $bookManual1->getInfo() . "<br>";
        echo $bookManual2->getInfo() . "<br>";
        ?>
    </div>
</div>

<!-- 2. Использование конструктора и массива объектов -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>2. Конструктор __construct() и массив объектов Book</h3>
    <div class="alert alert-secondary">
        <?php
        // Создание массива из 3 объектов через конструктор
        $books = [
            new Book("Преступление и наказание", "Фёдор Достоевский", 1866),
            new Book("Гарри Поттер и философский камень", "Дж. К. Роулинг", 1997),
            new Book("Капитанская дочка", "Александр Пушкин", 1836)
        ];

        // Вывод информации в цикле
        foreach ($books as $index => $book) {
            echo "Книга #" . ($index + 1) . ": " . $book->getInfo() . "<br>";
        }
        ?>
    </div>
</div>

<!-- 3. Проверка метода isOld() -->
<div class="card mb-3 p-3 shadow-sm">
    <h3>3. Проверка возраста книг (метод isOld())</h3>
    <div class="alert alert-secondary">
        <?php
        foreach ($books as $book) {
            if ($book->isOld()) {
                echo "Книга «{$book->title}» является старой (> 50 лет)<br>";
            } else {
                echo "Книга «{$book->title}» не является старой (<= 50 лет)<br>";
            }
        }
        ?>
    </div>
</div>

<!-- 4 & 5. Собственный класс Product с приватным свойством и геттером -->
<?php
// Класс Product (Строительный магазин)
class Product {
    public string $name;
    public float $price;
    public int $quantity;

    // 5) Private свойство
    private string $sku;

    // Конструктор
    public function __construct(string $name, float $price, int $quantity, string $sku) {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
        $this->sku = $sku;
    }

    // Метод 1: Полная стоимость на складе
    public function getTotalCost(): float {
        return $this->price * $this->quantity;
    }

    // Метод 2: Цена со скидкой
    public function getDiscountedPrice(float $percent): float {
        return $this->price * (1 - $percent / 100);
    }

    // 5) Public метод (Геттер) для private свойств $sku
    public function getSku(): string {
        return $this->sku;
    }
}
?>

<div class="card mb-3 p-3 shadow-sm">
    <h3>4 и 5. Собственный класс Product (Свойства, методы, private и геттер)</h3>
    <div class="alert alert-secondary">
        <?php
        // Создаем минимум 3 объекта класса Product
        $productsList = [
            new Product("Перфоратор Bosch 800W", 7500.00, 5, "SKU-BOSCH-800"),
            new Product("Гипсокартон KNAUF 12.5мм", 450.00, 100, "SKU-KNAUF-125"),
            new Product("Цемент М500 50кг", 520.00, 40, "SKU-CEM-M500")
        ];

        // Вывод свойств и результатов работы методов
        foreach ($productsList as $product) {
            echo "<div class='mb-2 pb-2 border-bottom'>";
            echo "<strong>Товар:</strong> {$product->name}<br>";
            echo "<strong>Артикул (private через геттер getSku()):</strong> <code>{$product->getSku()}</code><br>";
            echo "<strong>Цена:</strong> {$product->price} руб. | <strong>Количество:</strong> {$product->quantity} шт.<br>";
            echo "<strong>Общая стоимость на складе:</strong> {$product->getTotalCost()} руб.<br>";
            echo "<strong>Цена со скидкой 10%:</strong> " . number_format($product->getDiscountedPrice(10), 2) . " руб.<br>";
            echo "</div>";
        }
        ?>
    </div>
</div>
