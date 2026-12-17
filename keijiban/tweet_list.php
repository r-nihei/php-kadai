<?php
// セッションを開く
session_start();

// DB につなぐ部品を読み込む
require_once "db.php";

// 見た目の決まり（style.css）を読み込む
echo '<link rel="stylesheet" href="style.css">';

// 上の白い帯を始める
echo '<nav>';

// ログインしている人の ID がセッションにあれば…
if (isset($_SESSION["id"])) {
    // その ID の人の名前を users から取り出す
    $user_id = $_SESSION["id"];
    $me = $db->query("SELECT first_name,last_name FROM users
        WHERE id = '$user_id'");
    $me_row = $me->fetch_assoc();

    // 名前を画面に出す
    echo "ログイン中：";
    echo htmlspecialchars($me_row["first_name"]);
    echo " ";
    echo htmlspecialchars($me_row["last_name"]);

    // ログインしている人が使うリンクを置く
    echo ' <a href="logout.php">ログアウト</a>';
    echo "<br>";
    echo '<a href="tweet_add.php">投稿する</a> ';
    echo '<a href="user_edit.php">自分の登録を直す</a><br>';
} else {
    // 無ければ「ログインしていません」と出す
    echo "ログインしていません<br>";
    echo '<a href="login.php">ログインする</a><br>';
    echo '<a href="user_add.php">新しく登録する</a><br>';
}

// 上の白い帯を閉じて、中身を入れる箱を始める
echo '</nav>';
echo '<main>';

// 投稿とコメントを探す欄を出す
echo '<form method="get" action="tweet_list.php">';

// 探したあとなら、探した言葉を欄に残しておく（$q は SQL 用に加工してあるので、ここでは使わない）
if (isset($_GET["q"])) {
    echo '<input type="text" name="q" value="' . htmlspecialchars($_GET["q"]) . '">';
} else {
    echo '<input type="text" name="q">';
}

echo '<input type="submit" value="探す">';
echo '</form>';

// 探す欄に入れた言葉を受け取る（何も入れていなければ空のまま＝全部出す）
$q = "";
if (isset($_GET["q"])) {
    $q = $db->real_escape_string($_GET["q"]);
    $q = str_replace(";", "\;", $q);
    $q = str_replace("--", "\-\-", $q);
}

// tweets 表から投稿の中身を、users 表から投稿した人の名前を取り出す
// 探す言葉があれば、その言葉が投稿の中身かコメントに入っている投稿だけにしぼる
$result = $db->query("SELECT tweets.id,tweets.tweet,users.first_name,users.last_name FROM tweets
    JOIN users ON tweets.user_id = users.id
    WHERE tweets.tweet LIKE '%$q%'
    OR tweets.id IN (SELECT tweet_id FROM replys WHERE reply LIKE '%$q%')
    ORDER BY tweets.id DESC");

// 取り出した行を1行ずつ読む
while ($row = $result->fetch_assoc()) {
    // 投稿1つぶんの白い箱を始める
    echo '<div class="card">';

    // 名前と投稿の中身を画面に出す
    echo htmlspecialchars($row["first_name"]);
    echo " ";
    echo htmlspecialchars($row["last_name"]);
    echo "<br>";
    echo htmlspecialchars($row["tweet"]);
    echo "<br>";

    // この投稿についたコメントと、コメントした人の名前を取り出す
    // 自分のコメントを太字にするため、誰が書いたコメントか（user_id）も取り出す
    $tweet_id = $row["id"];
    $replys = $db->query("SELECT replys.reply,replys.user_id,users.first_name,users.last_name FROM replys
        JOIN users ON replys.user_id = users.id
        WHERE replys.tweet_id = '$tweet_id'");

    // 取り出したコメントを1つずつ画面に出す
    while ($reply_row = $replys->fetch_assoc()) {
        // ログインしていて、自分のコメントなら太字を始める
        if (isset($_SESSION["id"]) && $reply_row["user_id"] === $_SESSION["id"]) {
            echo "<strong>";
        }

        // コメントした人の名前と、コメントの中身を出す
        echo "コメント：";
        echo htmlspecialchars($reply_row["first_name"]);
        echo " ";
        echo htmlspecialchars($reply_row["last_name"]);
        echo "：";
        echo htmlspecialchars($reply_row["reply"]);

        // 自分のコメントなら太字を閉じる
        if (isset($_SESSION["id"]) && $reply_row["user_id"] === $_SESSION["id"]) {
            echo "</strong>";
        }

        echo "<br>";
    }

    // ログインしている人にだけ、コメントするリンクを出す
    if (isset($_SESSION["id"])) {
        echo '<a href="reply_add.php?tweet_id=' . htmlspecialchars($row["id"]) . '">コメントする</a>';
        echo "<br>";
    }

    // 投稿1つぶんの白い箱を閉じる
    echo '</div>';
}

// 中身を入れる箱を閉じる
echo '</main>';
?>
