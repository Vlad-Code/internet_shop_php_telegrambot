<?php

namespace app\components;

use app\models\Orders;
use app\components\Telegram;

class Bot
{
    public static function processMessage($message)
    {
       if (preg_match('~^/([a-z]+)(?:[\s_]+(.+))?$~', $message['text'], $matches)) {
         $command = $matches[1];
         if (isset($matches[2])) {
            $params = preg_split('~[\s_]+~',$matches[2]);
         } else {
            $params = [];
         }
         switch ($command) {
            case 'order':
               if (!$params) {
                  Telegram::sendMessage('Необходимо указать ID заказа');
                  return;
               }
               $order = Orders::one($params[0]);
               if (!$order) {
                  Telegram::sendMessage('Заказ с таким ID не существует');
                  return;
               }
               $message = 'Заказ: #' . $order['id'] . PHP_EOL . 'Товар: #' . $order['product_id'] . ' ' . $order['product_name'] . PHP_EOL . 
               'Количество: ' . $order['product_count'] . PHP_EOL . 'Цена: ' . $order['product_price'] . PHP_EOL . 'Сумма: ' . 
                ($order['product_count' ] * $order['product_price'] . PHP_EOL . 'Телефон клиента: ' . $order['phone']) . PHP_EOL .
                'Создан: ' . $order['created_at'] . PHP_EOL . 'Изменен: ' . $order['modified_at'];

                $keyboard = Bot::getOrderKeyboard($order['id'], $order['status']);
                Telegram::sendMessage($message, $keyboard);
               break;
            case 'orders':
               $where = [];
               $where_params = [];
               if (in_array('new', $params)) {
                  $where[] = 'status = 0';
               } elseif (in_array('done', $params)) {
                  $where[] = 'status = 1';
               }
               if (in_array('today', $params)) {
                  $where[] = 'created_at >= :date';
                  $where_params['date'] = date('Y-m-d');
               } elseif (in_array('week', $params)) {
                  $where[] = 'created_at >= :date';
                  $where_params['date'] = date('Y-m-d', strtotime('-7 day'));
               } elseif (in_array('month', $params)) {
                  $where[] = 'created_at >= :date';
                  $where_params['date'] = date('Y-m-d', strtotime('-1 month'));
               }
               foreach ($params as $param) {
                  if (is_numeric($param)) {
                     $where[] = 'product_id = :product_id';
                     $where_params['product_id'] = $param;
                  }
               }
               $orders = Orders::all($where, $where_params);
               $orders = array_reverse($orders);
               $message = '';
               foreach ($orders as $order) {
                  $message .= 'Заказ: #' . $order['id'] . PHP_EOL . 'Сумма: ' . 
                  ($order['product_count' ] * $order['product_price']) . PHP_EOL .
                  'Создан: ' . $order['created_at'] . PHP_EOL . '/order_' . $order['id'] . PHP_EOL . PHP_EOL;
               }
               Telegram::sendMessage($message);
               break;
         }
       }
    }

    public static function processCallback($callback_query)
    {
       $message_id = $callback_query['message']['message_id'];
       $data = json_decode($callback_query['data'], true);

       Telegram::answerCallbackQuery($callback_query['id']);

       if (!isset(($message_id), $data['command'])) {
           exit;
       } 

       switch ($data['command']) {
          case 'toggle_order_status': 
            $status = Orders::toggleStatus($data['id']);
            $keyboard = static::getOrderKeyboard($data['id'], $status);
            Telegram::editMessageKeyboard($message_id, $keyboard);
            break;
          case 'delete_order':
             $message = 'Удалить заказ # ' . $data['id'] . '?';
             $keyboard = static::getDeleteKeyboard($data['id']);
             Telegram::sendMessage($message, $keyboard);
             break;
          case 'delete_order_cancel':
            Telegram::deleteMessage($message_id);
            break;
          case 'delete_order_confirm':
            Orders::delete($data['id']);
            Telegram::deleteMessage($message_id);
            $message = 'Заказ # ' . $data['id'] . ' удален';
            Telegram::sendMessage($message);
       }
    }

    public static function getOrderKeyboard($order_id, $status)
    {
         $status_str = $status ? 'Выполнен' : 'Новый';
         $keyboard = [
            [
                 ['text' => $status_str, 'callback_data' => json_encode(['command' => 'toggle_order_status', 'id' => $order_id])],
                 ['text' => 'Удалить', 'callback_data' => json_encode(['command' => 'delete_order', 'id' => $order_id])],
            ]
         ];

         return $keyboard;
    }

    private static function getDeleteKeyboard($order_id)
    {
      $keyboard = [
         [
                 ['text' => 'Да', 'callback_data' => json_encode(['command' => 'delete_order_confirm', 'id' => $order_id])],
                 ['text' => 'Отмена', 'callback_data' => json_encode(['command' => 'delete_order_cancel'])],
         ]
      ];
      return $keyboard;
    }
}


