<?php
    if (empty($_POST["input_id"])) {
        echo "<script>
            alert('아이디를 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    if (empty($_POST["input_pw"])) {
        echo "<script>
            alert('비밀번호를 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    include "../db/db_con.php";

    $input_id = $_POST["input_id"];
    $input_pw = hash('sha256', $_POST["input_pw"]);

    $sql = "select * from users where user_id = '$input_id'";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);
    $db_pass = $row["user_pw"];

    mysqli_close($con);

    if ($input_pw == $db_pass) {
        session_start();
        $_SESSION["user_id"] = $row["user_id"];
        $_SESSION["user_name"] = $row["user_name"];

        echo "<script>
            alert('로그인 완료');
            location.href='../main/index.php';
        </script>";
    }
    else {
        echo "<script>
            alert('정보가 일치하지 않습니다.');
            history.go(-1);
        </script>";
    }
?>