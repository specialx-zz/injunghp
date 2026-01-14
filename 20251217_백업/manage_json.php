<?php
// JSON 파일 경로
$roomsFile = 'rooms.json';
$doctorsFile = 'doctorNames.json';

// JSON 파일 읽기 함수
function readJson($filePath) {
    if (file_exists($filePath)) {
        $json = file_get_contents($filePath);
        return json_decode($json, true);
    }
    return [];
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>JSON 파일 관리</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h2 {
            margin-top: 40px;
        }

        table {
            width: 50%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        input[type="text"] {
            width: 150px;
            padding: 5px;
        }

        button {
            padding: 5px 10px;
            cursor: pointer;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<h1>JSON 파일 관리</h1>

<!-- Rooms 관리 -->
<h2>Rooms 관리 (rooms.json)</h2>
<table id="roomsTable">
    <tr>
        <th>Room Number</th>
        <th>Doctor Code</th>
        <th>액션</th>
    </tr>
    <?php
    $rooms = readJson($roomsFile);
    foreach ($rooms as $roomNumber => $doctorCode): ?>
        <tr data-original-key="<?= htmlspecialchars($roomNumber) ?>">
            <td><input type="text" value="<?= htmlspecialchars($roomNumber) ?>" class="rooms-key"></td>
            <td><input type="text" value="<?= htmlspecialchars($doctorCode) ?>" class="rooms-value"></td>
            <td>
                <button class="update-btn" data-type="rooms">수정</button>
                <button class="delete-btn" data-type="rooms">삭제</button>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<button onclick="addRow('rooms')">+ 방 추가</button>

<!-- Doctors 관리 -->
<h2>Doctors 관리 (doctorNames.json)</h2>
<table id="doctorsTable">
    <tr>
        <th>Doctor Code</th>
        <th>Doctor Name</th>
        <th>액션</th>
    </tr>
    <?php
    $doctors = readJson($doctorsFile);
    foreach ($doctors as $doctorCode => $doctorName): ?>
        <tr data-original-key="<?= htmlspecialchars($doctorCode) ?>">
            <td><input type="text" value="<?= htmlspecialchars($doctorCode) ?>" class="doctors-key"></td>
            <td><input type="text" value="<?= htmlspecialchars($doctorName) ?>" class="doctors-value"></td>
            <td>
                <button class="update-btn" data-type="doctors">수정</button>
                <button class="delete-btn" data-type="doctors">삭제</button>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<button onclick="addRow('doctors')">+ 의사 추가</button>

<!-- 결과 메시지 -->
<p id="message"></p>

<script>
    // 행 추가 함수
    function addRow(type) {
        const table = document.getElementById(type === 'rooms' ? 'roomsTable' : 'doctorsTable');
        const row = table.insertRow(-1);
        row.innerHTML = `
            <td><input type="text" class="${type}-key" placeholder="Key"></td>
            <td><input type="text" class="${type}-value" placeholder="Value"></td>
            <td>
                <button class="add-btn" data-type="${type}">추가</button>
                <button class="delete-btn" data-type="${type}">삭제</button>
            </td>
        `;
    }

    // 이벤트 위임을 이용한 추가/수정/삭제 처리
    document.addEventListener('click', function (e) {
        const target = e.target;

        // 추가 버튼 클릭
        if (target.classList.contains('add-btn')) {
            handleAddOrUpdate(target, 'add');
        }

        // 수정 버튼 클릭
        if (target.classList.contains('update-btn')) {
            handleAddOrUpdate(target, 'update');
        }

        // 삭제 버튼 클릭
        if (target.classList.contains('delete-btn')) {
            const type = target.getAttribute('data-type');
            const row = target.closest('tr');
            const keyInput = row.querySelector(`.${type}-key`);

            if (!keyInput) {
                showMessage('삭제할 항목을 찾을 수 없습니다.', 'error');
                return;
            }

            const key = keyInput.value.trim();

            if (!confirm(`"${key}" 항목을 삭제하시겠습니까?`)) return;

            // 삭제 요청
            sendRequest(type, 'delete', key, '')
                .then(response => {
                    if (response.success) {
                        row.remove();  // 성공적으로 삭제되면 해당 행 제거
                        showMessage('삭제되었습니다.', 'success');
                    } else {
                        showMessage('삭제 실패: ' + response.message, 'error');
                    }
                });
        }
    });

    // 추가 및 수정 처리 함수
    function handleAddOrUpdate(button, action) {
        const type = button.getAttribute('data-type');
        const row = button.closest('tr');
        const keyInput = row.querySelector(`.${type}-key`);
        const valueInput = row.querySelector(`.${type}-value`);
        const originalKey = row.getAttribute('data-original-key');

        if (!keyInput || !valueInput) {
            showMessage('유효한 입력 필드를 찾을 수 없습니다.', 'error');
            return;
        }

        const newKey = keyInput.value.trim();
        const value = valueInput.value.trim();

        if (newKey === '' || value === '') {
            showMessage('키와 값을 모두 입력하세요.', 'error');
            return;
        }

        // 수정일 경우, 기존 키와 변경된 키를 함께 보냄
        const isKeyChanged = originalKey && originalKey !== newKey;

        sendRequest(type, action, newKey, value, isKeyChanged ? originalKey : '')
            .then(response => {
                if (response.success) {
                    showMessage(action === 'add' ? '추가 성공' : '수정 성공', 'success');
                    row.setAttribute('data-original-key', newKey); // 업데이트 후 원본 키 업데이트

                    if (action === 'add') {
                        // 추가 후 버튼을 수정으로 변경
                        button.textContent = '수정';
                        button.classList.remove('add-btn');
                        button.classList.add('update-btn');
                    }
                } else {
                    showMessage('오류: ' + response.message, 'error');
                }
            });
    }

    // AJAX 요청 함수 (Promise 반환)
    function sendRequest(type, action, key, value, originalKey = '') {
        const formData = new FormData();
        formData.append('type', type);
        formData.append('action', action);
        formData.append('key', key);
        formData.append('value', value);
        formData.append('originalKey', originalKey);

        return fetch('json_api.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .catch(() => ({ success: false, message: '서버 오류가 발생했습니다.' }));
    }

    // 메시지 출력 함수
    function showMessage(msg, type) {
        const messageEl = document.getElementById('message');
        messageEl.textContent = msg;
        messageEl.className = type;

        setTimeout(() => {
            messageEl.textContent = '';
            messageEl.className = '';
        }, 3000);
    }
</script>

</body>
</html>
