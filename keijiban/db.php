<?php
// 自分の PC の MySQL に root（パスワードなし）で入り、twitter の DB につないで $db に入れる
$db = new mysqli("127.0.0.1", "root", "", "twitter");
