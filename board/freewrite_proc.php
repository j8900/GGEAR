<?php
    $input_title = $_POST["input_title"];
    $input_name = $_POST["input_name"];
    $input_cont = $_POST["input_cont"];
    $input_pass = $_POST["input_pass"];

    if (empty($input_title)) {
        echo "<script>
            alert('게시글 제목을 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    if (empty($input_name)) {
        echo "<script>
            alert('작성자명을 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    if (!(ctype_digit($input_pass) && strlen($input_pass) == 4)) {
        echo "<script>
            alert('비밀번호는 숫자 4자리로 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    include "../db/db_con.php";

    $sql = "insert into freeboard (title, content, writer, password) values
                                  ('$input_title', '$input_cont', '$input_name', '$input_pass')";
    mysqli_query($con, $sql);
    mysqli_close($con);

    echo "<script>
        alert('게시글이 작성되었습니다');
        location.href='./free_list.php';
    </script>"
?>