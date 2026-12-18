<?php
    $num = $_POST["num"];
    $input_title = $_POST["input_title"];
    $input_cont = $_POST["input_cont"];

    include "../db/db_con.php";

    $sql = "update freeboard set title = '$input_title', content = '$input_cont' where num = $num";
    mysqli_query($con, $sql);
    mysqli_close($con);

    echo "<script>
        alert('게시글이 수정되었습니다.');
        location.href='./free_view.php?num=$num';
    </script>";
?>