<?php
    session_start();
    date_default_timezone_set("Asia/Seoul");

    if (!isset($_SESSION["user_id"])) {
        echo "<script>
        alert('회원만 이용가능합니다.');
        location.href='../auth/login.php';
        </script>";
        exit;
    }

    $input_title = $_POST["input_title"];
    $user_id = $_SESSION["user_id"];
    $user_name = $_SESSION["user_name"];
    $input_cont = $_POST["input_cont"];

    if (empty($input_title)) {
        echo "<script>
            alert('게시글 제목을 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }


    /* 파일 처리 부분 */
    if (isset($_FILES["input_file"]["name"]))
        $file_name = $_FILES["input_file"]["name"];
    else
        $file_name = "";


    if (isset($_FILES["input_file"]["tmp_name"]))
        $file_tmp = $_FILES["input_file"]["tmp_name"];
    else
        $file_tmp = "";


    if (isset($_FILES["input_file"]["error"]))
        $file_error = $_FILES["input_file"]["error"];
    else
        $file_error = 4;

    $file_copy = "";


    if ($file_error === UPLOAD_ERR_OK && $file_name != "") {
        $ext = pathinfo($file_name, PATHINFO_EXTENSION); // 확장자 추출
        $file_copy = date("Ymd_His") . "." . $ext;

        $upload_dir = "../uploads/";

        if (!move_uploaded_file($file_tmp, $upload_dir . $file_copy)) {
            echo "<script>
                alert('파일 업로드에 실패하였습니다.');
                history.go(-1);
            </script>";
            exit;
        }
    }

    include "../db/db_con.php";

    $sql = "insert into memboard (title, content, user_id, user_name, file_name, file_copy) values
                                  ('$input_title', '$input_cont', '$user_id', '$user_name', '$file_name', '$file_copy')";
    mysqli_query($con, $sql);
    mysqli_close($con);

    echo "<script>
        alert('게시글이 작성되었습니다');
        location.href='./mem_list.php';
    </script>"
?>