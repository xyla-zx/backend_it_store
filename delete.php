<?php
include 'connect.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?msg=ไม่พบรหัสสินค้า&type=error");
    exit();
}

$id = intval($_GET['id']);

$sql = "DELETE FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $stmt->close();
        $conn->close();
        header("Location: index.php?msg=ลบสินค้าสำเร็จ&type=success");
        exit();
    } else {
        $stmt->close();
        $conn->close();
        header("Location: index.php?msg=ไม่พบสินค้านี้ในระบบ&type=error");
        exit();
    }
} else {
    $stmt->close();
    $conn->close();
    header("Location: index.php?msg=เกิดข้อผิดพลาดในการลบข้อมูล&type=error");
    exit();
}
?>
