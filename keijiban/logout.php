<?php
// セッションを開く
session_start();

// セッションを捨てて、ログインの記憶を消す
session_destroy();
?>

<!-- ログアウトしたことを出して、ログインへのリンクを置く -->
ログアウトしました<br>
<a href="login.php">ログインへ</a>
