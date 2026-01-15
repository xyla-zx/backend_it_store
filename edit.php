<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขสินค้า - IT Store Inventory</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php
    include 'connect.php';
    
    $error = '';
    $product = null;
    
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header("Location: index.php?msg=ไม่พบรหัสสินค้า&type=error");
        exit();
    }
    
    $id = intval($_GET['id']);
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $p_name = mysqli_real_escape_string($conn, trim($_POST['p_name']));
        $p_price = floatval($_POST['p_price']);
        $p_qty = intval($_POST['p_qty']);
        
        if (empty($p_name)) {
            $error = "กรุณากรอกชื่อสินค้า";
        } elseif ($p_price < 0) {
            $error = "ราคาสินค้าต้องไม่ติดลบ";
        } elseif ($p_qty < 0) {
            $error = "จำนวนสินค้าต้องไม่ติดลบ";
        } else {
            $sql = "UPDATE products SET p_name=?, p_price=?, p_qty=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sdii", $p_name, $p_price, $p_qty, $id);
            
            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                header("Location: index.php?msg=แก้ไขข้อมูลสำเร็จ&type=success");
                exit();
            } else {
                $error = "เกิดข้อผิดพลาด: " . $conn->error;
            }
        }
    }
    
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        $stmt->close();
        $conn->close();
        header("Location: index.php?msg=ไม่พบสินค้านี้ในระบบ&type=error");
        exit();
    }
    $stmt->close();
    ?>
    
    <div class="container">
        <div class="card" style="max-width: 600px; margin: 2rem auto;">
            <div class="card-header">
                <a href="index.php" style="color: var(--primary); text-decoration: none; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    กลับไปหน้าหลัก
                </a>
                <h2>แก้ไขข้อมูลสินค้า</h2>
                <p class="card-subtitle">แก้ไขข้อมูลสินค้ารหัส #<?php echo $product['id']; ?></p>
            </div>
            
            <div style="padding: 2rem;">
                <?php if ($error): ?>
                <div class="alert alert-error" style="margin-bottom: 1.5rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                        <path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span><?php echo $error; ?></span>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="editProductForm">
                    <div class="form-group">
                        <label class="form-label" for="p_name">
                            ชื่อสินค้า <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-input" 
                            id="p_name" 
                            name="p_name" 
                            placeholder="เช่น ASUS ROG Gaming Laptop"
                            required
                            value="<?php echo htmlspecialchars($product['p_name']); ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="p_price">
                            ราคาสินค้า (บาท) <span class="required">*</span>
                        </label>
                        <input 
                            type="number" 
                            class="form-input" 
                            id="p_price" 
                            name="p_price" 
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                            required
                            value="<?php echo $product['p_price']; ?>"
                        >
                        <span class="form-help">กรุณากรอกราคาที่ไม่ติดลบ</span>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="p_qty">
                            จำนวนสินค้า (ชิ้น) <span class="required">*</span>
                        </label>
                        <input 
                            type="number" 
                            class="form-input" 
                            id="p_qty" 
                            name="p_qty" 
                            placeholder="0"
                            min="0"
                            required
                            value="<?php echo $product['p_qty']; ?>"
                        >
                        <span class="form-help">กรุณากรอกจำนวนที่ไม่ติดลบ</span>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="17 21 17 13 7 13 7 21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="7 3 7 8 15 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            บันทึกการแก้ไข
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <line x1="18" y1="6" x2="6" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            ยกเลิก
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('editProductForm').addEventListener('submit', function(e) {
            const price = parseFloat(document.getElementById('p_price').value);
            const qty = parseInt(document.getElementById('p_qty').value);
            
            if (price < 0) {
                e.preventDefault();
                alert('ราคาสินค้าต้องไม่ติดลบ');
                return false;
            }
            
            if (qty < 0) {
                e.preventDefault();
                alert('จำนวนสินค้าต้องไม่ติดลบ');
                return false;
            }
        });
    </script>

    <?php $conn->close(); ?>
</body>
</html>
