<?php
    session_start();

    if (!isset($_SESSION["user_id"])) {
        echo "<script>
            alert('회원만 다운로드할 수 있습니다.');
            location.href='../auth/login.php';
        </script>";
        exit;
    }

    if(!isset($_GET["num"])) {
        echo "<script>history.go(-1)</script>";
        exit;
    }

    include "../db/db_con.php";

    $sql = "select file_name, file_copy from memboard where num={$_GET['num']}";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row <= 0) {
        echo "<script>history.go(-1)</script>";
        exit;
    }

    $upload_dir = "../uploads/";
    $filepath = $upload_dir.$row["file_copy"];
    $filename = $row["file_name"];

    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=\"" . basename($filename) . "\"");
    header("Content-Length: " . filesize($filepath));
    header("Pragma: no-cache");
    header("Expires: 0");

    readfile($filepath);
    exit;
?>