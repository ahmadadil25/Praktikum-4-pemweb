<?php

require_once 'config/Database.php';

$database = new Database();
$conn = $database->getConnection();

$stmt = $conn->query("SELECT * FROM todos ORDER BY created_at DESC");
$todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="text-slate-800 antialiased pb-20 md:pb-8">

    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <i class="fa-solid fa-check-double text-indigo-600 text-2xl"></i>
                    <span class="font-bold text-xl tracking-tight text-slate-800">TaskFlow</span>
                </div>
                <div class="hidden md:block">
                    <a href="create.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium inline-flex items-center gap-2 btn-animate ripple-btn">
                        <i class="fa-solid fa-plus"></i> Tambah Tugas
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 relative overflow-x-hidden">
        
        <?php if (count($todos) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($todos as $todo): ?>
                    <?php $isDone = $todo['status'] === 'selesai'; ?>
                    
                    <div id="todo-card-<?= $todo['id'] ?>" class="animate-stagger card-transition bg-white p-5 rounded-xl shadow-sm border border-slate-100 card-hover flex flex-col justify-between h-full relative overflow-hidden <?= $isDone ? 'opacity-75 bg-slate-50' : '' ?>">
                        
                        <div class="absolute top-0 left-0 w-1 h-full <?= $isDone ? 'bg-emerald-500' : 'bg-amber-400' ?>"></div>

                        <div class="pl-2">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-start gap-3 w-full">
                                    <form action="update_status.php" method="POST" class="mt-1">
                                        <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                                        <input type="checkbox" onChange="this.form.submit()" class="custom-checkbox" <?= $isDone ? 'checked' : '' ?>>
                                    </form>
                                    <h3 class="font-semibold text-lg leading-tight <?= $isDone ? 'text-strike' : 'text-slate-800 text-normal' ?>">
                                        <?= htmlspecialchars($todo['title']) ?>
                                    </h3>
                                </div>
                            </div>

                            <?php if(!empty($todo['description'])): ?>
                                <p class="text-sm text-slate-500 mb-4 line-clamp-3 <?= $isDone ? 'text-strike' : '' ?>">
                                    <?= nl2br(htmlspecialchars($todo['description'])) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between pl-2">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full <?= $isDone ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                                <?= $isDone ? '<i class="fa-solid fa-check mr-1"></i> Selesai' : '<i class="fa-solid fa-clock mr-1"></i> Pending' ?>
                            </span>
                            
                            <div class="flex gap-2">
                                <a href="edit.php?id=<?= $todo['id'] ?>" class="text-slate-400 hover:text-indigo-600 transition-colors p-2" title="Edit">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>
                                <button type="button" onclick="confirmDelete(<?= $todo['id'] ?>)" class="text-slate-400 hover:text-red-500 transition-colors p-2" title="Hapus">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="flex flex-col items-center justify-center py-16 px-4 text-center bg-white rounded-2xl border border-dashed border-slate-300">
                <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-300 mb-4 animate-bounce" style="animation-duration: 3s;">
                    <i class="fa-solid fa-clipboard-list text-4xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-700 mb-2">Belum ada tugas</h3>
                
                <p class="text-slate-500 max-w-sm hidden md:block">
                    Mulai atur jadwalmu. Klik tombol <strong>+ Tambah</strong> di kanan atas untuk membuat tugas pertama.
                </p>
                <p class="text-slate-500 max-w-sm block md:hidden">
                    Mulai atur jadwalmu. Tekan tombol <strong>+</strong> di sudut kanan bawah untuk membuat tugas pertama.
                </p>
            </div>
        <?php endif; ?>
    </main>

    <a href="create.php" class="fab shadow-lg">
        <i class="fa-solid fa-plus"></i>
    </a>

</body>
</html>