<div class="container">
    <h2 class="text-center mt-3 mb-3">Создать новый продукт</h2>
    <div class="row">
        <form action="manager/update_product" method="post">
            <input type="hidden" name="id_product" value="<?=$id_product;?>">
            <div class="mb-3">
                <label for="name_product" class="form-label">Название продукта</label>
                <input type="text" name="name_product" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Цена</label>
                <input type="number" name="price" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="manufacturer" class="form-label">Производитель</label>
                <input type="text" name="manufacturer" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="material" class="form-label">Материал</label>
                <input type="text" name="material" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="id_appointment" class="form-label">Категория</label>
                <select name="id_appointment" class="form-select" required>
                    <?php
                    foreach($category as $row){
                    echo '<option value="'.$row['id_appointment'].'">'.$row['name_appointment'].'</option>';
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Исправить</button>
        </form>
    </div>
</div>