<div class="container">
    <h2 class="text-center mt-3 mb-3">Добро пожаловать в интернет-магазин Спортивный инвентарь!</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        
    <?php
    foreach($products as $row){
        echo '<div class="col">
        <div class="card h-100">
        <div class="card-body">
            <h5 class="card-title">'.$row['name_product'].'</h5>
            <p class="card-text">Назначение: <b>'.$row['name_appointment'].'</b></p>
            <p class="card-text">Производитель: <b>'.$row['manufacturer'].'</b></p>
            <p class="card-text">Материал: <b>'.$row['material'].'</b></p>
            <p class="card-text">Цена: <b>'.$row['price'].' руб.</b></p>
        </div>
        <div class="card-footer">
            <form action="client/add_order" method="post">
                <input type="hidden" name="id_product" value="'.$row['id_product'].'">
                <input type="hidden" name="price" value="'.$row['price'].'">
                <button type="submit" class="btn btn-primary">Купить</button>
            </form>
        </div>
        </div>
        </div>';
    }
    ?>
    </div>

</div>