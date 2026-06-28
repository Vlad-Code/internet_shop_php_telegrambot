<?php
require_once __DIR__ . "/vendor/autoload.php";

use app\models\Products;

$products = Products::all();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заголовок страницы</title>
    <link rel="stylesheet" href="/shop.local/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
</head>
<body>
    <header>
        <h1>Магазин книг</h1>
    </header>
    <section>
        <div class="container">
            <div class="products">
               <?php foreach($products as $product){ ?>
                     <div class="product">
                        <div class="image">
                            <img src="<?= $product['image']?>" alt="">
                        </div>

                        <div class="title"><?=$product['name']?></div>
                        <div class="price"><?=$product['price']?>руб.</div>
                        <form action="" class="product-form">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="submit" value="Купить" class="btn">
                        </form>
                     </div>
               <?php } ?>
            </div>
        </div>
    </section>
    <footer>
       <p>Все права защищены</p>
    </footer>
    
        <div id="order" style="display: none;">
           <h2>Ваш заказ</h2>
           <div class="title"></div>
           <form action="" class="order-form">
            <div class="form-control count">
                Количество
               <input type="number" name="product_count" value="1" min="1">
            </div>
            <div class="form-control phone">
                Телефон
                <input type="text" name="phone" value="">
            </div>
            <input type="hidden" name="product_id" value="">
            <input type="submit" value="Заказать" class="btn">
           </form>
        </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
    <script src="/shop.local/js/script.js"></script>
</body>
</html>
