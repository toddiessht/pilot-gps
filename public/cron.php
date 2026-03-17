<?php function connectToDB()
{
    $host = '127.127.126.31';
    $port = 3306;
    $user = 'root';
    $pass = '';
    $dbname = 'pilot_db';
    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        return null;
    }
}
$ch = curl_init('https://pilot-gps.com/api/api.php?cmd=list');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, 'demo:demo');
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$data = json_decode($response, true);
curl_close($ch);
$obj = $data['list'][0] ?? null;
$db_success = false;
if ($obj) {
    $pdo = connectToDB();
    if ($pdo) {
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS pilot_data ( id INT AUTO_INCREMENT PRIMARY KEY, object_name VARCHAR(50), imei VARCHAR(20), speed INT, latitude DECIMAL(10,8), longitude DECIMAL(11,8), altitude INT, satellites INT, direction INT, mileage INT, data_time DATETIME, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP )");
            $stmt = $pdo->prepare("SELECT MAX(created_at) as last_time FROM pilot_data WHERE object_name = ?");
            $stmt->execute([$obj['vehiclenumber']]);
            $last = $stmt->fetch(PDO::FETCH_ASSOC);
            $can_save = true;
            if ($last['last_time']) {
                $last_time = strtotime($last['last_time']);
                $now = time();
                $hours_diff = ($now - $last_time) / 3600;
                if ($hours_diff < 1) {
                    $can_save = false;
                }
            }
            if ($can_save) {
                $stmt = $pdo->prepare("INSERT INTO pilot_data (object_name, imei, speed, latitude, longitude, altitude, satellites, direction, mileage, data_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, FROM_UNIXTIME(?))");
                $stmt->execute([$obj['vehiclenumber'], $obj['imei'], $obj['status']['speed'] ?? 0, $obj['status']['lat'] ?? null, $obj['status']['lon'] ?? null, $obj['status']['alt'] ?? 0, $obj['status']['satsinview'] ?? 0, $obj['status']['dir'] ?? 0, $obj['current_mileage'] ?? 0, $obj['status']['unixtimestamp'] ?? time()]);
                $db_success = true;
            }
        } catch (Exception $e) {
            $db_success = false;
        }
    }
} ?>