<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>การบ้าน PHP - สร้างเว็บและ Loop</title>
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h1, h2 { color: #333; }
        .profile-section {
            border-bottom: 2px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .info-item { margin: 10px 0; font-size: 1.1em; }
        .label { font-weight: bold; color: #555; }
        
        .loop-section {
            background-color: #222;
            color: #0f0; /* สีเขียวแบบ Hacker */
            padding: 20px;
            border-radius: 5px;
            font-family: 'Courier New', monospace; /* สำคัญมากสำหรับการจัดเรียงตัวอักษร */
            line-height: 1.5;
        }
        .loop-title {
            color: #fff;
            text-decoration: underline;
            margin-top: 20px;
            margin-bottom: 5px;
            display: block;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">

    <?php
        // กำหนดตัวแปรตามโจทย์
        $university = "มหาวิทยาลัยราชภัฎอุดรธานี"; // ใส่ชื่อมหาลัยของคุณ
        $faculty = "คณะวิทยาศาสตร์";
        $major = "สาขาเทคโนโลยีสารสนเทศ";
        $studentName = "นายกฤษณเทพ ไชยเวช";
        $studentId = "65040233116";
        $bio = "สวัสดีครับ ผมชอบเขียนโปรแกรมและเรียนรู้เทคโนโลยีใหม่ๆ ยินดีที่ได้รู้จักครับ";
    ?>

    <div class="profile-section">
        <h2>แนะนำตัว (ข้อ 1)</h2>
        <div class="info-item"><span class="label">มหาวิทยาลัย:</span> <?php echo $university; ?></div>
        <div class="info-item"><span class="label">คณะ:</span> <?php echo $faculty; ?></div>
        <div class="info-item"><span class="label">สาขา:</span> <?php echo $major; ?></div>
        <div class="info-item"><span class="label">ชื่อ-สกุล:</span> <?php echo $studentName; ?> (<?php echo $studentId; ?>)</div>
        <div class="info-item"><span class="label">ข้อมูลแนะนำตัว:</span> <?php echo $bio; ?></div>
    </div>


    <h2>ผลลัพธ์การวนลูป (ข้อ 2)</h2>
    <div class="loop-section">
        
        <span class="loop-title">รูปแบบที่ 1 (ใช้ For Loop):</span>
        <?php
        for ($i = 1; $i <= 4; $i++) { 
            for ($j = 1; $j <= $i; $j++) { 
                echo "*";
            }
            echo "<br>"; 
        }
        ?>

        <span class="loop-title">รูปแบบที่ 2 (ใช้ While Loop):</span>
        <?php
        $num = 1;
        while ($num <= 3) { 
            $count = 1;
            while ($count <= 4) { 
                echo $num . " ";
                $count++;
            }
            echo "<br>";
            $num++;
        }
        ?>

        <span class="loop-title">รูปแบบที่ 3 (ใช้ Do..While Loop):</span>
        <?php
        $row = 1;
        do {
            $col = 1;
            do {
                echo $row . " ";
                $col++;
            } while ($col <= $row); 
            echo "<br>";
            $row++;
        } while ($row <= 3); 
        ?>

        <span class="loop-title">รูปแบบที่ 4 (ใช้ For Loop ผสม):</span>
        <?php
        echo "******<br>";
        
       
        for ($i = 1; $i <= 3; $i++) {
            echo "*"; 
            for ($j = 1; $j <= 4; $j++) {
                echo $i; 
            }
            echo "*"; 
            echo "<br>";
        }

        echo "******<br>";
        ?>

        <span class="loop-title">รูปแบบที่ 5 (ใช้ For Loop ลดค่า):</span>
        <?php
        for ($i = 3; $i >= 1; $i--) { 
            for ($j = 1; $j <= $i; $j++) {
                echo $i . " ";
            }
            echo "<br>";
        }
        ?>

    </div>
</div>

</body>
</html>