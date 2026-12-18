<?php
// 誰がログインしたかを覚える
session_start();

// DB につなぐ部品を読み込む
require_once "db.php";

// ログインのボタンが押されたら、打たれた2つを受け取る
if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // パスワードは SHA256 に、email は SQL 用に危ない記号を無害にする
    $hash = hash('sha256', $password);

    $email = $db->real_escape_string($email);
    $email = str_replace(";", "\;", $email);
    $email = str_replace("--", "\-\-", $email);

    // 両方が合う人を users の表から探す
    $result = $db->query("SELECT id FROM users
        WHERE email = '$email' AND password = '$hash'");

    // 見つかった人が1人なら、ログインできた
    if ($result->num_rows === 1) {
        // ログインした人の ID を、セッションに入れて覚えておく
        $row = $result->fetch_assoc();
        $_SESSION["id"] = $row["id"];

        // ログインできたら、3秒待機の後、一覧の画面へ移る
        header('Refresh: 3; URL=tweet_list.php');
        echo "ログインできた";
    } else {
        // 見つからなかったら、違うことを画面に出す
        echo "メールアドレスかパスワードが違う";
    }
}
?>

<!-- ログインの form（name に付けた名前が $_POST の [ ] に入る） -->
<form method="POST">
    <!-- 表にして、欄の左のはしをそろえる -->
    <table>
        <tr>
            <td>メールアドレス</td>
            <td><input type="text" name="email"></td>
        </tr>
        <tr>
            <td>パスワード</td>
            <td><input type="password" name="password"></td>
        </tr>
    </table>
    <button type="submit">ログイン</button>
</form>

<!-- 一覧と新規登録へのリンクを置く -->
<a href="tweet_list.php">一覧へ</a>
<a href="user_add.php">新しく登録する</a>
