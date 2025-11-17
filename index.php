<?php
$db = "db.txt";

$tasks = file_exists($db) ? file($db, FILE_IGNORE_NEW_LINES) : [];

if (isset($_POST['add'])) {
    $newTask = trim($_POST['task']);
    if ($newTask != "") {
        file_put_contents($db, $newTask . "||0\n", FILE_APPEND);
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    unset($tasks[$id]);
    file_put_contents($db, implode("\n", $tasks) . "\n");
    header("Location: index.php");
    exit;
}

if (isset($_GET['done'])) {
    $id = $_GET['done'];
    list($text, $status) = explode("||", $tasks[$id]);
    $tasks[$id] = $text . "||1";
    file_put_contents($db, implode("\n", $tasks) . "\n");
    header("Location: index.php");
    exit;
}

if (isset($_GET['undo'])) {
    $id = $_GET['undo'];
    list($text, $status) = explode("||", $tasks[$id]);
    $tasks[$id] = $text . "||0";
    file_put_contents($db, implode("\n", $tasks) . "\n");
    header("Location: index.php");
    exit;
}

if (isset($_GET['clear'])) {
    file_put_contents($db, "");
    header("Location: index.php");
    exit;
}

if (isset($_POST['send_message'])) {
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name != "" && $surname != "" && $email != "" && $message != "") {
        file_put_contents($db, "\nCONTACT: $name $surname || $email || $message\n", FILE_APPEND);
        $contact_output = "$name $surname: $message";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
    <style>
        body { font-family: Arial; max-width: 700px; margin: 30px auto; }
        .done { text-decoration: line-through; color: #888; }
        a { margin-left: 10px; }
        input[type=text], input[type=email], textarea { width: 98%; padding: 10px; }
        button { padding: 10px 20px; margin-top: 10px; }
    </style>
</head>

<body>

<h1>To-Do List (db.txt)</h1>

<form method="post">
    <input type="text" name="task" placeholder="Yeni tapşırıq əlavə et...">
    <button type="submit" name="add">Əlavə et</button>
    <a href="?clear">Hamısını sil</a>
</form>

<hr>

<?php foreach ($tasks as $id => $row):
    if (trim($row) == "") continue;
    list($text, $status) = explode("||", $row);
    ?>
    <div>
        <span class="<?= $status == 1 ? 'done' : '' ?>"><?= htmlspecialchars($text) ?></span>

        <?php if ($status == 0): ?>
            <a href="?done=<?= $id ?>">[Bitir]</a>
        <?php else: ?>
            <a href="?undo=<?= $id ?>">[Geri al]</a>
        <?php endif; ?>

        <a href="?delete=<?= $id ?>">[Sil]</a>
    </div>
<?php endforeach; ?>

<hr><br>

<h2>Əlaqə Formu</h2>

<form method="post">
    <input type="text" name="name" placeholder="Ad" style="width:48%; display:inline-block;">
    <input type="text" name="surname" placeholder="Soyad" style="width:48%; display:inline-block;"><br><br>

    <input type="email" name="email" placeholder="Email"><br><br>

    <textarea name="message" placeholder="Mesaj" style="height:150px;"></textarea><br><br>

    <button type="submit" name="send_message">Göndər</button>
</form>

<?php if (!empty($contact_output)): ?>
    <p><b><?= htmlspecialchars($contact_output) ?></b></p>
<?php endif; ?>

</body>
</html>
