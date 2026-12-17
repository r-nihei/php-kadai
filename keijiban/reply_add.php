<?php
// ログインした人を覚える箱（セッション）を開く
session_start();

// DB につなぐ部品を読み込む
require_once "db.php";

// ログインしていなかったら、ここで止める
if (!isset($_SESSION["id"])) {
    echo "ログインしてください<br>";
    echo '<a href="login.php">ログインへ</a>';
    exit;
}

// コメントのボタンが押されたら
if (isset($_POST['reply'])) {
    // どの投稿にコメントするか（tweet_id）と、コメントの中身（reply）を受け取る
    $tweet_id = $_POST['tweet_id'];
    $reply = $_POST['reply'];

    // 2つのどちらかが空欄なら、「空欄です」と画面に出して、DB には足さない
    if ($tweet_id === "" || $reply === "") {
        echo "空欄です";
    } else {
        // どちらも入っていたら、今までどおり足す
        // 受け取った2つの、危ない記号を無害にする（5つの字）
        $tweet_id = $db->real_escape_string($tweet_id);
        $tweet_id = str_replace(";", "\;", $tweet_id);
        $tweet_id = str_replace("--", "\-\-", $tweet_id);

        $reply = $db->real_escape_string($reply);
        $reply = str_replace(";", "\;", $reply);
        $reply = str_replace("--", "\-\-", $reply);

        // ログインした人の ID を、セッションから取り出す
        $user_id = $_SESSION["id"];

        // 誰が、どの投稿に、何とコメントしたかを replys に足す
        $ok = $db->query("INSERT INTO replys (tweet_id,user_id,reply)
            VALUES ('$tweet_id','$user_id','$reply');");

        // 結果を画面に出す
        if ($ok) {
            // 足せたら
            echo "コメントしました";
        } else {
            // だめなら
            echo "コメントできませんでした";
        }
    }
}

// リンクから来た番号を入れる箱を作って、先に空を入れておく
$link_id = "";

// リンクの番号が来ていたら、箱の中をその番号に入れ替える
if (isset($_GET["tweet_id"])) {
    $link_id = $_GET["tweet_id"];
}
?>

<!-- form -->
<form method="POST">
    <input type="hidden" name="tweet_id" value="<?php echo htmlspecialchars($link_id); ?>">
    コメントの中身 <input type="text" name="reply">
    <button type="submit">コメントする</button>
</form>

<!-- 一覧へのリンクを置く -->
<a href="tweet_list.php">一覧に戻る</a>
