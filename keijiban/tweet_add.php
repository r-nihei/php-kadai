<?php
// 誰がログインしたかを覚える
session_start();

// DB につなぐ部品を読み込む
require_once "db.php";

// ログインしていなかったら、ここで止める
if (!isset($_SESSION["id"])) {
    echo "ログインしてください<br>";
    echo '<a href="login.php">ログインへ</a>';
    exit;
}

// 投稿ボタンを押されたら
if (isset($_POST['tweet'])) {
    // 投稿の中身を受けとる
    $tweet = $_POST['tweet'];

    // 投稿の中身が空欄なら、「空欄です」と画面に出して、DB には足さない
    if ($tweet === "") {
        echo "空欄です";
    } else {
        // 入っていたら、今までどおり足す
        // 投稿の中身を無害化する
        $tweet = $db->real_escape_string($tweet);
        $tweet = str_replace(";", "\;", $tweet);
        $tweet = str_replace("--", "\-\-", $tweet);

        // ログインした人のIDをセッションから取り出す
        $user_id = $_SESSION["id"];

        // 誰が、何を投稿したかをtweetsに足す
        $ok = $db->query("INSERT INTO tweets (user_id,tweet)
            VALUES ('$user_id','$tweet');");

        // 結果を画面に出す
        if ($ok) {
            // 足せたら
            echo "投稿しました";
        } else {
            // だめなら
            echo "投稿できませんでした";
        }
    }
}
?>

<!-- form を作る -->
<form method="POST">
    投稿の中身 <input type="text" name="tweet">
    <button type="submit">投稿する</button>
</form>

<!-- 一覧へのリンクを置く -->
<a href="tweet_list.php">一覧に戻る</a>
