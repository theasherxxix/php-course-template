<?php
$studentName = "Шерстнёв Александр Сергеевич";
$jsonPath = __DIR__ . '/books_storage.json';

if (file_exists($jsonPath)) {
    $json = file_get_contents($jsonPath);
    $books = json_decode($json, true);
} else {
    $books = [];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная страница каталога</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header, footer {
            background-color: #333;
            color: white;
            padding: 15px 20px;
            text-align: center;
            flex-shrink: 0;
        }

        main {
            flex: 1;
            padding: 20px;
            background-color: white;
            margin: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            margin-top: 0;
        }

        h2 {
            margin-bottom: 5px;
        }

        a {
            color: #0066cc;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        hr {
            border: 0;
            border-top: 1px solid #ccc;
            margin: 15px 0;
        }
    </style>
</head>
<body>
<header>
    <h2>Книжный каталог</h2>
    <p>Студент: <?php echo $studentName; ?></p>
</header>

<main>
    <h1>Список книг (Динамический каталог из JSON)</h1>
    <?php if (!empty($books)): ?>
        <?php foreach ($books as $book): ?>
            <h2>
                <a href="/book_detail.php?id=<?php echo $book['id']; ?>">
                    <?php echo htmlspecialchars($book['name']); ?>
                </a>
            </h2>
            <p><strong>Автор:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
            <p><strong>Год:</strong> <?php echo htmlspecialchars($book['year']); ?></p>
            <hr>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Книги не найдены.</p>
    <?php endif; ?>
</main>

<footer>
    &copy; <?php echo date('Y'); ?> Книжный каталог. Все права защищены.
</footer>
</body>
</html>
