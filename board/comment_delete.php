<?php
    session_start();
    include "../db/db_con.php";

    if (!isset($_SESSION["user_id"])) {
        echo "<script>
            alert('권한이 없습니다');
            history.go(-1);
        </script>";
        exit;
    }

    $comment_id = $_GET["comment_id"];
    $board_num = $_GET["board_num"];

    $sql = "delete from comment where id = $comment_id and board_num = $board_num";
    mysqli_query($con, $sql);

    $sql = "select * from memboard where num = $board_num";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);
    $comments = $row['comments'];
    $comments--;
    $views = $row["views"];
    $views--;
    
    $sql = "update memboard set comments = $comments, views = $views where num = $board_num";
    mysqli_query($con, $sql);

    echo "<script>location.href='mem_view.php?num=$board_num'</script>";
?>