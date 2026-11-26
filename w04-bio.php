<?php
$pageTitle = "หน้าแรก";
include 'includes/header.php';
include 'includes/navbar.php';
$user = "Pannawat Anchalisangkard";
$program = "Information Technology";
$myURL = "";

$expected_grade = array(
    array('code' => '9022132', 'grade' => 'A'),
    array('code' => '9024131', 'grade' => 'A')
);
?>


<div class="flex flex-col">
    <h1>w04</h1>
    <h2>Prpgram : <?php echo "$program"; ?></h2>
    <strong><?php echo "$user"; ?></strong>
    <a href="<?php echo"$myURL";?>">My Site</a>
    <hr>
    <figcaption>Expected Grade 2569-2</figcaption>
    <table class="table">
        <thead>
            <tr>
                <th>Subject</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                foreach($expected_grade as $exg){
                    echo "\n<tr>";
                    echo "\n\t<th>".$exg['code'].'</th>';
                    if($exg['grade'] == 'A'){
                        echo "\n\t<th class=\"bg-green-200\">".$exg['grade'].'</th>';
                    } else if ($exg['grade'] == 'D'){
                        echo "\n\t<th class=\"bg-red-200\">".$exg['grade'].'</th>';
                    } else {
                        echo '<th>'.$exg['grade'].'</th>';
                    }
                    echo '</tr>';
                }
             ?>
        </tbody>
    </table>
</div>


<?php
include 'includes/footer.php';
?>
