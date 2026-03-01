<?php
include 'condb.php'; 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT * FROM employees ORDER BY emp_id DESC");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["success" => true, "data" => $result]);
    exit;
}

$action = $_POST['action'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {
    switch($action) {
        
        // --- ส่วนเพิ่มข้อมูล ---
        case 'add':
            $first_name = $_POST['first_name'];
            $last_name = $_POST['last_name'];
            $address = $_POST['address'];
            $phone = $_POST['phone']; 

            $filename = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $targetDir = "uploads/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                
                $filename = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $targetDir . $filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
            }

            $sql = "INSERT INTO employees (first_name, last_name, address, phone, image) 
                    VALUES (:first_name, :last_name, :address, :phone, :image)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':image', $filename);
            
            if ($stmt->execute()) {
                echo json_encode(["message" => "เพิ่มพนักงานสำเร็จ"]);
            } else {
                echo json_encode(["error" => "เพิ่มพนักงานล้มเหลว"]);
            }
            break;

       
        case 'update':
            $emp_id = $_POST['emp_id'];
            $first_name = $_POST['first_name'];
            $last_name = $_POST['last_name'];
            $address = $_POST['address'];
            $phone = $_POST['phone'];

            $update_image_sql = "";
            $filename = null;
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $targetDir = "uploads/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                
                $filename = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $targetDir . $filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
                
              
                $update_image_sql = ", image = :image";
            }

            $sql = "UPDATE employees 
                    SET first_name = :first_name, 
                        last_name = :last_name, 
                        address = :address, 
                        phone = :phone" . $update_image_sql . " 
                    WHERE emp_id = :emp_id";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':emp_id', $emp_id);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':phone', $phone);
            
            if ($filename !== null) {
                $stmt->bindParam(':image', $filename);
            }

            if ($stmt->execute()) {
                echo json_encode(["message" => "อัปเดตพนักงานสำเร็จ"]);
            } else {
                echo json_encode(["error" => "อัปเดตพนักงานล้มเหลว"]);
            }
            break;

        case 'delete':
            $emp_id = $_POST['emp_id'];
            $sql = "DELETE FROM employees WHERE emp_id = :emp_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':emp_id', $emp_id);
            if ($stmt->execute()) echo json_encode(["message" => "ลบสำเร็จ"]);
            break;
    }
}
?>