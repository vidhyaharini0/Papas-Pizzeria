<?php

include 'components/connect.php';
include 'components/stripe.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   header('location:login.php');
   exit;
}

// Stripe sends the customer back here after paying. We do not trust the URL alone:
// we ask Stripe whether this session was really paid, and for the right amount.
$order_id = (int)($_GET['order_id'] ?? 0);
$session_id = $_GET['session_id'] ?? '';
$paid = false;

$select_order = $conn->prepare("SELECT * FROM `orders` WHERE id = ? AND user_id = ? AND stripe_session_id = ?");
$select_order->execute([$order_id, $user_id, $session_id]);
$order = $select_order->fetch(PDO::FETCH_ASSOC);

if($order){
   if($order['payment_status'] == 'completed'){
      $paid = true;
   }else{
      $session = stripe_request('GET', '/v1/checkout/sessions/' . rawurlencode($session_id));
      if(($session['payment_status'] ?? '') === 'paid'
         && ($session['currency'] ?? '') === 'eur'
         && (int)($session['amount_total'] ?? -1) === (int)$order['total_price'] * 100){

         $mark_paid = $conn->prepare("UPDATE `orders` SET payment_status = 'completed' WHERE id = ?");
         $mark_paid->execute([$order_id]);
         $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
         $delete_cart->execute([$user_id]);
         $paid = true;
      }
   }
}

if($paid){
   $message[] = 'Payment received. Thank you for your order!';
}else{
   $message[] = 'We could not confirm this payment.';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Payment | Papa's Pizzeria</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">

</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="checkout">

   <h1 class="title"><?= $paid ? 'Thank you!' : 'Payment not confirmed'; ?></h1>

   <form action="orders.php" method="get">
      <div class="cart-items">
         <?php if($paid){ ?>
         <h3>Order #<?= (int)$order['id']; ?></h3>
         <p><span class="name">Items</span><span class="price"><?= htmlspecialchars($order['total_products']); ?></span></p>
         <p class="grand-total"><span class="name" style="color: var(--black);">Paid :</span><span class="price">€<?= $order['total_price']; ?></span></p>
         <?php }else{ ?>
         <p class="empty">Your cart has not been emptied. You can try again from the checkout page.</p>
         <?php } ?>
      </div>
      <input type="submit" value="View my orders" class="btn" style="width:100%; background-color:var(--red); color:var(--white);">
   </form>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
