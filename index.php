<?php require 'header.php'; ?>

<h2>Поиск методом GET</h2>

<div class="form-container">
    <form action="index.php" method="GET" class="search-form">
        <label for="search">Введите имя для поиска:</label>
        <input type="text" id="search" name="q" placeholder="например, Анна" 
               value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
        <button type="submit">Найти</button>
    </form>
</div>

<?php
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    $searchQuery = htmlspecialchars(trim($_GET['q'])); // Защита от XSS
    echo '<div class="result-box">';
    echo "<h3>Результат поиска:</h3>";
    echo "<p>Вы искали: <strong>" . $searchQuery . "</strong></p>";
    echo "<p>Данные переданы методом GET. Параметры видны в адресной строке:</p>";
    echo "<code>" . htmlspecialchars($_SERVER['REQUEST_URI']) . "</code>";
    echo '</div>';
} else {
    echo '<p class="info">Введите данные в форму поиска.</p>';
}
?>

<?php require 'footer.php'; ?>