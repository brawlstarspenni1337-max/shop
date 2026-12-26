<div class="auth-box">
    <h1>Регистрация</h1>
    <?php if (isset($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="POST" id="regForm">
        <input type="text" name="last_name" id="last_name" placeholder="Фамилия" required>
        <input type="text" name="first_name" id="first_name" placeholder="Имя" required>
        <input type="text" name="middle_name" id="middle_name" placeholder="Отчество">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" id="password" placeholder="Пароль" required>
        <input type="password" name="confirm_password" id="confirm_password" placeholder="Подтвердите пароль" required>
        <p id="passError" style="color:red; display:none; font-size:14px;">Пароли не совпадают</p>
        
        <!-- Поле телефона с id для маски -->
        <input type="text" name="phone" id="phone" placeholder="+7 (___) ___-__-__" maxlength="18">
        
        <button type="submit">Зарегистрироваться</button>
    </form>
    <p>Уже есть аккаунт? <a href="/login">Войти</a></p>
</div>

<script>
    // Маска на ФИО (только буквы)
    ['last_name', 'first_name', 'middle_name'].forEach(id => {
        document.getElementById(id).addEventListener('input', function() {
            this.value = this.value.replace(/[^А-Яа-яЁёA-Za-z\-]/g, '');
        });
    });

    // Маска телефона
    const phoneInput = document.getElementById('phone');
    
    // При клике на поле сразу ставит +7
    phoneInput.addEventListener('focus', function() {
        if (this.value === '') {
            this.value = '+7 ';
        }
    });

    phoneInput.addEventListener('input', function() {
        let digits = this.value.replace(/\D/g, ''); // Оставляем только цифры
        if (digits.startsWith('7') || digits.startsWith('8')) {
            digits = digits.substring(1); // Убираем первую 7 или 8
        }
        digits = digits.substring(0, 10); // Ограничиваем 10 цифрами

        let formatted = '+7';
        if (digits.length > 0) formatted += ' (' + digits.substring(0, 3);
        if (digits.length >= 4) formatted += ') ' + digits.substring(3, 6);
        if (digits.length >= 7) formatted += '-' + digits.substring(6, 8);
        if (digits.length >= 9) formatted += '-' + digits.substring(8, 10);

        this.value = formatted;
    });

    // Проверка паролей
    const pass = document.getElementById('password');
    const confirmPass = document.getElementById('confirm_password');
    const passError = document.getElementById('passError');

    function checkPass() {
        if (pass.value !== confirmPass.value && confirmPass.value !== '') {
            passError.style.display = 'block';
        } else {
            passError.style.display = 'none';
        }
    }
    pass.addEventListener('input', checkPass);
    confirmPass.addEventListener('input', checkPass);

    document.getElementById('regForm').addEventListener('submit', function(e) {
        if (pass.value !== confirmPass.value) {
            e.preventDefault();
            alert('Пароли не совпадают!');
        }
    });
</script>
</main>
</body>
</html>
