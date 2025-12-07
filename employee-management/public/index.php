<?php 
    require_once '../config/database.php';
    include '../includes/header.php';

// querr untuk mendaatkan data dari table employees

    $sql = "SELECT * FROM employees";
    $stmt = $pdo->query($sql);
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC)

?>

<a href="create.php" class="bg-blue-500 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded mb-4 inline-block"> Tambah karyawan</a>
<table class="min-w-full bg-white">
    <thead class="bg-gray-800 text-white">
        <tr>
            <th class="w-1/3 px-4 py-2">nama </th>
            <th class="w-1/3 px-4 py-2">alamat </th>
            <th class="w-1/3 px-4 py-2">Gaji</th>
            <th class="px-4 py-2">Aksi</th>
        </tr>
    </thead>
    <tbody class="text-gray-700">
    <?php foreach($employees as $employee): ?>
        <tr>
        <td class="border px-4 py-2">
            <?= $employee['name'] ?>
        </td>
        <td class="border px-4 py-2">
            <?= $employee['address'] ?>
        </td>
        <td class="border px-4 py-2">
            <?= $employee['salary'] ?>
        </td>
        <td class="border px-2 py-1 flex gap-2">
            <a class="bg-yellow-500 hover:bg-yellow-800 text white py-1 px-2 rounded" href="update.php?id=<?= $employee['id'] ?>">Edit</a>
        </td>
        <td class="border px-2 py-1 flex gap-2">
            <a class="bg-red-500 hover:bg-red-800 text white py-1 px-2 rounded" href="delete.php?id=<?= $employee['id'] ?>">Delete</a>
        </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>



<?php include '../includes/footer.php' ?>