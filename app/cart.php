<?php
session_start();
error_reporting(0);
include("includes/dbconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory | Anaheim Electronics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-neon: #00f2ff;
            --bg-dark: #050a0f;
            --glass-card: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            background-color: var(--bg-dark) !important;
            background-image: radial-gradient(circle at 50% 0%, #102a43 0%, #050a0f 70%) !important;
            color: #e0e0e0 !important;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding: 40px 0;
        }

        h2 {
            font-family: 'Syncopate', sans-serif;
            color: var(--primary-neon);
            letter-spacing: 4px;
            text-transform: uppercase;
            text-shadow: 0 0 15px rgba(0, 242, 255, 0.4);
            margin-bottom: 40px;
        }

        /* แก้ไขปัญหาตารางขาว: บังคับให้พื้นหลังโปร่งแสง */
        .table-container {
            background: var(--glass-card) !important;
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            padding: 20px;
            margin-bottom: 30px;
        }

        .table {
            --bs-table-bg: transparent !important; /* ปิดสีพื้นหลัง Bootstrap */
            --bs-table-color: #fff !important;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table thead th {
            background: rgba(0, 242, 255, 0.05) !important;
            color: var(--primary-neon) !important;
            font-family: 'Syncopate', sans-serif;
            font-size: 0.7rem;
            letter-spacing: 1px;
            border: none !important;
            padding: 15px;
            text-transform: uppercase;
        }

        .table tbody td {
            background: rgba(255, 255, 255, 0.02) !important;
            border: none !important;
            border-top: 1px solid var(--glass-border) !important;
            border-bottom: 1px solid var(--glass-border) !important;
            padding: 20px 15px;
            vertical-align: middle;
        }

        /* ลบเส้นขอบข้างต้นของ Bootstrap */
        .table-bordered > :not(caption) > * > * {
            border-width: 0 !important;
        }

        .checkout-card {
            background: var(--glass-card) !important;
            border: 1px solid var(--primary-neon) !important;
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 30px rgba(0, 242, 255, 0.1);
        }

        .total-label { font-family: 'Syncopate', sans-serif; font-size: 0.8rem; color: #888; }
        .total-amount { font-family: 'Syncopate', sans-serif; font-size: 1.6rem; color: var(--primary-neon); }

        .btn-deploy {
            background: var(--primary-neon) !important;
            color: #000 !important;
            font-family: 'Syncopate', sans-serif;
            font-weight: 700;
            border: none;
            padding: 15px;
            border-radius: 10px;
            letter-spacing: 2px;
            transition: 0.3s;
            text-transform: uppercase;
        }

        .btn-deploy:hover {
            box-shadow: 0 0 25px rgba(0, 242, 255, 0.6);
            transform: translateY(-2px);
        }

        .btn-recall {
            background: rgba(255, 77, 77, 0.1);
            border: 1px solid #ff4d4d;
            color: #ff4d4d;
            padding: 5px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.75rem;
            transition: 0.3s;
        }

        .btn-recall:hover {
            background: #ff4d4d;
            color: #fff;
        }

        .form-control {
            background: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid var(--glass-border) !important;
            color: #fff !important;
            border-radius: 10px;
        }

        .btn-back {
            color: var(--primary-neon);
            text-decoration: none;
            font-family: 'Syncopate', sans-serif;
            font-size: 0.7rem;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2>Shipment Inventory</h2>
        <a href="index.php" class="btn-back">← RETURN TO FORGE</a>
    </div>

    <form action="save_order.php" method="post">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th style="border-radius: 10px 0 0 10px;">Product Name</th>
                        <th class="text-center">Price</th>
                        <th class="text-center">Qty</th>
                        <th class="text-center">Total</th>
                        <th class="text-center" style="border-radius: 0 10px 10px 0;">Recall</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $total_price = 0;
                if(!empty($_SESSION['cart'])) {
                    foreach($_SESSION['cart'] as $p_id => $qty) {
                        $sql = "SELECT * FROM tblproduct WHERE ID = :pid";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':pid', $p_id, PDO::PARAM_INT);
                        $query->execute();
                        $row = $query->fetch(PDO::FETCH_OBJ);

                        if($row) {
                            $sum_price = $row->Pro_Price * $qty;
                            $total_price += $sum_price;
                ?>
                    <tr>
                        <td>
                            <div class="fw-bold" style="color: #fff;"><?php echo $row->Pro_Name; ?></div>
                            <small style="color: #555;">SPEC-ID: <?php echo $row->ID; ?></small>
                        </td>
                        <td class="text-center">฿<?php echo number_format($row->Pro_Price, 0); ?></td>
                        <td class="text-center"><?php echo $qty; ?></td>
                        <td class="text-center" style="color: var(--primary-neon);">฿<?php echo number_format($sum_price, 0); ?></td>
                        <td class="text-center">
                            <a href="remove_cart.php?id=<?php echo $p_id; ?>" class="btn-recall">RECALL</a>
                        </td>
                    </tr>
                <?php 
                        }
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center py-5' style='color: #444;'>NO CARGO DETECTED IN SHIPMENT BAY</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <?php if(!empty($_SESSION['cart'])): ?>
        <div class="row mt-5 justify-content-end">
            <div class="col-md-5">
                <div class="checkout-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="total-label">Total Resources:</span>
                        <span class="total-amount">฿<?php echo number_format($total_price, 0); ?></span>
                    </div>
                    
                    <div class="mb-4">
                        <label class="total-label mb-2 d-block">Deployment Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Enter coordinates..." required></textarea>
                    </div>

                    <?php if(!isset($_SESSION['id'])): ?>
                        <div class="p-3 text-center" style="background: rgba(255,255,255,0.05); border-radius: 10px;">
                            <small class="text-secondary d-block mb-2">PILOT AUTHORIZATION REQUIRED</small>
                            <a href="login.php" class="btn-back">LOGIN TO PROCEED</a>
                        </div>
                    <?php else: ?>
                        <button type="submit" class="btn btn-deploy w-100">Confirm Order</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </form>
</div>

</body>
</html>