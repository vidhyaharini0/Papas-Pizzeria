<?php

include 'components/connect.php';
include 'components/stripe.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:login.php');
   exit;
};

// The customer left the Stripe page without paying: remove that unpaid order, keep the cart.
if(isset($_GET['cancelled'])){
   $cancelled_id = (int)$_GET['cancelled'];
   $drop = $conn->prepare("DELETE FROM `orders` WHERE id = ? AND user_id = ? AND payment_status = 'pending' AND stripe_session_id IS NOT NULL");
   $drop->execute([$cancelled_id, $user_id]);
   $message[] = 'Payment cancelled. Your cart is still here.';
}

// Everything below is read from the database. Nothing about the customer, the items or the
// total is taken from the form, so it cannot be changed from the browser.
$select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
$select_profile->execute([$user_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

$select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
$select_cart->execute([$user_id]);
$cart_rows = $select_cart->fetchAll(PDO::FETCH_ASSOC);

$grand_total = 0;
$total_products = '';
foreach($cart_rows as $row){
   $total_products .= $row['name'].' ('.$row['price'].' x '.$row['quantity'].') - ';
   $grand_total += ($row['price'] * $row['quantity']);
}

if(isset($_POST['submit'])){

   $method = $_POST['method'] ?? '';
   $allowed_methods = ['cash on delivery'];
   if(stripe_enabled()){ $allowed_methods[] = 'credit card'; }

   if(count($cart_rows) == 0){
      $message[] = 'Your Cart is Empty';
   }elseif($fetch_profile['address'] == ''){
      $message[] = 'Please add your Address!';
   }elseif(!in_array($method, $allowed_methods, true)){
      $message[] = 'Please choose a payment method!';
   }else{

      $insert_order = $conn->prepare("INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price) VALUES(?,?,?,?,?,?,?,?)");
      $insert_order->execute([$user_id, $fetch_profile['name'], $fetch_profile['number'], $fetch_profile['email'], $method, $fetch_profile['address'], $total_products, $grand_total]);
      $order_id = (int)$conn->lastInsertId();

      if($method == 'cash on delivery'){

         $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
         $delete_cart->execute([$user_id]);
         $message[] = 'Order placed successfully!';
         $cart_rows = [];
         $grand_total = 0;

      }else{

         // Card payment: the customer pays on Stripe's own page. We never see card numbers.
         $line_items = [];
         foreach($cart_rows as $row){
            $line_items[] = [
               'quantity' => (int)$row['quantity'],
               'price_data' => [
                  'currency' => 'eur',
                  'unit_amount' => (int)$row['price'] * 100,
                  'product_data' => ['name' => $row['name']],
               ],
            ];
         }
         $base = app_base_url();
         $session = stripe_request('POST', '/v1/checkout/sessions', [
            'mode' => 'payment',
            'line_items' => $line_items,
            'customer_email' => $fetch_profile['email'],
            'client_reference_id' => $order_id,
            'success_url' => $base.'/checkout_success.php?order_id='.$order_id.'&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $base.'/checkout.php?cancelled='.$order_id,
         ]);

         if(isset($session['id']) && isset($session['url'])){
            $save = $conn->prepare("UPDATE `orders` SET stripe_session_id = ? WHERE id = ?");
            $save->execute([$session['id'], $order_id]);
            header('location:'.$session['url']);
            exit;
         }else{
            $drop = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
            $drop->execute([$order_id]);
            $reason = $session['error']['message'] ?? 'unknown reason';
            error_log('Stripe checkout failed: ' . $reason);
            $message[] = 'The payment page could not be opened: ' . htmlspecialchars($reason);
         }
      }
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout | Papa's Pizzeria</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">

</head>
<body>
   
<!-- header section starts  -->
<?php include 'components/user_header.php'; ?>
<!-- header section ends -->

<section class="checkout">

   <h1 class="title">Order Summary</h1>

<form action="" method="post">

   <div class="cart-items">
      <h3>Cart Items</h3>
      <?php
         if(count($cart_rows) > 0){
            foreach($cart_rows as $fetch_cart){
      ?>
      <p><span class="name"><?= htmlspecialchars($fetch_cart['name']); ?></span><span class="price">€<?= $fetch_cart['price']; ?> x <?= $fetch_cart['quantity']; ?></span></p>
      <?php
            }
         }else{
            echo '<p class="empty">Your cart is empty!</p>';
         }
      ?>
      <p class="grand-total"><span class="name" style="color: var(--black);">Grand Total :</span><span class="price">€<?= $grand_total; ?></span></p>
      <a href="cart.php" class="btn">View Cart</a>
   </div>

   <div class="user-info">
      <h3>Your Info</h3>
      <p><i class="fas fa-user"></i><span><?= $fetch_profile['name'] ?></span></p>
      <p><i class="fas fa-phone"></i><span><?= $fetch_profile['number'] ?></span></p>
      <p><i class="fas fa-envelope"></i><span><?= $fetch_profile['email'] ?></span></p>
      <a href="update_profile.php" class="btn">Update Info</a>
      <h3>Delivery Address</h3>
      <p><i class="fas fa-map-marker-alt"></i><span><?php if($fetch_profile['address'] == ''){echo 'Please enter your Address';}else{echo $fetch_profile['address'];} ?></span></p>
      <a href="update_profile.php" class="btn">Update Address</a>
      <select name="method" class="box" required>
         <option value="" disabled selected>Select Payment Method --</option>
         <option value="cash on delivery">Cash On Delivery</option>
         <?php if(stripe_enabled()){ ?>
         <option value="credit card">Credit Card (secure payment by Stripe)</option>
         <?php } ?>
      </select>
      <input type="submit" value="Place Order" class="btn <?php if($fetch_profile['address'] == ''){echo 'Disabled';} ?>" style="width:100%; background-color:var(--red); color:var(--white);" name="submit">
   </div>

</form>
   
</section>

<!-- footer section starts  -->
<?php include 'components/footer.php'; ?>
<!-- footer section ends -->

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>