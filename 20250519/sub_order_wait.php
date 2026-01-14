<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <title>인정병원 - 진료실 대기</title>

  <!-- 네이버 나눔스퀘어 폰트 CDN 추가 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/moonspam/NanumSquare@1.0/nanumsquare.css">

  <style>
    /* 화면 기본 설정 */
    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      height: 100%;
      font-family: 'NanumSquare', sans-serif;
    }

    .container {
      width: 1080px;
      height: 1920px;
      margin: 0 auto;
      position: relative;
      background: url("sub_order_wait_20250225.jpg?ver=1") no-repeat center center;
      background-size: cover;
    }

    /* 진료의 정보 */
    .doctor-info {
        position: absolute;
        top: 189px;
        left: 115px;
        text-align: center;
    }

    .doctor-photo {
        width: 298px;
        height: 455px;
        background: #ccc;
    }

    /* 진료의 이름 */
    .doctor-name {
        position: absolute;
        top: 750px;
        left: 81px;
        width: 367px;
        font-size: 60px;
        font-weight: bold;
        color: #64574D;
        text-align: center;
    }

    /* 진료실 번호 */
    .room-number {
        position: absolute;
        top: 190px;
        left: 767px;
        font-size: 200px;
        font-weight: 900;
        color: #E87722;
    }

    /* 진료 과목 */
    .department {
        position: absolute;
        top: 471px;
        left: 483px;
        font-size: 98px;
        width: 477px;
        font-weight: bold;
        color: #64574D;
        background: #fff;
        border-radius: 15px;
        padding: 15px 20px;
        text-align: center;
    }

    /* 날짜 */
    .date-time {
        width: 487px;
        position: absolute;
        top: 693px;
        left: 482px;
        font-size: 35px;
        color: #64574D;
        background: #fff;
        border-radius: 15px;
        padding: 10px 15px;
        text-align: center;
    }

    .date-year-date {
      display: block;
      font-size: 46px;
      font-weight: bold;
    }

    .date-weekday {
      display: block;
      font-size: 50px;
      margin-top: 5px;
    }

    /* 대기자 목록 */
    .waiting-list {
        position: absolute;
        top: 1048px;
        left: 94px;
        width: 410px;
        height: 776px;
        background: #fff;
        border-radius: 15px;
        /* padding: 30px; */
        overflow-y: auto;
    }

    .waiting-patients {
        font-size: 81px;
        color: #64574D;
        line-height: 2.1;
    }

    /* 대기자 개별 항목 */
    .waiting-item, .pending-order-item {
        display: flex;
        justify-content: space-between;
        width: 100%;
        align-items: center;
    }

    .waiting-name, .pending-order-name {
        flex-grow: 1;
        text-align: left;
        font-weight: bold;
        font-size: 72px;
    }

    .waiting-name .number, .pending-order-name .number {
        font-weight: normal;
        color: #797979;
        font-size: 60px;
    }

    .waiting-suffix, .pending-suffix {
        text-align: right;
        flex-shrink: 0;
        margin-left: 10px;
        font-size: 45px;
        font-weight: normal;
        vertical-align: middle;
        color: #797979;
    }

    /* 검사 대기자 목록 */
    .pending-orders-list {
        position: absolute;
        top: 1048px;
        left: 570px;
        width: 410px;
        height: 776px;
        background: #fff;
        border-radius: 15px;
        /* padding: 30px; */
        overflow-y: auto;
    }

    .pending-orders-title {
        font-size: 60px;
        font-weight: bold;
        color: #64574D;
        margin-bottom: 20px;
        text-align: center;
    }
  </style>
</head>

<body>
  <div class="container">

    <!-- 의사 정보 -->
    <div class="doctor-info">
      <img id="doctorPhoto" class="doctor-photo" src="" alt="진료의 사진">
    </div>

    <!-- 의사 이름 -->
    <div class="doctor-name" id="doctorName">--</div>

    <!-- 진료실 번호 -->
    <div class="room-number" id="roomNumber">--</div>

    <!-- 진료 과목 -->
    <div class="department" id="departmentName">산부인과</div>

    <!-- 날짜 -->
    <div class="date-time">
      <span class="date-year-date" id="dateYearDate">--</span>
      <span class="date-weekday" id="dateWeekday">--</span>
    </div>

    <!-- 대기자 목록 -->
    <div class="waiting-list">
      <div class="waiting-patients" id="waitingPatients">
        <!-- 대기자 목록이 여기에 표시됩니다 -->
      </div>
    </div>

    <!-- 검사 대기자 목록 -->
    <div class="pending-orders-list">
      <div class="waiting-patients" id="pendingOrders">
        <!-- 검사 대기자 목록이 여기에 표시됩니다 -->
      </div>
    </div>

  </div>

  <script>
    /**
     * 현재 날짜와 시간을 실시간으로 업데이트하는 함수
     */
    function updateDateTime() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const date = String(now.getDate()).padStart(2, '0');
        const dayNames = ["일요일", "월요일", "화요일", "수요일", "목요일", "금요일", "토요일"];
        const day = dayNames[now.getDay()];

        document.getElementById("dateYearDate").textContent = `${year} ${month}.${date}`;
        document.getElementById("dateWeekday").textContent = day;
    }

    /**
     * 진료실 정보 및 대기자 목록을 업데이트하는 함수
     */
    function updateRoomData(roomNumber, doctorName, drCode, patients) {
      const timestamp = new Date().getTime();
        document.getElementById("roomNumber").textContent = roomNumber;
        document.getElementById("doctorName").textContent = doctorName;
        document.getElementById("doctorPhoto").src = `./images/${drCode.trim()}.jpg?t=${timestamp}`;

        const waitingListElement = document.getElementById("waitingPatients");
        waitingListElement.innerHTML = ""; // 기존 목록 초기화

        // 최대 5명까지만 표시
        const visiblePatients = patients.slice(0, 5);

        visiblePatients.forEach((name, index) => {
            const div = document.createElement("div");
            div.classList.add("waiting-item");
            div.innerHTML = `<span class="waiting-name"><span class="number">${index + 1}</span>&nbsp;&nbsp;${name}</span>
                            <span class="waiting-suffix">님</span>`;
            waitingListElement.appendChild(div);
        });
    }

    /**
     * 검사 대기자 목록을 업데이트하는 함수
     */
    function updatePendingOrders(orders) {
        const pendingOrdersElement = document.getElementById("pendingOrders");
        pendingOrdersElement.innerHTML = "";

        // 최대 5명까지만 표시
        const visibleOrders = orders.slice(0, 5);

        visibleOrders.forEach((name, index) => {
            const div = document.createElement("div");
            div.classList.add("pending-order-item");
            div.innerHTML = `<span class="pending-order-name"><span class="number">${index + 1}</span>&nbsp;&nbsp;${name}</span>
                             <span class="pending-suffix">님</span>`;
            pendingOrdersElement.appendChild(div);
        });
    }

    /**
     * 진료실 정보 및 대기자 목록 API 호출
     */
    async function getRoomData(roomNumber) {
        try {
            const timestamp = new Date().getTime();

            // map.json에서 dr_code 가져오기
            const mapResponse = await fetch(`rooms.json?t=${timestamp}`);
            const mapData = await mapResponse.json();
            const drCode = mapData[roomNumber] || 'D40';

            // doctorNames.json에서 의사 이름 가져오기
            const doctorResponse = await fetch(`doctorNames.json?t=${timestamp}`);
            const doctorNames = await doctorResponse.json();
            const doctorName = doctorNames[drCode] || "알 수 없음";

            // 환자 정보 가져오기
            const apiResponse = await fetch(`/api/patients.php?room_number=${roomNumber}&dr_code=${drCode}`);
            const patientData = await apiResponse.json();
            const patients = patientData.map(item => item.SNAME.trim());

            // 화면 업데이트
            updateRoomData(roomNumber, doctorName, drCode, patients);
        } catch (error) {
            console.error("진료실 데이터 로드 실패:", error);
        }
    }

    /**
     * 검사 대기자 목록 API 호출
     */
    async function getPendingOrders(roomNumber) {
        try {

            const timestamp = new Date().getTime();

            // map.json에서 dr_code 가져오기
            const mapResponse = await fetch(`rooms.json?t=${timestamp}`);
            const mapData = await mapResponse.json();
            const drCode = mapData[roomNumber] || 'D40';

            // doctorNames.json에서 의사 이름 가져오기
            const doctorResponse = await fetch(`doctorNames.json?t=${timestamp}`);
            const doctorNames = await doctorResponse.json();
            const doctorName = doctorNames[drCode] || "알 수 없음";

            const apiResponse = await fetch(`/api/pending_orders.php?dr_code=${drCode}&t=${timestamp}`);
            const orderData = await apiResponse.json();
            const orders = orderData.map(item => item.SNAME.trim());

            // 화면 업데이트
            updatePendingOrders(orders);
        } catch (error) {
            console.error("검사 대기자 데이터 로드 실패:", error);
        }
    }

    /**
     * 페이지 로드 시 실행될 초기화 함수
     */
    function initializePage() {
        const urlParams = new URLSearchParams(window.location.search);
        const roomNumber = urlParams.get('room_number') || '01';

        updateDateTime();
        getRoomData(roomNumber);
        getPendingOrders(roomNumber);

        setInterval(updateDateTime, 1000); // 1초마다 시간 갱신
        setInterval(() => getRoomData(roomNumber), 5000); // 5초마다 대기자 정보 갱신
        setInterval(() => getPendingOrders(roomNumber), 5000); // 5초마다 검사 대기자 정보 갱신
    }

    document.addEventListener("DOMContentLoaded", initializePage);
  </script>
</body>
</html>
