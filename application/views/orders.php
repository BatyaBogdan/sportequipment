<div class="container">
    <h2 class="text-center mt-3 mb-3">Все заказы менеджера</h2>
    <table class="table">
        <tr>
            <th>№</th>
            <th>Имя</th>
            <th>Дата заказа</th>
            <th>Название продукта</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
        <?php
        foreach($orders as $row){
            if($row['status'] == 'Новая заявка'){
                $edit = '<form action="manager/accept_order" method="post">
            <input type="hidden" name="id_order" value="'.$row['id_order'].'">
            <button type="submit" class="btn btn-primary">Принять</button>
            </form>';
            }
            else {
                $edit = '';
            }
            echo '<tr><td>'.$row['id_order'].'</td>
            <td>'.$row['first_name'].'</td>
            <td>'.$row['date_order'].'</td>
            <td>'.$row['name_product'].'</td>
            <td>'.$row['sum'].' руб.</td>
            <td>'.$row['status'].'</td>
            <td>'.$edit.'</td>';
        }
        ?>
    </table>
</div>