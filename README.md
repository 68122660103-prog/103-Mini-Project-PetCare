# 103-Mini-Project-PetCare

ระบบนัดหมายฝากเลี้ยงและอาบน้ำตัดขนสัตว์เลี้ยง (**PetCare Booking System**)  
ใช้สำหรับรายวิชา **5672603 Software Configuration Management** และ **5672502 OO Analysis and Design**

## สภาพแวดล้อมที่ใช้
- XAMPP (Apache + PHP 8.2 + MariaDB)
- phpMyAdmin
- Visual Studio Code

## โครงสร้างโฟลเดอร์
```text
103-Mini-Project-PetCare/
├── db/
│   └── petcare_db.sql          # สคริปต์สร้างฐานข้อมูล 4 ตาราง + ข้อมูลเริ่มต้น
├── diagrams/
│   └── 103-Mini-Project-PetCare.drawio # รวมแผนภาพทั้งหมด 8 หน้า
├── docs/
│   ├── SCM-Mini-Project-PetCare.docx
│   └── Chapter3-OOAD-PetCare.docx
└── src/                        # โมดูลจองนัดหมายและคำนวณราคา (1 Module)
    ├── db.php
    ├── booking-form.php
    └── appointments.php
```

## วิธีรันบน XAMPP
1. เปิด **XAMPP Control Panel** แล้วกด Start ที่ **Apache** และ **MySQL**
2. เปิด `http://localhost/phpmyadmin` → แท็บ **Import** → เลือกไฟล์ `db/petcare_db.sql` → กด **Go**
3. คัดลอกโฟลเดอร์ `src/` ไปไว้ที่ `C:\xampp\htdocs\petcare-booking\`
4. เปิดเบราว์เซอร์ไปที่ `http://localhost/petcare-booking/booking-form.php`
