<?php
include 'connect.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?msg=ไม่พบรหัสสินค้า&type=error");
    exit();
}

$id = intval($_GET['id']);

$check_sql = "SELECT p_qty FROM products WHERE id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("i", $id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    $row = $check_result->fetch_assoc();
    $current_qty = $row['p_qty'];
    
    if ($current_qty <= 0) {
        $check_stmt->close();
        $conn->close();
        header("Location: index.php?msg=สินค้าหมดแล้ว ไม่สามารถลดสต็อกได้&type=error");
        exit();
    }
    
    $new_qty = $current_qty - 1;
    
    $update_sql = "UPDATE products SET p_qty = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ii", $new_qty, $id);
    
    if ($update_stmt->execute()) {
        $update_stmt->close();
        $check_stmt->close();
        $conn->close();
        header("Location: index.php?msg=ลดสต็อกสำเร็จ (เหลือ " . $new_qty . " ชิ้น)&type=success");
        exit();
    } else {
        $update_stmt->close();
        $check_stmt->close();
        $conn->close();
        header("Location: index.php?msg=เกิดข้อผิดพลาดในการลดสต็อก&type=error");
        exit();
    }
} else {
    $check_stmt->close();
    $conn->close();
    header("Location: index.php?msg=ไม่พบสินค้านี้ในระบบ&type=error");
    exit();
}
?>
