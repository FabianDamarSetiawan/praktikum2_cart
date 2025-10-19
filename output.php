<?php

// =======================================================
// BAGIAN LOGIKA PHP UNTUK MENGAMBIL DATA DARI FORMULIR
// =======================================================

// Ambil data yang dikirim dari formulir (cart.html)
$subtotal = (float) ($_POST['item_subtotal'] ?? 20.00);
$shipping_cost = (float) ($_POST['item_shipping'] ?? 2.20);
$taxes = (float) ($_POST['item_taxes'] ?? 1.40);

// Data yang tidak dikirim melalui form (dibuat statis)
$order_id = "131217312";
$customer_name = htmlspecialchars($_POST['customer_name'] ?? "Pelanggan"); // Diambil dari form atau default

$shipping_address = [
    "name" => "Kenny Bostick",
    "street" => "12, Waldo Point Road",
    "city" => "Mishouken",
    "state" => "NY",
    "zip" => "11200",
    "country" => "United States"
];

$billing_address = $shipping_address; 
$shipping_method = "UPS Ground (Estimated ship time of 3-6 days)";
$payment_method_last4 = "3217";

// Perhitungan Total
$total = $subtotal + $shipping_cost + $taxes; 

// =======================================================
// MULAI OUTPUT HTML
// =======================================================
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed: <?php echo $order_id; ?></title>
</head>
<body style="margin: 0; font-family: Arial, sans-serif; background-color: #f9f9f9; color: #333;">

    <div style="max-width: 1100px; margin: 20px auto; background-color: #ffffff; border: 1px solid #ddd;">

        <header style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
            <div style="font-weight: bold; font-size: 20px;">Site Name</div>
            <nav>
                <a href="#" style="margin-left: 15px; text-decoration: none; color: #007bff;">Category 1</a>
                <a href="#" style="margin-left: 15px; text-decoration: none; color: #007bff;">Category 2</a>
                <a href="#" style="margin-left: 15px; text-decoration: none; color: #007bff;">Category 3</a>
            </nav>
            <div>
                <a href="#" style="text-decoration: none; color: #333; font-weight: bold;">🛒 Cart (1)</a>
            </div>
        </header>

        <main style="padding: 30px; display: flex; gap: 30px;">

            <div style="flex: 2; border-right: 1px solid #eee; padding-right: 30px;">
                
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="width: 40px; height: 40px; background-color: #28a745; color: white; border-radius: 50%; font-size: 24px; text-align: center; line-height: 40px;">
                        &#10003;
                    </div>
                    <div>
                        <div style="font-size: 14px; color: #777;">Order **<?php echo $order_id; ?>**</div>
                        <h1 style="margin: 0; font-size: 28px; font-weight: 500;">Thank you, **<?php echo $customer_name; ?>**!</h1>
                    </div>
                </div>

                <div style="border: 1px solid #ccc; padding: 20px; border-radius: 5px; margin-bottom: 25px;">
                    <h2 style="margin-top: 0; font-size: 18px;">Your order is confirmed.</h2>
                    <p style="font-size: 14px; line-height: 1.5; color: #555;">
                        We've accepted your order and we're getting it ready.
                    </p>
                </div>

                <h2 style="font-size: 20px;">Customer Information</h2>

                <div style="display: flex; gap: 30px; font-size: 14px; line-height: 1.6;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 16px; margin-bottom: 5px;">Shipping Address</h3>
                        <p style="margin: 0;">
                            **<?php echo $shipping_address['name']; ?>**<br>
                            <?php echo $shipping_address['street']; ?><br>
                            <?php echo $shipping_address['city']; ?>, <?php echo $shipping_address['state']; ?> <?php echo $shipping_address['zip']; ?><br>
                            <a href="#" style="color: #007bff;"><?php echo $shipping_address['country']; ?></a>
                        </p>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-size: 16px; margin-bottom: 5px;">Billing Address</h3>
                        <p style="margin: 0;">
                            **<?php echo $billing_address['name']; ?>**<br>
                            <?php echo $billing_address['street']; ?><br>
                            <?php echo $billing_address['city']; ?>, <?php echo $billing_address['state']; ?> <?php echo $billing_address['zip']; ?><br>
                            <a href="#" style="color: #007bff;"><?php echo $billing_address['country']; ?></a>
                        </p>
                    </div>
                </div>

                <div style="display: flex; gap: 30px; font-size: 14px; line-height: 1.6; margin-top: 25px;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 16px; margin-bottom: 5px;">Shipping Method</h3>
                        <p style="margin: 0;">**<?php echo $shipping_method; ?>**</p>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-size: 16px; margin-bottom: 5px;">Payment Method</h3>
                        <p style="margin: 0;">
                            💳 Ending in **<?php echo $payment_method_last4; ?>** — <span style="font-weight: bold;">$<?php echo number_format($total, 2); ?></span>
                        </p>
                    </div>
                </div>
                
                <hr style="margin-top: 30px; border: 0; border-top: 1px solid #eee;">
                
                <h3 style="font-size: 18px; margin-top: 20px;">Items Ordered</h3>
                <div style="display: flex; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                    <div style="width: 80px; height: 80px; border: 1px solid #ccc; background-color: #f0f0f0; text-align: center; line-height: 80px; color: #999; flex-shrink: 0;">
                        [Image]
                    </div>
                        
                    <div style="margin-left: 15px; flex-grow: 1;">
                        <div style="font-weight: bold;">T-Shirt</div>
                        <div style="font-size: 14px; color: #777;">Size: Small | Qty: 1</div>
                    </div>
                    <div style="font-weight: bold; font-size: 16px;">$<?php echo number_format($subtotal, 2); ?></div>
                </div>
            </div>

            <div style="flex: 1; border: 1px solid #ccc; padding: 20px; height: fit-content; background-color: #f9f9f9;">
                <h2 style="margin-top: 0; font-size: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Summary (1 item)</h2>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px;">
                    <span>Subtotal</span>
                    <span style="font-weight: bold;">$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px;">
                    <span>Shipping</span>
                    <span style="font-weight: bold;">$<?php echo number_format($shipping_cost, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 14px;">
                    <span>Est. Taxes</span>
                    <span style="font-weight: bold;">$<?php echo number_format($taxes, 2); ?></span>
                </div>

                <div style="display: flex; margin-bottom: 20px; border-top: 1px solid #ddd; border-bottom: 1px solid #ddd; padding: 20px 0;">
                    <input type="text" placeholder="Gift card or discount code" style="flex: 1; padding: 8px; border: 1px solid #ccc; border-right: none;">
                    <button style="padding: 8px 12px; background-color: #ddd; color: #555; border: 1px solid #ccc; cursor: pointer;">Apply</button>
                </div>


                <div style="display: flex; justify-content: space-between; border-top: 1px solid #ccc; padding-top: 15px; font-size: 18px; font-weight: bold;">
                    <span>Total</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
            </div>

        </main>

        <footer style="padding: 20px; border-top: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; font-size: 14px; background-color: #f9f9f9;">
            <div>
                <a href="#" style="margin-right: 15px; text-decoration: none; color: #007bff;">Category X</a>
                <a href="#" style="margin-right: 15px; text-decoration: none; color: #007bff;">Category Y</a>
                <a href="#" style="margin-right: 15px; text-decoration: none; color: #007bff;">Category Z</a>
            </div>
            <div>
                <span style="margin-right: 10px;">Stay In Touch! Join our Newsletter:</span>
                <input type="email" placeholder="Enter Email" style="padding: 5px; border: 1px solid #ccc;">
                <button style="padding: 5px 10px; background-color: #555; color: white; border: none; cursor: pointer;">Subscribe</button>
            </div>
        </footer>

    </div>

</body>
</html>