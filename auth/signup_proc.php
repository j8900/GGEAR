<?php
    if (empty($_POST["input_id"]) or empty($_POST["input_pw"]) or empty($_POST["input_pw2"]) or empty($_POST["input_name"])) {
            echo "<script>
                alert('미입력된 정보가 있습니다');
                history.go(-1);
            </script>";
            exit;
    }

    if ($_POST["input_pw"] != $_POST["input_pw2"]) {
        echo "<script>
            alert('입력된 비밀번호가 일치하지 않습니다');
            history.go(-1);
        </script>";
        exit;
    }

    include "../db/db_con.php";

    $input_id = $_POST["input_id"];
    $input_pw = hash('sha256', $_POST["input_pw"]);
    $input_name = $_POST["input_name"];
    $input_mail = $_POST["input_mail"];

    $sql = "insert into users (user_id, user_pw, user_name, user_mail) values
                             ('$input_id', '$input_pw', '$input_name', '$input_mail')";
    mysqli_query($con, $sql);
    mysqli_close($con);

    echo "<script>
        alert('회원가입이 완료되었습니다');
        location.href='../main/index.php'
        </script>";
?>