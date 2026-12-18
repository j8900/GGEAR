<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>자유 게시판</title>
        <link rel="stylesheet" href="../css/board_edit.css">
    </head>
    <body>
        <?php include "../include/header.php" ?>
        <h2>게시글 작성</h2>

        <div class="edit-container">
            <form class="edit-form" method="post" action="freewrite_proc.php">
                <div class="edit-row">
                    <label for="input_title">제목 <i class="fa-solid fa-pen-to-square"></i></label>
                    <input id="input_title" name="input_title" type="text" placeholder="제목 입력">
                </div>

                <div class="edit-row">
                    <label for="input_name">작성자명 <i class="fa-solid fa-pen-to-square"></i></label>
                    <input id="input_name" name="input_name" type="text" placeholder="작성자명 입력">
                </div>

                <div class="edit-row">
                    <label for="input_pass">비밀번호 <i class="fa-solid fa-pen-to-square"></i></label>
                    <input id="input_pass" name="input_pass" type="password" maxlength="4" placeholder="숫자 4자리">
                </div>

                <label for="input_cont">본문 <i class="fa-solid fa-pen-to-square"></i></label>
                <textarea id="input_cont" name="input_cont" placeholder="내용을 입력하세요"></textarea>

                <div class="edit-actions">
                    <input type="submit" value="작성">
                    <input type="button" onclick="location.href='free_list.php'" value="목록으로">
                </div>
            </form>
        </div>
    </body>
</html>
