<div class="container">
    <h2 class="text-center mt-3 mb-3">Авторизация</h2>
    <h5 class="text-center text-danger"><?php echo $this->session->flashdata('error');?></h5>
    <div class="row">
        <form action="main/auth" method="post">
            <div class="mb-3">
                <label for="login" class="form-label">Логин</label>
                <input type="text" name="login" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Войти</button>
        </form>
    </div>
</div>