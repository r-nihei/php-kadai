<?php
// DB につなぐ部品を読み込む
require_once "db.php";

// PHP で受け取る
// 登録するボタンが押されたら、打たれた4つを受け取る
// パスワードは SHA256 に、first_name last_name email は SQL 用に危ない記号を無害にする
if (isset($_POST['email'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 4つのどれかが空欄なら、「空欄です」と画面に出して、DB には足さない
    if ($first_name === "" || $last_name === "" || $email === "" || $password === "") {
        echo "空欄です";
    } else {
        // 全部入っていたら、今までどおり足す
        // パスワードを SHA256 に、ほかの3つの危ない記号を無害にする
        $hash = hash('sha256', $password);

        $first_name = $db->real_escape_string($first_name);
        $first_name = str_replace(";", "\;", $first_name);
        $first_name = str_replace("--", "\-\-", $first_name);

        $last_name = $db->real_escape_string($last_name);
        $last_name = str_replace(";", "\;", $last_name);
        $last_name = str_replace("--", "\-\-", $last_name);

        $email = $db->real_escape_string($email);
        $email = str_replace(";", "\;", $email);
        $email = str_replace("--", "\-\-", $email);

        // 同じメールの人が、もう登録されているかを探す
        $result = $db->query("SELECT id FROM users WHERE email = '$email'");

        // 結果を画面に出す
        if ($result->num_rows === 0) {
            // SQL を送る（users に1行足す）
            $ok = $db->query("INSERT INTO users (first_name,last_name,email,password)
                VALUES ('$first_name','$last_name','$email','$hash');");
            echo "ユーザーを追加しました";
        } else {
            // もう登録されていたら、足さない
            echo "ユーザーがすでに登録されています";
        }
    }
}
?>

<!-- 入力欄の見た目の決まり（form.css）を読み込む -->
<link rel="stylesheet" href="form.css">

<!-- form を作る -->
<form method="POST">
    <div class="row">
        <label for="first_name">名</label>
        <input type="text" name="first_name" id="first_name">
    </div>
    <div class="row">
        <label for="last_name">姓</label>
        <input type="text" name="last_name" id="last_name">
    </div>
    <div class="row">
        <label for="email">メールアドレス</label>
        <input type="text" name="email" id="email">
    </div>
    <div class="row">
        <label for="password">パスワード</label>
        <input type="password" name="password" id="password">
    </div>
    <button type="submit">登録する</button>
</form>

<!-- ログインへのリンクを置く -->
<a href="login.php">ログインへ</a>
