<?php

define('DB_USER', 'SINSUNG');   // 오라클 사용자 이름
define('DB_PASSWORD', 'SIN00#');  // 오라클 비밀번호
define('DB_TNS', 'DJH');      // TNS 서비스 이름

// ✅ Oracle DB 연결 함수 (인코딩 강제 설정 추가)
function getOracleConnection() {
    putenv("NLS_LANG=KOREAN_KOREA.KO16MSWIN949");  // 환경 변수 설정 (Windows 사용 시)
    $conn = oci_connect(DB_USER, DB_PASSWORD, DB_TNS, "AL32UTF8");  // PHP에서 UTF-8 사용

    if (!$conn) {
        $e = oci_error();
        die(json_encode(["error" => "Database connection failed", "details" => $e['message']]));
    }

    return $conn;
}
?>
