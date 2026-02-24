<?php require 'header.php'; ?>

<h2>Результаты обработки формы</h2>

<?php
// Проверяем, был ли запрос методом POST и существуют ли все необходимые поля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && 
    isset($_POST['name']) && 
    isset($_POST['email']) && 
    isset($_POST['message'])) {
    
    // Экранируем данные для безопасного вывода
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    echo '<div class="result-box success">';
    echo "<h3>Данные успешно получены!</h3>";
    echo "<p><strong>Имя:</strong> " . $name . "</p>";
    echo "<p><strong>Email:</strong> " . $email . "</p>";
    echo "<p><strong>Сообщение:</strong><br>" . nl2br($message) . "</p>";
    echo "<p class='note'><em>✓ Данные были отправлены методом POST и не видны в адресной строке.</em></p>";
    echo '</div>';
    
} else {
    echo '<div class="result-box error">';
    echo "<h3>Ошибка!</h3>";
    echo "<p>Данные не были отправлены или форма пуста.</p>";
    echo "<p>Пожалуйста, <a href='contact.php'>вернитесь на страницу контактов</a> и заполните форму.</p>";
    echo '</div>';
}
?>

<p class="back-link"><a href="index.php">← Вернуться на главную</a></p>

<?php require 'footer.php'; ?>