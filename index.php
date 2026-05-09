<?php 
/**
 * Project: Ethara.AI Internal Task System
 * Developer: Herin Patel
 * Description: Core Dashboard with Role-Based Access Control
 */
include 'config.php'; 

// Auth Check
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$sessionUser = $_SESSION['user'];
$adminPrivilege = ($sessionUser['user_role'] === 'admin');
$currentScope = $_GET['view'] ?? 'dashboard';

// Logic to fetch system data based on role
if ($adminPrivilege) {
    // Admin Perspective: Fetching global metrics
    $dashboardData = $conn->query("SELECT 
        (SELECT COUNT(*) FROM app_tasks) as total_count,
        (SELECT COUNT(*) FROM app_tasks WHERE task_status='pending') as pending_count,
        (SELECT COUNT(*) FROM users_list) as team_size")->fetch_assoc();
    
    $workloadQuery = "SELECT t.*, u.full_name as assigned_member 
                      FROM app_tasks t 
                      INNER JOIN users_list u ON t.assigned_uid = u.user_id 
                      ORDER BY t.created_on DESC";
} else {
    // User Perspective: Individual queue
    $myId = (int)$sessionUser['user_id'];
    $dashboardData = $conn->query("SELECT 
        (SELECT COUNT(*) FROM app_tasks WHERE assigned_uid='$myId') as total_count,
        (SELECT COUNT(*) FROM app_tasks WHERE assigned_uid='$myId' AND task_status='pending') as pending_count,
        (SELECT COUNT(*) FROM app_tasks WHERE assigned_uid='$myId' AND task_status='completed') as done_count")->fetch_assoc();
    
    $workloadQuery = "SELECT t.* FROM app_tasks t WHERE t.assigned_uid='$myId' ORDER BY t.created_on DESC";
}

$activeWorkload = $conn->query($workloadQuery);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ethara Console | <?php echo ucfirst($currentScope); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-[#F8FAFC] flex h-screen text-slate-700">

    <aside class="w-64 bg-[#0F172A] text-slate-300 flex-shrink-0 flex flex-col border-r border-slate-800">
        <div class="p-8 border-b border-slate-800">
            <h1 class="text-xl font-black text-white tracking-tight flex items-center gap-2">
                <span class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-xs">E</span>
                ETHARA<span class="font-normal text-indigo-400">.AI</span>
            </h1>
        </div>

        <div class="flex-1 px-4 py-6 space-y-6">
            <div>
                <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">Main Menu</p>
                <nav class="space-y-1">
                    <a href="index.php"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo ($currentScope == 'dashboard') ? 'bg-indigo-600/10 text-indigo-400 font-bold' : 'hover:bg-slate-800'; ?>">
                        <i class="fa fa-chart-pie text-sm"></i> Overview
                    </a>
                    <?php if($adminPrivilege): ?>
                    <a href="index.php?view=projects"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo ($currentScope == 'projects') ? 'bg-indigo-600/10 text-indigo-400 font-bold' : 'hover:bg-slate-800'; ?>">
                        <i class="fa fa-folder-open text-sm"></i> Projects
                    </a>
                    <a href="index.php?view=team"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo ($currentScope == 'team') ? 'bg-indigo-600/10 text-indigo-400 font-bold' : 'hover:bg-slate-800'; ?>">
                        <i class="fa fa-user-group text-sm"></i> Engineering Team
                    </a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>

        <div class="p-6 border-t border-slate-800">
            <div class="flex items-center gap-3 p-3 bg-slate-800/50 rounded-2xl mb-4">
                <div class="w-10 h-10 bg-indigo-500 text-white rounded-xl flex items-center justify-center font-black">
                    <?php echo strtoupper(substr($sessionUser['full_name'], 0, 1)); ?>
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-bold text-white truncate"><?php echo $sessionUser['full_name']; ?></p>
                    <p class="text-[10px] text-slate-500 uppercase"><?php echo $sessionUser['user_role']; ?> account</p>
                </div>
            </div>
            <a href="logout.php"
                class="text-xs text-red-400/80 hover:text-red-400 flex items-center gap-2 px-3 py-2 transition-all"><i
                    class="fa fa-power-off"></i> Terminate Session</a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-y-auto">
        <header
            class="bg-white/80 backdrop-blur-md border-b border-slate-200 px-10 py-5 flex justify-between items-center sticky top-0 z-20">
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">
                <?php 
                    if($currentScope == 'team') echo "Global Team Directory";
                    elseif($currentScope == 'projects') echo "Project Lifecycle Management";
                    else echo $adminPrivilege ? "System Control Panel" : "My Active Sprint";
                ?>
            </h2>
            <div class="flex items-center gap-6">
                <?php if($adminPrivilege): ?>
                <button onclick="toggleModal('taskModal')"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-lg shadow-indigo-100 transition-all active:scale-95">
                    <i class="fa fa-plus-circle mr-2"></i> NEW ASSIGNMENT
                </button>
                <?php endif; ?>

            </div>
        </header>

        <div class="p-10 space-y-10">

            <?php if(isset($_GET['status']) || isset($_GET['msg'])): ?>
            <div
                class="bg-emerald-50 border border-emerald-100 p-4 rounded-2xl flex items-center gap-3 text-emerald-700 text-sm font-medium">
                <i class="fa fa-circle-check text-lg"></i> Action executed successfully. Local database synchronized.
            </div>
            <?php endif; ?>

            <?php if($currentScope == 'dashboard'): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div
                    class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm group hover:shadow-md transition-all">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">Inventory Total</p>
                    <div class="flex items-end gap-3">
                        <h3 class="text-4xl font-black text-slate-800">
                            <?php echo str_pad($dashboardData['total_count'], 2, '0', STR_PAD_LEFT); ?></h3>
                        <span class="text-xs text-slate-400 mb-1">Items</span>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm border-l-4 border-l-amber-500">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 text-amber-600">
                        Pending Execution</p>
                    <div class="flex items-end gap-3 text-amber-700">
                        <h3 class="text-4xl font-black">
                            <?php echo str_pad($dashboardData['pending_count'], 2, '0', STR_PAD_LEFT); ?></h3>
                        <span class="text-xs mb-1 opacity-70 italic">Require Action</span>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm border-l-4 border-l-emerald-500">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 text-emerald-600">
                        Efficiency Status</p>
                    <h3 class="text-4xl font-black text-slate-800">
                        <?php echo $adminPrivilege ? str_pad($dashboardData['team_size'], 2, '0', STR_PAD_LEFT) : str_pad($dashboardData['done_count'], 2, '0', STR_PAD_LEFT); ?>
                    </h3>
                </div>
            </div>
            <?php endif; ?>

            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden min-h-[400px]">

                <?php if($currentScope == 'team' && $adminPrivilege): ?>
                <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                    <h4 class="font-black text-slate-800 text-sm italic">Authorized Engineers</h4>
                    <button onclick="toggleModal('userModal')"
                        class="text-[10px] font-bold bg-slate-100 px-4 py-2 rounded-lg hover:bg-emerald-600 hover:text-white transition-all">+
                        REGISTER MEMBER</button>
                </div>
                <table class="w-full text-left">
                    <thead
                        class="bg-slate-50/50 text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-5">Identity</th>
                            <th class="px-8 py-5">Communication</th>
                            <th class="px-8 py-5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm">
                        <?php $team = $conn->query("SELECT * FROM users_list"); 
                              while($t = $team->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-8 py-5">
                                <p class="font-bold text-slate-700"><?php echo $t['full_name']; ?></p>
                                <span
                                    class="text-[10px] text-slate-400 italic font-mono uppercase tracking-tighter"><?php echo $t['user_role']; ?>
                                    privs</span>
                            </td>
                            <td class="px-8 py-5 text-slate-500 font-mono text-xs"><?php echo $t['user_email']; ?></td>
                            <td class="px-8 py-5 text-center"><span
                                    class="w-2 h-2 bg-emerald-500 rounded-full inline-block"></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <?php elseif($currentScope == 'projects' && $adminPrivilege): ?>
                <div class="p-8 border-b border-slate-50">
                    <h4 class="font-black text-slate-800 text-sm italic">Enterprise Project Allocation</h4>
                </div>
                <table class="w-full text-left">
                    <thead
                        class="bg-slate-50/50 text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-5">System Domain</th>
                            <th class="px-8 py-5 text-center">Active Load</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php $projs = $conn->query("SELECT project_name, COUNT(*) as load_val FROM app_tasks GROUP BY project_name");
                              while($p = $projs->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-8 py-5 font-bold text-slate-700"><?php echo strtoupper($p['project_name']); ?>
                            </td>
                            <td class="px-8 py-5 text-center"><span
                                    class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-xs font-black italic"><?php echo $p['load_val']; ?>
                                    Tasks</span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <?php else: ?>
                <table class="w-full text-left border-collapse">
                    <thead
                        class="bg-slate-50/50 text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-5">Module</th>
                            <th class="px-8 py-5">Requirement Details</th>
                            <?php if($adminPrivilege): ?> <th class="px-8 py-5">Assignee</th> <?php endif; ?>
                            <th class="px-8 py-5 text-center">Urgency</th>
                            <th class="px-8 py-5 text-center">Status</th>
                            <th class="px-8 py-5 text-right">Control</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php while($row = $activeWorkload->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50/50 transition-all">
                            <td class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase italic">
                                <?php echo $row['project_name']; ?></td>
                            <td class="px-8 py-5">
                                <p class="text-sm font-bold text-slate-700 mb-1"><?php echo $row['task_title']; ?></p>
                                <p class="text-[10px] text-slate-400 italic line-clamp-1 max-w-xs">
                                    <?php echo $row['task_details']; ?></p>
                            </td>
                            <?php if($adminPrivilege): ?> <td class="px-8 py-5 text-xs font-bold text-slate-500">
                                <?php echo $row['assigned_member']; ?></td> <?php endif; ?>
                            <td class="px-8 py-5 text-center">
                                <span
                                    class="text-[9px] font-black px-3 py-1 rounded-md border-2 <?php echo ($row['task_priority'] == 'Critical' || $row['task_priority'] == 'High') ? 'border-red-100 text-red-500 bg-red-50/30' : 'border-slate-100 text-slate-500'; ?> uppercase tracking-tighter">
                                    <?php echo $row['task_priority']; ?>
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span
                                    class="px-2 py-1 rounded-md text-[9px] font-black uppercase <?php echo $row['task_status'] == 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'; ?>">
                                    <?php echo $row['task_status']; ?>
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right flex justify-end gap-3">
                                <?php if($row['task_status'] == 'pending'): ?>
                                <a href="process.php?complete=<?php echo $row['task_id']; ?>"
                                    class="text-emerald-500 hover:scale-110 transition p-2 bg-emerald-50 rounded-lg"><i
                                        class="fa fa-circle-check"></i></a>
                                <?php endif; ?>
                                <?php if($adminPrivilege): ?>
                                <a href="process.php?delete=<?php echo $row['task_id']; ?>"
                                    onclick="return confirm('Archive record?')"
                                    class="text-red-400 hover:scale-110 transition p-2 bg-red-50 rounded-lg"><i
                                        class="fa fa-trash-can"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php if($adminPrivilege): ?>
    <div id="taskModal"
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center z-[100] p-6 transition-all">
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl p-10">
            <h3 class="text-2xl font-black text-slate-800 mb-8 tracking-tighter italic">Sprint Configuration</h3>
            <form action="process.php" method="POST" class="space-y-5 text-xs">
                <input type="text" name="project_name" required placeholder="Project Domain (e.g. LLM Engine)"
                    class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold">
                <select name="assigned_uid" required
                    class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold appearance-none">
                    <option value="">-- Choose Member --</option>
                    <?php $users = $conn->query("SELECT user_id, full_name FROM users_list WHERE user_role='user'");
                    while($u = $users->fetch_assoc()) echo "<option value='{$u['user_id']}'>{$u['full_name']}</option>"; ?>
                </select>
                <input type="text" name="title" required placeholder="Objective Summary"
                    class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold">
                <textarea name="details" rows="3" placeholder="Requirement context..."
                    class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold"></textarea>
                <div class="grid grid-cols-2 gap-4">
                    <select name="priority" class="p-4 bg-slate-50 border-none rounded-2xl font-black italic">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                        <option value="Critical">Critical</option>
                    </select>
                    <button type="submit" name="add_task"
                        class="bg-indigo-600 text-white rounded-2xl font-black uppercase tracking-widest">Execute</button>
                </div>
            </form>
        </div>
    </div>

    <div id="userModal"
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center z-[100] p-6 transition-all">
        <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl p-10 text-center">
            <h3 class="text-xl font-black text-slate-800 mb-2 italic">Add Engineer</h3>
            <p class="text-xs text-slate-400 mb-8 font-medium">Registering a new system resource</p>
            <form action="process.php" method="POST" class="space-y-4">
                <input type="text" name="full_name" required placeholder="Identity Name"
                    class="w-full p-4 bg-slate-50 border-none rounded-2xl text-xs font-bold">
                <input type="email" name="user_email" required placeholder="Organization Email"
                    class="w-full p-4 bg-slate-50 border-none rounded-2xl text-xs font-bold">
                <input type="password" name="user_pass" required placeholder="Access Key"
                    class="w-full p-4 bg-slate-50 border-none rounded-2xl text-xs font-bold">
                <select name="user_role" class="w-full p-4 bg-slate-50 border-none rounded-2xl text-xs font-black">
                    <option value="user">Standard Agent</option>
                    <option value="admin">Root Admin</option>
                </select>
                <button type="submit" name="add_member"
                    class="w-full bg-emerald-600 text-white py-5 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-emerald-50 transition-all active:scale-95">Register
                    System Member</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script>
    function toggleModal(id) {
        const m = document.getElementById(id);
        if (m) {
            m.classList.toggle('hidden');
            m.classList.toggle('flex');
        }
    }
    </script>
</body>

</html>