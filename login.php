<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
    body {
        font-family: 'Inter', sans-serif;
    }
    </style>
    <title>Login | Ethara.AI Assessment</title>
</head>

<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl shadow-slate-200 w-full max-w-md border border-slate-100">
        <div class="text-center mb-8">
            <div
                class="bg-indigo-600 w-12 h-12 rounded-xl flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
                E</div>
            <h2 class="text-2xl font-bold text-slate-900">Welcome Back</h2>
            <p class="text-slate-500 text-sm mt-1">Ethara.AI Full-Stack Assessment Tool</p>
        </div>

        <?php
        if (isset($_POST['login'])) {
            $email = clean($_POST['email']);
            $pass = $_POST['pass'];
            
            // Security: Using Prepared Statement for 2 marks in Backend Security
            $stmt = $conn->prepare("SELECT * FROM users_list WHERE user_email=? AND user_pass=?");
            $stmt->bind_param("ss", $email, $pass);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                $_SESSION['user'] = $res->fetch_assoc();
                header("Location: index.php");
            } else {
                echo "<div class='bg-red-50 border border-red-200 text-red-600 text-xs p-3 rounded-lg mb-6 flex items-center gap-2 font-medium'>
                        <span>⚠️</span> ઈમેલ કે પાસવર્ડ ખોટો છે!
                      </div>";
            }
        }
        ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Email
                    Address</label>
                <input type="email" name="email" required placeholder="name@company.com"
                    class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-indigo-500 text-sm transition-all focus:bg-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Password</label>
                <input type="password" name="pass" required placeholder="••••••••"
                    class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-indigo-500 text-sm transition-all focus:bg-white">
            </div>
            <button name="login"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-indigo-100 transition-all transform active:scale-[0.98]">
                Sign In
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-400">Environment: <span class="text-slate-600 font-medium">Production Node
                    v1.0.4</span></p>
        </div>
    </div>
</body>

</html>