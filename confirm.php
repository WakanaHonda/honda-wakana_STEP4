<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
</head>

<body>

    <h1>入力内容確認</h1>
    <?php
    $name = $_POST['name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $question = $_POST['question'];
    $gender = $_POST['gender'];
    $name_error = "";
    $age_error = "";
    $phone_error = "";
    $email_error = "";
    $address_error = "";


    if (empty($name)) {
        $name_error = "名前を入力してください。";
    } elseif (!preg_match("/^[ぁ-んァ-ヶー一-龠a-zA-Z]+$/u", $name)) {
        $name_error = "名前はひらがな、カタカナ、漢字、英字のみ使用できます。";
    }
    if ($age === "") {
        $age_error = "年齢を入力してください。<br>";
    } elseif ($age < 0 || $age > 150) {
        $age_error = "年齢は0から150の間で入力してください。<br>";
    }
    if (empty($phone)) {
        $phone_error = "電話番号を入力してください。";
    } elseif (!preg_match("/^[0-9-]+$/", $phone)) {
        $phone_error = "電話番号は半角数字とハイフンのみ使用できます。";
    }
    if (empty($email)) {
        $email_error = "メールアドレスを入力してください。";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_error = "メールアドレスの形式が正しくありません。";
    }
    if (empty($address)) {
        $address_error = "住所を入力してください。";
    } elseif (!preg_match("/^[ぁ-んァ-ヶー一-龠a-zA-Z0-9-]+$/u", $address)) {
        $address_error = "住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます。";
    }
    ?>

    <p>名前:
        <?php
        if ($name_error == "") {
            echo $name;
        } else {
            echo $name_error;
        }
        ?>
    </p>

    <p>年齢:
        <?php
        if ($age_error == "") {
            echo $age;
        } else {
            echo $age_error;
        }
        ?>
    </p>

    <p>電話番号:
        <?php
        if ($phone_error == "") {
            echo $phone;
        } else {
            echo $phone_error;
        }
        ?>
    </p>

    <p>メールアドレス:
        <?php
        if ($email_error == "") {
            echo $email;
        } else {
            echo $email_error;
        }
        ?>
    </p>

    <p>住所:
        <?php
        if ($address_error == "") {
            echo $address;
        } else {
            echo $address_error;
        }
        ?>
    </p>

    <p>質問:
        <?php echo $question; ?>
    </p>

    <p>性別:
        <?php echo $gender; ?>
    </p>

</body>

</html>