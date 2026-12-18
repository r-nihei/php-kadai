<?php
// セッションを開く
session_start();

// DB につなぐ部品を読み込む
require_once "db.php";

// ログインしていなかったら、ここで止める
if (!isset($_SESSION["id"])) {
    echo "ログインしてください<br>";
    echo '<a href="login.php">ログインへ</a>';
    exit;
}

// 保存するボタンが押されたら、打たれた4つを受け取る
// パスワードは SHA256 に、first_name last_name email は SQL 用に危ない記号を無害にする
if (isset($_POST['email'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 4つのどれかが空欄なら、「空欄です」と画面に出して、DB は書き換えない
    if ($first_name === "" || $last_name === "" || $email === "" || $password === "") {
        echo "空欄です";
    } else {
        // 全部入っていたら、書き換える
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

        // ログインした人の ID を、セッションから取り出す
        $user_id = $_SESSION["id"];

        // 自分以外で、同じメールの人がいるかを探す
        $result = $db->query("SELECT id FROM users
            WHERE email = '$email' AND id <> '$user_id'");

        if ($result->num_rows === 0) {
            // users のうち、その ID の行を4つで書き換える
            $ok = $db->query("UPDATE users
                SET first_name = '$first_name',
                    last_name = '$last_name',
                    email = '$email',
                    password = '$hash'
                WHERE id = $user_id;");

            // 結果を画面に出す
            if ($ok) {
                // 書き換えられたら
                echo "保存しました";
            } else {
                // だめなら
                echo "保存できませんでした";
            }
        } else {
            // 同じメールの人がいたら、書き換えない
            echo "そのメールアドレスはほかの人が使っています";
        }
    }
}

// ログインした人の ID を、セッションから取り出す
$user_id = $_SESSION["id"];

// users から、その ID の人の名・姓・メールを取り出す
$result = $db->query("SELECT first_name,last_name,email FROM users
    WHERE id = '$user_id'");

// 取り出した1行を読む
$row = $result->fetch_assoc();
?>

<!-- form の名・姓・メールの欄に、取り出した値を先に入れる
     出すときは HTML のエスケープをする -->

<!-- 入力欄の見た目の決まり（form.css）を読み込む -->
<link rel="stylesheet" href="form.css">

<!-- form を作る -->
<form method="POST">
    <div class="row">
        <label for="first_name">名</label>
        <input type="text" name="first_name" id="first_name" value="<?php echo htmlspecialchars($row["first_name"]); ?>">
    </div>
    <div class="row">
        <label for="last_name">姓</label>
        <input type="text" name="last_name" id="last_name" value="<?php echo htmlspecialchars($row["last_name"]); ?>">
    </div>
    <div class="row">
        <label for="email">メールアドレス</label>
        <input type="text" name="email" id="email" value="<?php echo htmlspecialchars($row["email"]); ?>">
    </div>
    <div class="row">
        <label for="password">パスワード</label>
        <input type="password" name="password" id="password">
    </div>
    <button type="submit">保存する</button>
</form>

<!-- 一覧へのリンクを置く -->
<a href="tweet_list.php">一覧に戻る</a>
