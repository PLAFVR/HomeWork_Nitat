<?php
$pagetitle = "FORM";
include 'includes/header.php';
include 'includes/navbar.php';
$user = "Pannawat Anchalisangkard";
$program = "Information Technology";
$myURL = "";

?>

<div class="flex flex-col">
    <h1 class="text-4xl text-emerald-500">ยินดีต้อนรับสู่หน้าแรก</h1>
     <div>
        <?php
        function test_input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }
        $fullname = $email = $phone = $name = $age = $height = $weight = "";
            if($_SERVER["REQUEST_METHOD"] == "POST") {
                $fullname = test_input($_POST["fullname"]);
                $email    = test_input($_POST["email"]);
                $phone    = test_input($_POST["phone"]);
                $name = test_input($_POST["name"]);
                $age = test_input($_POST["age"]);
                $height = test_input($_POST["height"]);
                $weight = test_input($_POST["weight"]);
                $member_type = $_POST["member_type"];
                echo "ข้อมูลจากฟอร์ม<br>";
                echo "Fullname : $fullname <br>";
                echo "Email : $email <br>";
                echo "Phone : $phone <br>";
                echo "Name : $name <br>";
                echo "Age : $age <br>";
                echo "Height : $height <br>";
                echo "Weight : $weight <br>";
                echo "member_typr : $member_type <br>";

            } else {}
        ?>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
            <label for="email">ชื่อ</label>
                <input type="text" name="fullname" id="fullname" placeholder="กรอกชื่อสกุล"><br>
            <label for="email">อีเมลล์</label>
                <input type="text" name="email" id="email" placeholder="กรอกเมล"><br>
            <label for="phone">โทรศัพท์</label>
                <input type="tel" name="phone" id="phone" placeholder="กรอกเบอร์โทรศัพท์"><br>
            <label for="email">ชื่อเล่น</label>
                <input type="text" name="name" id="name" placeholder="ชื่อเล่น"><br>
            <label for="text">อายุ</label>
                <input type="text" name="age" id="age" placeholder="อายุ"><br>
            <label for="text">ส่วนสูง</label>
                <input type="text" name="height" id="height" placeholder="ส่วนสูง"><br>
            <label for="text">น้ำหนัก</label>
                <input type="text" name="weight" id="weight" placeholder="น้ำหนัก"><br>
            <label for="">ประเภทสมาชิก</label><br>
                <input type="radio" name="member_type" id="member_normal" value="2000" checked>
            <label for="doc-true">ประเภทสมาชิกปกติ ปีละ 2000</label><br>
                <input type="radio" name="member_type" id="member_premium" value="10000">
            <label for="doc-false">ประเภทสมาชิกพรีเมี่ยม</label><br>
            
            <input type="submit" value="Register" class="bg-green">
            
        </form> 
     </div>
</div>