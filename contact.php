<?php require 'header.php'; ?>

<h2>Обратная связь (метод POST)</h2>

<div class="form-container">
    <form action="result.php" method="POST" class="contact-form">
        <div class="form-group">
            <label for="name">Ваше имя:</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="email">Ваш Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="message">Сообщение:</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>
        
        <button type="submit">Отправить сообщение</button>
    </form>
</div>

<?php require 'footer.php'; ?>