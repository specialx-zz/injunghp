<?php
header('Content-Type: application/json');

// 파일 경로
$roomsFile = 'rooms.json';
$doctorsFile = 'doctorNames.json';

// POST 데이터 수신
$type = $_POST['type'] ?? '';
$action = $_POST['action'] ?? '';
$key = $_POST['key'] ?? '';
$value = $_POST['value'] ?? '';
$originalKey = $_POST['originalKey'] ?? ''; // 기존 키 값

// JSON 파일 읽기 함수
function readJson($filePath) {
    if (file_exists($filePath)) {
        $json = file_get_contents($filePath);
        return json_decode($json, true);
    }
    return [];
}

// JSON 파일 쓰기 함수
function writeJson($filePath, $data) {
    return file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// 유효성 검사
if (!$type || !$action || !$key) {
    echo json_encode(['success' => false, 'message' => '필수 데이터가 누락되었습니다.']);
    exit;
}

// 파일 경로 결정
$filePath = $type === 'rooms' ? $roomsFile : ($type === 'doctors' ? $doctorsFile : '');

if (!$filePath) {
    echo json_encode(['success' => false, 'message' => '잘못된 타입입니다.']);
    exit;
}

// 데이터 읽기
$data = readJson($filePath);

// 요청 처리
switch ($action) {
    case 'add':
        if (isset($data[$key])) {
            echo json_encode(['success' => false, 'message' => '이미 존재하는 키입니다.']);
            exit;
        }
        $data[$key] = $value;
        if (writeJson($filePath, $data)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => '파일 저장 실패']);
        }
        break;

    case 'update':
        // 키 변경이 있는 경우
        if ($originalKey && $originalKey !== $key) {
            // 새로운 키가 이미 존재하는지 확인
            if (isset($data[$key])) {
                echo json_encode(['success' => false, 'message' => '변경하려는 키가 이미 존재합니다.']);
                exit;
            }
            // 기존 항목 삭제 후 새로운 항목 추가
            unset($data[$originalKey]);
            $data[$key] = $value;
        } else {
            // 값만 수정
            $data[$key] = $value;
        }

        if (writeJson($filePath, $data)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => '파일 저장 실패']);
        }
        break;

    case 'delete':
        if (!isset($data[$key])) {
            echo json_encode(['success' => false, 'message' => '삭제할 항목을 찾을 수 없습니다.']);
            exit;
        }
        unset($data[$key]);
        if (writeJson($filePath, $data)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => '파일 저장 실패']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => '알 수 없는 작업입니다.']);
}
