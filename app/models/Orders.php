<?php
namespace app\models;

use app\components\Database;
use PDOException;

class Orders
{
  public static function add($data) 
  {
     try{ $pdo = Database::connect();
     $stmt = $pdo->prepare("insert into orders 
     (product_id, 
     product_name, 
     product_price, 
     product_count,
     created_at,
     phone) 
     values (
        :product_id,
        :product_name,
        :product_price,
        :product_count,
        :created_at,
        :phone
     )");
     $stmt->execute($data);
     return $pdo->lastInsertId();
     } catch (PDOException $e) {
         echo "Ошибка добавления заказа: " . $e->getMessage();

     }
     
  }

  public static function toggleStatus($id)
  {
     $pdo = Database::connect();
     $stmt = $pdo->prepare("select status from orders where id = :id");
     $stmt->execute(['id' => $id]);
     $row = $stmt->fetch();

     if ($row) {
        $status = $row['status'] ? 0 : 1;

        $stmt = $pdo->prepare("update orders set status = :status, modified_at = :modified_at where id = :id");

        $stmt->execute(['id' => $id, 'status' => $status, 'modified_at' => date('Y-m-d H:i:s')]);

        return $status;
     }
  }

  public static function delete($order_id) 
  {
     $pdo = Database::connect();
     $stmt = $pdo->prepare("delete from orders where id = :id");
     $stmt->execute(['id' => $order_id]);
  }

  public static function one($id) {
    $pdo = Database::connect();
    $stmt = $pdo->prepare('select * from orders where id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
  }

  public static function all($where = null, $params = null)
  {
     $pdo = Database::connect();
     $sql_where = '';
     if ($where) {
        $sql_where = 'WHERE ' . implode(' AND ', $where);
     }
     $stmt = $pdo->prepare(('select * from orders ' . $sql_where . ' order by created_at desc limit 10'));
     $stmt->execute($params);
     return $stmt->fetchAll();
  }
}