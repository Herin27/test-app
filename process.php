<?php
include 'config.php';

// ૧. ટાસ્ક એડ કરવા માટે
if (isset($_POST['add_task'])) {
    $title = clean($_POST['title']);
    $project = clean($_POST['project_name']);
    $priority = clean($_POST['priority']);
    $details = clean($_POST['details']);
    $target_user_id = (int)$_POST['assigned_uid'];

    $stmt = $conn->prepare("INSERT INTO app_tasks (project_name, assigned_uid, task_title, task_details, task_priority, task_status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sisss", $project, $target_user_id, $title, $details, $priority);
    $stmt->execute();
    header("Location: index.php?status=success");
    exit();
}

// ૨. ટાસ્ક કમ્પ્લીટ કરવા માટે
if (isset($_GET['complete'])) {
    $tid = (int)$_GET['complete'];
    $conn->query("UPDATE app_tasks SET task_status='completed' WHERE task_id=$tid");
    header("Location: index.php?msg=done");
    exit();
}

// ૩. ટાસ્ક ડિલીટ કરવા માટે
if (isset($_GET['delete'])) {
    if ($_SESSION['user']['user_role'] === 'admin') {
        $tid = (int)$_GET['delete'];
        $conn->query("DELETE FROM app_tasks WHERE task_id=$tid");
        header("Location: index.php?msg=deleted");
    }
    exit();
}

// --- નવો યુઝર (Member) ઉમેરવા માટે ---
if (isset($_POST['add_member'])) {
    if ($_SESSION['user']['user_role'] === 'admin') {
        $name = clean($_POST['full_name']);
        $email = clean($_POST['user_email']);
        $pass = clean($_POST['user_pass']); // સિક્યોરિટી માટે સાદો પાસવર્ડ
        $role = clean($_POST['user_role']);

        // ઈમેલ ડુપ્લીકેટ છે કે નહીં તે ચેક કરો
        $check = $conn->query("SELECT * FROM users_list WHERE user_email='$email'");
        if ($check->num_rows > 0) {
            header("Location: index.php?view=team&msg=EmailExists");
        } else {
            $stmt = $conn->prepare("INSERT INTO users_list (full_name, user_email, user_pass, user_role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $pass, $role);
            
            if ($stmt->execute()) {
                header("Location: index.php?view=team&status=UserAdded");
            }
        }
        $stmt->close();
    }
    exit();
}
?>