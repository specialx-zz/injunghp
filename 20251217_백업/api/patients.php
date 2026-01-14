<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "../config.php"; // DB 설정 파일 포함

$conn = getOracleConnection();

// ✅ Oracle 세션을 KO16MSWIN949 (EUC-KR)로 설정 (세미콜론 제거)
$sessionQueries = [
    "ALTER SESSION SET NLS_LANGUAGE='KOREAN'",
    "ALTER SESSION SET NLS_TERRITORY='KOREA'",
    "ALTER SESSION SET NLS_LANG='KOREAN_KOREA.KO16MSWIN949'"
];

// 파라미터 받기
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'); // 기본값 오늘 날짜
$deptCode = isset($_GET['dept_code']) ? $_GET['dept_code'] : '';
$drCode = isset($_GET['dr_code']) ? $_GET['dr_code'] : '';
$reservedOnly = isset($_GET['reserved']) && $_GET['reserved'] == '1';
$jinClass = isset($_GET['jinclass']) ? $_GET['jinclass'] : '';

// ✅ 쿼리에 직접 값 삽입 (단, 작은 따옴표 주의)
$sql = "SELECT P.ACCOUNTDATE, P.PTNO, P.DEPTCODE, D.DEPTNAMEK, 
               P.AGE, P.SEX, P.DRCODE, B.DRNAME, P.SNAME as ORG_SNAME,
               CASE 
                    WHEN LENGTH(SNAME) = 1 THEN 
                        SNAME
                    WHEN LENGTH(SNAME) = 2 THEN 
                        SUBSTR(SNAME, 1, 1) || ' * '
                    WHEN LENGTH(SNAME) = 3 THEN 
                        SUBSTR(SNAME, 1, 1) || ' * ' || SUBSTR(SNAME, -1, 1)
                    ELSE 
                        SUBSTR(SNAME, 1, 2) || ' * ' || SUBSTR(SNAME, -1, 1)
                END AS SNAME,
               CASE 
                   WHEN P.CHOJAEFLAG = '1' THEN '초진'
                   WHEN P.CHOJAEFLAG = '2' THEN '초진야간'
                   WHEN P.CHOJAEFLAG = '3' THEN '재진'
                   WHEN P.CHOJAEFLAG = '4' THEN '재진야간'
                   WHEN P.CHOJAEFLAG = '5' THEN '초진공휴'
                   WHEN P.CHOJAEFLAG = '6' THEN '재진공휴'
                   ELSE 'X' 
               END AS CHOJIN,
               CASE 
                   WHEN P.JINCLASS = '1' THEN '접수'
                   WHEN P.JINCLASS = '2' THEN '중간저장'
                   WHEN P.JINCLASS = '3' THEN '최종저장'
                   WHEN P.JINCLASS = '4' THEN '중간수납'
                   WHEN P.JINCLASS = '5' THEN '최종수납'
                   WHEN P.JINCLASS = '6' THEN '환불'
                   WHEN P.JINCLASS = '9' THEN '입원' 
                   ELSE '' 
               END AS JINCLASS,
               P.RESERVEDFLAG,
                TO_CHAR(
                    TO_TIMESTAMP(
                        CASE
                            WHEN LENGTH(DECODE(P.RESERVEDFLAG, 1, P.RESERVEDTIME, P.JUPSUTIME)) = 5 THEN DECODE(P.RESERVEDFLAG, 1, P.RESERVEDTIME, P.JUPSUTIME) || ':00'
                            ELSE DECODE(P.RESERVEDFLAG, 1, P.RESERVEDTIME, P.JUPSUTIME)
                        END, 'HH24:MI:SS'
                    ), 'HH24:MI:SS'
                ) AS JUPSUTIME,
               P.REMARK
        FROM DREAMER.PDO_MASTER P
        JOIN DREAMER.BTC_DEPT D ON P.DEPTCODE = D.DEPTCODE
        JOIN DREAMER.BTC_DOCTOR B ON P.DRCODE = B.DRCODE
        WHERE P.ACCOUNTDATE = '{$date}'
        AND P.JINCLASS = '1'
        AND (
                P.RESERVEDFLAG ='0' or (p.RESERVEDFLAG = '1' and p.revflag = 'Y')
            )";

// ✅ 추가 필터링 (직접 값 삽입)
if (!empty($deptCode)) {
    $sql .= " AND P.DEPTCODE = '{$deptCode}'";
}
if (!empty($drCode)) {
    $sql .= " AND P.DRCODE = '{$drCode}'";
}
if (!empty($jinClass)) {
    $sql .= " AND P.JINCLASS = '{$jinClass}'";
}

$sql .= " ORDER BY P.ACCOUNTDATE, TO_TIMESTAMP(DECODE(P.RESERVEDFLAG, 1, P.RESERVEDTIME, P.JUPSUTIME), 'HH24:MI:SS')";

// ✅ 디버깅용 쿼리 출력 (문제 발생 시 쿼리 확인 가능)
// echo $sql;

$stid = oci_parse($conn, $sql);

// ✅ 쿼리 실행
if (!oci_execute($stid)) {
    $e = oci_error($stid);
    echo json_encode(["error" => "SQL Execution Error", "details" => $e['message']]);
    oci_free_statement($stid);
    oci_close($conn);
    exit;
}

// ✅ 결과 처리
$data = [];
while ($row = oci_fetch_assoc($stid)) {
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

// ✅ 리소스 정리
oci_free_statement($stid);
oci_close($conn);
?>
