<?php
$rooms = json_decode(file_get_contents('rooms.json'), true);
$doctors = json_decode(file_get_contents('doctorNames.json'), true);
$statuses = file_exists('roomsStatus.json') ? json_decode(file_get_contents('roomsStatus.json'), true) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomId = $_POST['room_id'];
    $status = $_POST['status'];
    $startTime = $_POST['start_time'] ?? null;
    $endTime = $_POST['end_time'] ?? null;

    // 시간 포함 상태로 저장
    $statuses[$roomId] = [
        'status' => $status,
        'start_time' => $startTime,
        'end_time' => $endTime
    ];

    file_put_contents('roomsStatus.json', json_encode($statuses, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    header("Location: ?room=$roomId");
    exit;
}

$currentRoom = $_GET['room'] ?? null;
?>

<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <title>진료실 상태 관리</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen text-gray-800">

  <div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-blue-800 mb-8 text-center">🩺 진료실 상태 관리</h1>

    <?php if (!$currentRoom): ?>
      <h2 class="text-2xl font-semibold mb-6 text-center">👉 담당 의사를 선택하세요</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <?php foreach ($rooms as $roomId => $doctorCode): 
          $name = $doctors[$doctorCode] ?? '알 수 없음';
          $roomStatus = $statuses[$roomId] ?? ['status' => '진료중'];
          $status = is_array($roomStatus) ? ($roomStatus['status'] ?? '진료중') : $roomStatus;
          $startTime = is_array($roomStatus) ? ($roomStatus['start_time'] ?? '') : '';
          $endTime = is_array($roomStatus) ? ($roomStatus['end_time'] ?? '') : '';
          $statusColor = match($status) {
            '수술중' => 'text-yellow-600',
            '분만중' => 'text-red-600',
            default => 'text-green-600'
          };
          $statusTimeText = ($status === '수술중' || $status === '분만중') && $startTime && $endTime ? "<div class=\"text-sm text-gray-500 mt-1\">{$startTime} ~ {$endTime}</div>" : '';
        ?>
          <a href="?room=<?= $roomId ?>" class="block bg-white shadow-md rounded-xl p-6 text-center hover:bg-blue-50 transition duration-300">
            <span class="block text-xl font-semibold mb-2">ROOM <?= $roomId ?></span>
            <span class="text-lg text-gray-700"><?= $name ?></span>
            <span class="text-base font-bold mt-2 block <?= $statusColor ?>">[<?= $status ?>]</span>
            <?= $statusTimeText ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <?php
        $doctorCode = $rooms[$currentRoom] ?? null;
        $name = $doctorCode && isset($doctors[$doctorCode]) ? $doctors[$doctorCode] : '알 수 없음';

        $roomStatus = $statuses[$currentRoom] ?? ['status' => '진료중'];
        $status = is_array($roomStatus) ? ($roomStatus['status'] ?? '진료중') : $roomStatus;
        $startTime = $roomStatus['start_time'] ?? '';
        $endTime = $roomStatus['end_time'] ?? '';

        $statusClassMap = [
          '진료중' => 'bg-green-100 text-green-800 border-green-400',
          '수술중' => 'bg-yellow-100 text-yellow-800 border-yellow-400',
          '분만중' => 'bg-red-100 text-red-800 border-red-400',
        ];
        $statusClass = $statusClassMap[$status] ?? 'bg-gray-100 text-gray-800 border-gray-400';

        // 시간 문자열 조립
        $statusText = $status;
        if (($status === '수술중' || $status === '분만중') && $startTime && $endTime) {
            $statusText .= " ({$startTime} ~ {$endTime})";
        }
      ?>
      <div class="bg-white rounded-xl shadow-lg p-8 max-w-xl mx-auto text-center">
        <h2 class="text-3xl font-semibold mb-4">ROOM <?= $currentRoom ?> - <?= $name ?></h2>

        <p class="text-lg mb-6">
          현재 상태:
          <span class="inline-block px-4 py-1 border font-bold rounded-full <?= $statusClass ?>">
            <?= $statusText ?>
          </span>
        </p>

        <form method="POST" class="space-y-6">
          <input type="hidden" name="room_id" value="<?= $currentRoom ?>">

          <div class="flex flex-col sm:flex-row justify-center gap-4">
            <button type="submit" name="status" value="진료중" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6 rounded-lg">진료중</button>
            <button type="submit" name="status" value="수술중" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg">수술중</button>
            <button type="submit" name="status" value="분만중" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-lg">분만중</button>
          </div>

          <!-- 시간 입력 필드 -->
          <div class="flex justify-center gap-6">
            <input type="time" name="start_time" class="border px-4 py-2 rounded-lg" value="<?= $startTime ?>" placeholder="시작 시간">
            <input type="time" name="end_time" class="border px-4 py-2 rounded-lg" value="<?= $endTime ?>" placeholder="종료 시간">
          </div>
        </form>

        <div class="mt-6">
          <a href="?" class="text-blue-700 hover:underline">← 다른 진료실 선택</a>
        </div>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>