# IT Store Inventory Management System

ระบบจัดการคลังสินค้าร้าน IT อย่างง่าย สำหรับการเรียนรู้ PHP CRUD Operations

## ✨ Features

- ✅ **Create**: เพิ่มสินค้าใหม่พร้อมป้องกันค่าติดลบ
- 📖 **Read**: แสดงรายการสินค้าพร้อมคำนวณมูลค่า
- ✏️ **Update**: แก้ไขข้อมูลสินค้า
- 🗑️ **Delete**: ลบสินค้าออกจากระบบ
- ⚠️ **Special Logic**: แจ้งเตือนสินค้าที่เหลือน้อยกว่า 5 ชิ้น (สีแดง)
- 🎯 **Challenge Feature**: ปุ่มลดสต็อก (-1) แบบ Quick Action

## 🎨 Design Features

- Clean & Professional UI
- Gradient Background
- Modern Card-based Layout
- Responsive Design
- Smooth Animations
- Icon Integration
- Color-coded Status Badges

## 📋 Requirements

- XAMPP/WAMPP with PHP 7.4+
- MySQL Database
- Modern Web Browser

## 🚀 Installation

1. **เปิด XAMPP และ Start Apache + MySQL**

2. **สร้างฐานข้อมูล**
   - เปิด phpMyAdmin (http://localhost/phpmyadmin)
   - คลิก "Import"
   - เลือกไฟล์ `setup_database.sql`
   - คลิก "Go"

   หรือรันคำสั่ง SQL:
   ```powershell
   mysql -u root -p < setup_database.sql
   ```

3. **เข้าใช้งานระบบ**
   - เปิด Browser ไปที่: `http://localhost/backend_it_store/`

## 📁 File Structure

```
backend_it_store/
├── index.php           # หน้าแสดงรายการสินค้า (Read)
├── add_product.php     # หน้าเพิ่มสินค้า (Create)
├── edit.php           # หน้าแก้ไขสินค้า (Update)
├── delete.php         # ลบสินค้า (Delete)
├── reduce_stock.php   # ลดสต็อก -1 (Challenge Feature)
├── connect.php        # เชื่อมต่อฐานข้อมูล
├── style.css          # Stylesheet
├── setup_database.sql # Database Setup
└── README.md          # Documentation
```

## 🎓 Learning Objectives

1. ✅ เชื่อมต่อฐานข้อมูล MySQL ด้วย PHP (MySQLi)
2. ✅ สร้างระบบ CRUD ได้อย่างสมบูรณ์
3. ✅ ใช้ Prepared Statements ป้องกัน SQL Injection
4. ✅ ใช้ Logic ในการตรวจสอบเงื่อนไข
5. ✅ ป้องกันค่าติดลบด้วย Validation
6. ✅ สร้าง UI ที่สวยงามและใช้งานง่าย

## 🔒 Security Features

- **Prepared Statements**: ป้องกัน SQL Injection
- **mysqli_real_escape_string()**: ทำความสะอาดข้อมูล Input
- **Input Validation**: ตรวจสอบค่าติดลบทั้งฝั่ง Client และ Server
- **htmlspecialchars()**: ป้องกัน XSS

## 💡 Key Features Explained

### 1. Low Stock Alert (< 5 items)
```php
if ($row['p_qty'] < 5) {
    // เปลี่ยนสีพื้นฐานเป็นสีแดง
    echo '<tr class="low-stock">';
}
```

### 2. Negative Value Prevention
```php
if ($p_price < 0) {
    $error = "ราคาสินค้าต้องไม่ติดลบ";
}
if ($p_qty < 0) {
    $error = "จำนวนสินค้าต้องไม่ติดลบ";
}
```

### 3. Stock Reduction Button
```php
// ลดสต็อก 1 ชิ้นทันที
UPDATE products SET p_qty = p_qty - 1 WHERE id = ?
```

## ❓ Discussion Questions (คำถามชวนคิด)

1. **การค้นหาสินค้า**: ใช้คำสั่ง `WHERE p_name LIKE '%keyword%'`
2. **mysqli_real_escape_string()**: ป้องกัน SQL Injection จากข้อมูล Input
3. **หมวดหมู่สินค้า**: เพิ่ม Table `categories` และ Foreign Key `category_id` ใน `products`

## 🎨 Design System

- **Colors**: Primary Blue, Success Green, Warning Orange, Danger Red
- **Typography**: Inter Font Family
- **Spacing**: Consistent padding and margins
- **Shadows**: Multiple levels for depth
- **Border Radius**: Rounded corners throughout

## 📱 Responsive Design

- Desktop: Full table layout
- Tablet: Adjusted spacing
- Mobile: Optimized for small screens

## 🙏 Credits

Created for learning PHP CRUD operations with modern, professional design.

---

**เวลาปฏิบัติงาน**: 4 ชั่วโมง  
**ระดับความยาก**: เริ่มต้น - ปานกลาง  
**เหมาะสำหรับ**: นักศึกษาที่กำลังเรียนรู้ PHP และ MySQL
