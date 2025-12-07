<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do-List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="todo-container">
        <h1>To-Do-List</h1>
        <form action="<?= htmlspecialchars($_SERVER ['PHP_SELF'])?>" class="todo-form" method="post">
            <input type="text" name="task" id="task" placeholder="tambhkan tugas baru ...">
            <button name="add"  type="submit">tambah</button>
        </form>

        <?php 
        // mulai session
        session_start();

        // inisialisasi array unutk daftar todos jika belum ada
        if (!isset($_SESSION['task'])){
            $_SESSION['task'] = [];
        }

        // jika ada form yang di submit maka kita akan menambahan task todo ke daftar todos
        if (isset($_POST['add'])){
            $task = trim($_POST['task']);
            if (!empty($task)){
                //menambahkan task ke session array todos
                $_SESSION['task'][] = $task;
            }

            //redirrect unutk menghindari resubmission saat refresh
            header("Location: ". htmlspecialchars($_SERVER['PHP_SELF']));
            exit();
        }

        // jika ada request unutk menghapus task
        if (isset($_POST['delete'])){
            $index_to_delete = $_POST['delete'];
            if(isset($_SESSION['task'])){
                unset($_SESSION['task'][$index_to_delete]);

                // reset index array setelah epenghapusan

                $_SESSION['task'] = array_values
                ($_SESSION['task']);
            }
            header("Location: ". htmlspecialchars($_SERVER['PHP_SELF']));
            exit();
        }

        ?>

        <ul class="todo-list">
            <?php foreach ($_SESSION['task'] as 
            $index => $task): ?>
            <li>
                <?= htmlspecialchars($task) ?>
                <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" style="display: inline;">
                    <input type="hidden" name="delete" value="<?= $index ?>">
                    <button type="submit" class="delete-btn">hapus</button>
                </form>
            </li>
            <?php endforeach; ?>
        </ul>

    </div>
</body>
</html>