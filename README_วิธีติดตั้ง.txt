วิธีติดตั้งเว็บไซต์ผลิตภัณฑ์ชุมชน (ตะกร้าสาน)

1) สำรองโฟลเดอร์ community-shop เดิมก่อน
2) แตกไฟล์ ZIP นี้ แล้วคัดลอกไฟล์และโฟลเดอร์ด้านในไปไว้ที่
   D:\11\htdocs\community-shop
   (หากเครื่องใช้ C:\xampp\htdocs ให้ใช้ตำแหน่งนั้นแทน)
3) ตรวจสอบ config.php ให้ตรงกับ MySQL ของเครื่อง
   ฐานข้อมูล: community_basket_shop
   ผู้ใช้: root
   รหัสผ่าน: ว่าง (ค่าเริ่มต้น XAMPP)
4) เปิด XAMPP และ Start Apache กับ MySQL
5) เข้า http://localhost/phpmyadmin
   เลือกฐานข้อมูล community_basket_shop > Import
   เลือก database_setup.sql แล้วกด Import/Go
   ไฟล์นี้สร้างเฉพาะตาราง admins, orders, order_items และไม่ลบ products เดิม
6) เปิด http://localhost/community-shop/setup_admin.php เพียงครั้งเดียว
   บัญชีเริ่มต้น: admin
   รหัสผ่าน: Admin@12345
   จากนั้นลบไฟล์ setup_admin.php ออกจากโฟลเดอร์เพื่อความปลอดภัย
7) เข้า http://localhost/community-shop/admin/login.php
8) หน้าเว็บลูกค้า: http://localhost/community-shop/index.php

รูปสินค้า:
วางรูปใน uploads และให้ค่าคอลัมน์ products.image ตรงกับชื่อไฟล์
ตัวอย่าง basket1.png, basket2.png, basket3.png
โค้ดจะแสดงรูปเป็นสี่เหลี่ยมจัตุรัส 1:1

ข้อควรทราบ:
- โครงสร้าง products ที่โค้ดนี้ใช้: id, name, description, price, image
- ถ้าตาราง products ในเครื่องใช้ชื่อคอลัมน์ต่างออกไป ต้องปรับให้ตรงก่อน
- ระบบโอนเงินเป็นเพียงตัวเลือกและยังไม่เชื่อมต่อธนาคาร/เกตเวย์ชำระเงินจริง
- ควรเปลี่ยนรหัสผ่านผู้ดูแลหลังติดตั้ง และไม่เผยแพร่เว็บด้วยบัญชีเริ่มต้น
