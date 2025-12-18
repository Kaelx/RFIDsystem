<?php
require_once '../db_connect.php';
require_once '../response.php';
require_once '../config.php';
require_once '../api_key.php';


// Validate API key if required
if (API_KEY_REQUIRED) {
    $validator = new ApiKeyValidator();
    $validator->validate();
}

$db = new Database();
$conn = $db->connect();

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            // Check if searching by RFID or ID
            if(isset($_GET['rfid'])) {
                $rfid = $conn->real_escape_string($_GET['rfid']);
                
                $sql = "SELECT s.id, s.fname, s.mname, s.lname, s.sname, s.gender, s.school_id, r.role_name, p.prog_name, d.dept_name, null as employee_type, s.rfid, s.img_path, 'student' as source_table
                        FROM students s
                        LEFT JOIN role r ON s.role_id = r.id
                        LEFT JOIN program p ON s.prog_id = p.id
                        LEFT JOIN department d ON p.dept_id = d.id
                        WHERE s.rfid = '$rfid' AND s.status = 0
                        
                        UNION
                        
                        SELECT e.id, e.fname, e.mname, e.lname, e.sname, e.gender, e.school_id, r.role_name, null as prog_name, null as dept_name, et.employee_type, e.rfid, e.img_path, 'employee' as source_table
                        FROM employees e
                        LEFT JOIN role r ON e.role_id = r.id
                        LEFT JOIN employee_type et ON e.employee_type_id = et.id
                        WHERE e.rfid = '$rfid' AND e.status = 0
                        
                        UNION
                        
                        SELECT v.id, v.fname, v.mname, v.lname, v.sname, v.gender, null as school_id, r.role_name, null as prog_name, null as dept_name, null as employee_type, v.rfid, v.img_path, 'visitor' as source_table
                        FROM visitors v
                        LEFT JOIN role r ON v.role_id = r.id
                        WHERE v.rfid = '$rfid' AND v.status = 0
                        
                        UNION
                        
                        SELECT cv.id, cv.fname, cv.mname, cv.lname, cv.sname, cv.gender, null as school_id, r.role_name, null as prog_name, null as dept_name, null as employee_type, cv.rfid, cv.img_path, 'vendor' as source_table
                        FROM vendors cv
                        LEFT JOIN role r ON cv.role_id = r.id
                        WHERE cv.rfid = '$rfid' AND cv.status = 0";
                
                $result = $conn->query($sql);
                
                if($result && $result->num_rows > 0) {
                    $person = $result->fetch_assoc();
                    Response::success($person, 'Person found');
                } else {
                    Response::notFound('No person found with this RFID');
                }
                
            }else {
                // Get all people (all types combined)
                $sql = "SELECT s.id, s.fname, s.mname, s.lname, s.sname, s.gender, s.school_id, r.role_name, p.prog_name, d.dept_name, null as employee_type, s.rfid, s.img_path, 'student' as source_table
                        FROM students s
                        LEFT JOIN role r ON s.role_id = r.id
                        LEFT JOIN program p ON s.prog_id = p.id
                        LEFT JOIN department d ON p.dept_id = d.id
                        WHERE s.status = 0
                        
                        UNION
                        
                        SELECT e.id, e.fname, e.mname, e.lname, e.sname, e.gender, e.school_id, r.role_name, null as prog_name, null as dept_name, et.employee_type, e.rfid, e.img_path, 'employee' as source_table
                        FROM employees e
                        LEFT JOIN role r ON e.role_id = r.id
                        LEFT JOIN employee_type et ON e.employee_type_id = et.id
                        WHERE e.status = 0
                        
                        UNION
                        
                        SELECT v.id, v.fname, v.mname, v.lname, v.sname, v.gender, null as school_id, r.role_name, null as prog_name, null as dept_name, null as employee_type, v.rfid, v.img_path, 'visitor' as source_table
                        FROM visitors v
                        LEFT JOIN role r ON v.role_id = r.id
                        WHERE v.status = 0
                        
                        UNION
                        
                        SELECT cv.id, cv.fname, cv.mname, cv.lname, cv.sname, cv.gender, null as school_id, r.role_name, null as prog_name, null as dept_name, null as employee_type, cv.rfid, cv.img_path, 'vendor' as source_table
                        FROM vendors cv
                        LEFT JOIN role r ON cv.role_id = r.id
                        WHERE cv.status = 0
                        ORDER BY fname, lname";
                
                $result = $conn->query($sql);
                
                if($result) {
                    $people = $result->fetch_all(MYSQLI_ASSOC);
                    Response::success($people, 'All people retrieved successfully');
                } else {
                    Response::serverError('Failed to retrieve people');
                }
            }
            break;
            
        default:
            Response::error('Method not allowed', 405);
    }
    
} catch (Exception $e) {
    Response::serverError($e->getMessage());
}