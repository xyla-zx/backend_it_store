<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการคลังสินค้า IT Store</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php
    include 'connect.php';
    
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = $conn->query($sql);
    
    $total_value = 0;
    $low_stock_count = 0;
    $total_items = 0;
    
    if ($result && $result->num_rows > 0) {
        $result->data_seek(0);
        while($row = $result->fetch_assoc()) {
            $total_value += $row['p_price'] * $row['p_qty'];
            if ($row['p_qty'] < 5) {
                $low_stock_count++;
            }
            $total_items += $row['p_qty'];
        }
    }
    
    if(isset($_GET['msg'])) {
        $msg_type = $_GET['type'] ?? 'success';
        $msg = htmlspecialchars($_GET['msg']);
    }
    ?>
    
    <div class="container">
        <header class="header">
            <div class="header-content">
                <div class="logo-section">
                    <div class="logo-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <h1>IT Store Inventory</h1>
                        <p class="subtitle">ระบบจัดการคลังสินค้า</p>
                    </div>
                </div>
                <a href="add_product.php" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    เพิ่มสินค้าใหม่
                </a>
            </div>
        </header>

        <?php if(isset($msg)): ?>
        <div class="alert alert-<?php echo $msg_type; ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <?php if($msg_type == 'success'): ?>
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <?php else: ?>
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                <path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <?php endif; ?>
            </svg>
            <span><?php echo $msg; ?></span>
        </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-blue">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" stroke="currentColor" stroke-width="2"/>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="12" y1="22.08" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <p class="stat-label">จำนวนสินค้าทั้งหมด</p>
                    <h3 class="stat-value"><?php echo number_format($total_items); ?> ชิ้น</h3>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-green">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="12" y1="1" x2="12" y2="23" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <p class="stat-label">มูลค่าสต็อกรวม</p>
                    <h3 class="stat-value">฿<?php echo number_format($total_value, 2); ?></h3>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-red">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="12" y1="9" x2="12" y2="13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <line x1="12" y1="17" x2="12.01" y2="17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <p class="stat-label">สินค้าใกล้หมด</p>
                    <h3 class="stat-value"><?php echo $low_stock_count; ?> รายการ</h3>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>รายการสินค้าทั้งหมด</h2>
                <p class="card-subtitle">จัดการและติดตามสต็อกสินค้าของคุณ</p>
            </div>
            
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>รหัส</th>
                                <th>ชื่อสินค้า</th>
                                <th class="text-right">ราคา/ชิ้น</th>
                                <th class="text-center">จำนวนคงเหลือ</th>
                                <th class="text-right">มูลค่ารวม</th>
                                <th class="text-center">สถานะ</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result->data_seek(0);
                            while($row = $result->fetch_assoc()):
                                $total_price = $row['p_price'] * $row['p_qty'];
                                $is_low_stock = $row['p_qty'] < 5;
                            ?>
                            <tr class="<?php echo $is_low_stock ? 'low-stock' : ''; ?>">
                                <td><span class="badge badge-id">#<?php echo $row['id']; ?></span></td>
                                <td>
                                    <div class="product-name">
                                        <?php echo htmlspecialchars($row['p_name']); ?>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <span class="price">฿<?php echo number_format($row['p_price'], 2); ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="quantity"><?php echo $row['p_qty']; ?></span>
                                </td>
                                <td class="text-right">
                                    <span class="total-price">฿<?php echo number_format($total_price, 2); ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ($is_low_stock): ?>
                                    <span class="badge badge-warning">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        ใกล้หมด
                                    </span>
                                    <?php else: ?>
                                    <span class="badge badge-success">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke="currentColor" stroke-width="2"/>
                                            <path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        ปกติ
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="reduce_stock.php?id=<?php echo $row['id']; ?>" 
                                           class="btn-icon btn-icon-warning" 
                                           title="ลดสต็อก"
                                           onclick="return confirm('ต้องการลดสต็อกสินค้า 1 ชิ้น?');">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                                <line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </a>
                                        <a href="edit.php?id=<?php echo $row['id']; ?>" 
                                           class="btn-icon btn-icon-primary" 
                                           title="แก้ไข">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                        <a href="delete.php?id=<?php echo $row['id']; ?>" 
                                           class="btn-icon btn-icon-danger" 
                                           title="ลบ"
                                           onclick="return confirm('ต้องการลบสินค้านี้ออกจากระบบ?');">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                                <polyline points="3 6 5 6 21 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <h3>ยังไม่มีสินค้าในระบบ</h3>
                    <p>เริ่มต้นด้วยการเพิ่มสินค้าแรกของคุณ</p>
                    <a href="add_product.php" class="btn btn-primary">เพิ่มสินค้าใหม่</a>
                </div>
            <?php endif; ?>
        </div>

        <footer class="footer">
            <p>IT Store Inventory Management System &copy; 2026</p>
        </footer>
    </div>

    <?php $conn->close(); ?>
</body>
</html>
