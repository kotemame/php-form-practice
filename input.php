<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ユーザー登録 - 入力</title>
</head>

<body>
    <div class="container">
        <h1>ユーザー登録（1/3）入力</h1>
        <form action="confirm.php" method="post">
            <p>
                <label>お名前：</label>
                <input type="text" id="name" name="name" required>
            </p>

            <p>
                <label>メールアドレス：</label>
                <input type="email" id="email" name="email" required>
            </p>
            <p>
                <label>年齢：</label>
                <input type="number" id="age" name="age" min="0" max="120" required>
            </p>


            <button type="submit">確認画面へ</button>
        </form>
    </div>
</body>

</html>