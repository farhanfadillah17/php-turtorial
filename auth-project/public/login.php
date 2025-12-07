<?php
session_start();
require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];
   

    $sql = "SELECT id,password FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
    'username' => $username ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    //verify password form dengan password database

    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: dashboard.php');
        exit();
    }else{
        $error = " invalid username or pasword";
    }

}

?>

<?php include '../includes/header.php'?>
    <div class="w-full max-w-md bg-white rounde-lg shadow-md p-8">
        <h2 class="text-2-xl font-bold text-center mb-6">
            Login User
        </h2>
        <?php if(isset($error)): ?>
            <p class="text-red-500 text-center mb-6">
                <?= $error ?>
            </p>
        <?php endif; ?>
        <form action="login.php" method="POST" class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">
                    username
                </label>
                <input type="text" name="username" id="username" class="w-full border border-gray-300 rounded px-3 py-2" require>
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    password
                </label>
                <input type="password" name="password" id="password" class="w-full border border-gray-300 rounded px-3 py-2" require>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-800 text-white rounded-lg py-2 transition">Login</button>
        </form>
        <p class="mt-4 text-center text-sm">don't have an account <a href="register.php" class=" text-blue-500 hover:underline">register</a></p>
    </div>

<?php include '../includes/footer.php' ?>