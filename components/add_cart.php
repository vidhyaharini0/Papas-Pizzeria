<?php

if(isset($_POST['add_to_cart'])){

   if($user_id == ''){
      header('location:login.php');
      exit;
   }else{

      // Only the product id and quantity are taken from the form.
      // Name, price and image always come from the products table.
      $pid = (int)$_POST['pid'];
      $qty = (int)$_POST['qty'];
      if($qty < 1){ $qty = 1; }
      if($qty > 99){ $qty = 99; }

      $select_product = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
      $select_product->execute([$pid]);
      $product = $select_product->fetch(PDO::FETCH_ASSOC);

      if(!$product){
         $message[] = 'Product not found!';
      }else{
         $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE pid = ? AND user_id = ?");
         $check_cart_numbers->execute([$pid, $user_id]);

         if($check_cart_numbers->rowCount() > 0){
            $message[] = 'Already added to Cart!';
         }else{
            $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
            $insert_cart->execute([$user_id, $pid, $product['name'], $product['price'], $qty, $product['image']]);
            $message[] = 'Added to Cart!';
         }
      }

   }

}

?>