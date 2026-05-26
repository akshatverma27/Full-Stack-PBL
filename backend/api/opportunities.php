<?php
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once 'auth_check.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $cursor = $db->opportunities->find();
    $opportunities = [];
    foreach ($cursor as $doc) {
        $doc['id'] = (string) $doc['_id'];
        if (isset($doc['required_skills']) && is_array($doc['required_skills']) && !is_object($doc['required_skills'])) {
           $doc['required_skills'] = implode(',', (array)$doc['required_skills']);
        }
        unset($doc['_id']);
        $opportunities[] = $doc;
    }
    echo json_encode(["success" => true, "opportunities" => $opportunities]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['role'] === 'student') {
        http_response_code(403);
        echo json_encode(["error" => "Forbidden"]);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) $data = $_POST;

    $skills_array = [];
    if (!empty($data['required_skills'])) {
        $skills_array = array_values(array_filter(array_map('trim', explode(',', $data['required_skills']))));
    }

    $db->opportunities->insertOne([
        'title' => $data['title'] ?? '',
        'type' => $data['type'] ?? '',
        'deadline' => $data['deadline'] ?? '',
        'description' => $data['description'] ?? '',
        'required_skills' => $skills_array,
        'postedBy' => $_SESSION['userId'],
        'createdAt' => new MongoDB\BSON\UTCDateTime()
    ]);

    // Twilio Notification Logic
    require_once __DIR__ . '/../vendor/autoload.php';
    require_once 'twilio_config.php';
    
    if (!empty($skills_array)) {
        try {
            $httpClient = new \Twilio\Http\CurlClient([
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false
            ]);
            $twilio = new \Twilio\Rest\Client($twilio_sid, $twilio_token, null, null, $httpClient);
            $students = $db->users->find(['role' => 'student']);
            
            foreach ($students as $student) {
                if (empty($student['phone'])) continue;
                
                $studentId = (string) $student['_id'];
                $portfolio = $db->portfolios->findOne(['userId' => $studentId]);
                
                if ($portfolio && isset($portfolio['skills'])) {
                    $student_skills = array_map('strtolower', array_map('trim', (array)$portfolio['skills']));
                    $req_skills_lower = array_map('strtolower', $skills_array);
                    
                    $matched = array_intersect($req_skills_lower, $student_skills);
                    $match_count = count($matched);
                    $req_count = count($req_skills_lower);
                    
                    if ($req_count > 0) {
                        $match_percentage = ($match_count / $req_count) * 100;
                        if ($match_percentage >= 75) {
                            $phone = trim($student['phone']);
                            if (strpos($phone, 'whatsapp:') === false) {
                                $phone = 'whatsapp:' . $phone;
                            }
                            
                            $title = $data['title'] ?? 'New Opportunity';
                            $message = "Hi {$student['name']}, a new opportunity matching your skills ({$title}) has been posted on the Campus Portfolio Manager! Log in to check it out.";
                            
                            $twilio->messages->create(
                                $phone,
                                [
                                    "from" => $twilio_whatsapp_from,
                                    "body" => $message
                                ]
                            );
                        }
                    }
                }
            }
        } catch (Exception $e) {
            error_log("Twilio Error: " . $e->getMessage());
        }
    }

    echo json_encode(["success" => true]);
    exit;
}
