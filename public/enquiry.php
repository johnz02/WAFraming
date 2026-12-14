<?php
declare(strict_types=1);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function respond(int $status, array $value): void {
    http_response_code($status);
    echo json_encode($value);
    exit;
}
function reject(int $status, string $message): void {
    respond($status, ['error' => $message]);
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    reject(405, 'Use the enquiry form.');
}
if (!in_array($_SERVER['HTTP_ORIGIN'] ?? '', ['https://waframing.com.au','https://www.waframing.com.au'], true)
    || strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0])) !== 'application/json') {
    reject(403, 'Please use the form on our website.');
}
$raw = file_get_contents('php://input', false, null, 0, 32769);
if (!$raw || strlen($raw) > 32768) reject(413, 'Please shorten your enquiry.');
$data = json_decode($raw, true, 8);
if (!is_array($data) || ($data['website'] ?? '') !== '') reject(400, 'Invalid enquiry.');
function field(array $data, string $key, int $max, int $min = 0): string {
    $v = $data[$key] ?? '';
    if (!is_string($v) || strpos($v,chr(0)) !== false) reject(422, 'Please check your details.');
    $v = trim($v);
    $len = function_exists('mb_strlen') ? mb_strlen($v, 'UTF-8') : strlen($v);
    if ($len < $min || $len > $max || ($key !== 'details' && preg_match('/[\r\n]/', $v))) {
        reject(422, 'Please check the '.$key.' field.');
    }
    return $v;
}
$types = ['steel'=>'Steel Wall Frames & Roof Trusses','joinery'=>'Carpentry & Joinery','flooring'=>'Tiles and Flooring'];
$chosen = $data['services'] ?? [];
if (!is_array($chosen) || !$chosen || count($chosen)>3) reject(422,'Select at least one service.');
$labels = [];
foreach ($chosen as $id) {
    if (!is_string($id) || !isset($types[$id])) reject(422,'Please check your service selection.');
    $labels[$id] = $types[$id];
}
$name = field($data,'name',100,1);
$email = field($data,'email',200,3);
$phone = field($data,'phone',30);
$suburb = field($data,'suburb',100);
$details = field($data,'details',4000,10);
if (!filter_var($email,FILTER_VALIDATE_EMAIL)) reject(422,'Please check your email address.');
if ($phone !== '' && !preg_match('/^[0-9+() .-]{6,30}$/D',$phone)) reject(422,'Please check your phone number.');

// Keep only timestamps and a hash of the source address outside the web root.
$now = time();
$ip = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
$limit = fopen(sys_get_temp_dir().'/waframing-'.hash('sha256', __DIR__).'.json','c+');
if (!$limit || !flock($limit,LOCK_EX)) reject(503,'Please email us directly.');
$log = json_decode(stream_get_contents($limit),true) ?: [];
$log = array_values(array_filter($log, static function($row) use ($now){return $row[0]>$now-3600;}));
$recent = array_filter($log,static function($row) use ($now,$ip){return $row[0]>$now-900 && $row[1]===$ip;});
if (count($recent)>=5 || count($log)>=50) reject(429,'Please wait before submitting again or email us directly.');
$log[] = [$now,$ip];
rewind($limit);
ftruncate($limit,0);
fwrite($limit,json_encode($log));
fclose($limit);

$ref = 'WA-'.strtoupper(bin2hex(random_bytes(4)));
$to = 'admin@waframing.com.au';
$subject = 'Website quote request ['.$ref.']';
if (strpos($details,'TEST')===0) $subject = 'TEST - no action required ['.$ref.']';
$body = "Reference: $ref\r\nServices: ".implode(', ', $labels)."\r\nName: $name\r\nEmail: $email\r\nPhone: $phone\r\nSuburb: $suburb\r\n\r\nProject details:\r\n$details";
$headers = ['From'=>'WA Framing Website <admin@waframing.com.au>', 'Reply-To'=>$email, 'MIME-Version'=>'1.0','Content-Type'=>'text/plain; charset=UTF-8','Content-Transfer-Encoding'=>'base64'];
if (!function_exists('mail') || !mail($to,$subject,chunk_split(base64_encode($body),76,"\r\n"),$headers)) {
    reject(503,'Your enquiry could not be sent. Please email us directly.');
}
respond(200,['reference'=>$ref]);
