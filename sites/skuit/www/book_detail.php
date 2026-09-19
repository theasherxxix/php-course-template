<?php
$studentName = "Шерстнёв Александр Сергеевич";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$jsonPath = __DIR__ . '/books_storage.json';

$currentBook = null;
if (file_exists($jsonPath)) {
    $json = file_get_contents($jsonPath);
    $books = json_decode($json, true);

    if (is_array($books)) {
        foreach ($books as $b) {
            if (isset($b['id']) && $b['id'] == $id) {
                $currentBook = $b;
                break;
            }
        }
    }
}

if (!$currentBook) {
    $bookName = "Книга не найдена";
    $bookAuthor = "-";
    $bookYear = "-";
    $bookDescription = "Запрошенная книга не существует в каталоге.";
} else {
    $bookName = $currentBook['name'];
    $bookAuthor = $currentBook['author'];
    $bookYear = $currentBook['year'];
    $bookDescription = $currentBook['description'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($bookName); ?> — Детальная страница</title>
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
            max-width: 800px;
            margin: 20px auto 0 auto;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            margin-top: 0;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 15px;
            color: #0066cc;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<header>
    <h2>Книжный каталог</h2>
    <p>Студент: <?php echo htmlspecialchars($studentName); ?></p>
</header>

<main>
    <a href="/books.php" class="back-link">&larr; Назад к списку книг</a>
    <h1><?php echo htmlspecialchars($bookName); ?></h1>
    <p><strong>Автор:</strong> <?php echo htmlspecialchars($bookAuthor); ?></p>
    <p><strong>Год издания:</strong> <?php echo htmlspecialchars($bookYear); ?></p>
    <p><strong>Описание:</strong> <?php echo htmlspecialchars($bookDescription); ?></p>
</main>

<footer>
    &copy; <?php echo date('Y'); ?> Книжный каталог. Все права защищены.
</footer>

</body>
</html>
