<?php
session_start();
include 'db.php';

if(isset($_POST['id']) && isset($_SESSION['user_id'])){
    $id = intval($_POST['id']);
    $user_id = $_SESSION['user_id'];

    // Check current status first
    $stmt = $conn->prepare("SELECT status FROM tasks WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $task = $result->fetch_assoc();

    if($task){
        $newStatus = ($task['status'] == 'pending') ? 'completed' : 'pending';

        $update = $conn->prepare("UPDATE tasks SET status=? WHERE id=? AND user_id=?");
        $update->bind_param("sii", $newStatus, $id, $user_id);
        $update->execute();

        echo $newStatus; // return actual status
    } else {
        echo "error";
    }
}
?>