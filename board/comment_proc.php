<?php
    session_start();
    include "../db/db_con.php";

    if (!isset($_SESSION["user_id"])) {
        echo "<script>
            alert('권한이 없습니다.');
            history.go(-1);
        </script>";
        exit;
    }

    $board_num = $_POST["board_num"];
    $user_id = $_SESSION["user_id"];
    $user_name = $_SESSION["user_name"];
    $content = $_POST["input_cmt"];
    
    if (empty($content)) {
        echo "<script>
            alert('댓글을 입력해주세요.');
            history.go(-1);
        </script>";
        exit;
    }

    $sql = "insert into comment (board_num, user_id, user_name, content) values ('$board_num', '$user_id', '$user_name', '$content')";
    mysqli_query($con, $sql);

    $sql = "select * from memboard where num = $board_num";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);
    $comments = $row["comments"];
    $comments++;
    $views = $row["views"];
    $views--;
    $sql = "update memboard set comments = $comments, views=$views where num = $board_num";
    mysqli_query($con, $sql);

    echo "<script>location.href='mem_view.php?num=$board_num'</script>";
?>