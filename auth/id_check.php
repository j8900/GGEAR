<?php
    $input_id = $_POST["input_id"];
    if (empty($input_id)) {
        echo "none";
        exit;
    }

    include "../db/db_con.php";

    $sql = "select * from users where user_id='$input_id'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0)
        echo "이미 사용중인 아이디입니다.";
    else
        echo "사용 가능한 아이디입니다.";
?>