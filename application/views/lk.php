<div class="container">
    <h2 class="text-center mt-3 mb-3">Добро пожаловать в личный кабинет, <?php echo $this->session->userdata('first_name');?>!</h2>
    <table class="table">
        <tr>
            <th>№</th>
            <th>Дата заказа</th>
            <th>Название продукта</th>
            <th>Сумма</th>
            <th>Статус</th>
        </tr>
        <?php
        foreach($orders as $row){
            echo '<tr><td>'.$row['id_order'].'</td>
            <td>'.$row['date_order'].'</td>
            <td>'.$row['name_product'].'</td>
            <td>'.$row['sum'].' руб.</td>
            <td>'.$row['status'].'</td>';
        }
        ?>
    </table>
    <a href="client/password" class="btn btn-primary">Изменить пароль</a>
    <a href="client/email" class="btn btn-primary">Изменить E-mail</a>
</div>