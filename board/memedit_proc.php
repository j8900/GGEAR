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

    include "../db/db_con.php";

    $num = $_POST["num"];
    $input_title = $_POST["input_title"];
    $input_cont = $_POST["input_cont"];
    
    $sql = "select file_name, file_copy from memboard where num=$num";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);
    $ex_file_name = $row["file_name"];
    $ex_file_copy = $row["file_copy"];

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


    if (isset($_POST["file_delete"]) && $_POST["file_delete"] == "1") {
        if(!empty($ex_file_copy)) {
            $filepath = "../uploads/".$ex_file_copy;
            unlink($filepath);
            $file_name = "";
            $file_copy = "";
        }
    }
    else if ($file_error === UPLOAD_ERR_OK && $file_name != "") {
        if(!empty($ex_file_copy)) {
            $filepath = "../uploads/".$ex_file_copy;
            unlink($filepath);
        }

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
    else {
        $file_name = $ex_file_name;
        $file_copy = $ex_file_copy;
    }

    $sql = "update memboard set title = '$input_title', content = '$input_cont', file_name = '$file_name', file_copy = '$file_copy' where num = $num";
    mysqli_query($con, $sql);
    mysqli_close($con);

    echo "<script>
        alert('게시글이 수정되었습니다.');
        location.href='./mem_view.php?num=$num';
    </script>";
?>