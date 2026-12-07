<?php defined('BYPSHOP') or die('Access denied');

/* ===Получение количества необработанных заказов=== */
function count_new_orders(){
    $query = "SELECT COUNT(*) AS count FROM orders WHERE status = '0'";
    $res = mysql_query($query);
    $row = mysql_fetch_assoc($res);
    return $row['count'];
}
/* ===Получение количества необработанных заказов=== */

/* ===Получение заказов=== */
function orders($status, $start_pos, $perpage){
    $query = "SELECT orders.order_id, orders.date, orders.status, customers.name
                FROM orders
                LEFT JOIN customers
                    ON customers.customer_id = orders.customer_id".$status." 
                LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    $orders = array();
    while($row = mysql_fetch_assoc($res)){
        $orders[] = $row;
    }
    return $orders;
}
/* ===Получение заказов=== */

/* ===Количество заказов=== */
function count_orders($status){
    $query = "SELECT COUNT(order_id) FROM orders".$status;
    $res = mysql_query($query);
    
    $count_orders = mysql_fetch_row($res);
    return $count_orders[0];
}
/* ===Количество заказов=== */

/* ===Просмотр заказа=== */
function show_order($order_id){
    // zakaz_tovar: name, price, quantity
    // orders: date, prim
    // customers: name, email, phone, address
    // dostavka: name
    $query = "SELECT zakaz_tovar.name, zakaz_tovar.price, zakaz_tovar.quantity,
                orders.date, orders.prim, orders.status, orders.dostavka_id,
                customers.name AS customer, customers.email
              FROM zakaz_tovar
            LEFT JOIN orders
                ON zakaz_tovar.orders_id = orders.order_id
            LEFT JOIN customers
                ON customers.customer_id = orders.customer_id

                    WHERE zakaz_tovar.orders_id = $order_id";
    $res = mysql_query($query);
    $show_order = array();
    while($row = mysql_fetch_assoc($res)){
        $show_order[] = $row;
    }
    return $show_order;
}
/* ===Просмотр заказа=== */

/* ===Подтверждение заказа=== */
function confirm_order($order_id){
    $query = "UPDATE orders SET status = '1' WHERE order_id = $order_id";
    $res = mysql_query($query);

        return true;

}
/* ===Подтверждение заказа=== */

?>