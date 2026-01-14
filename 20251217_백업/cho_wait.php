<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <title>인정병원 - 초음파실 대기</title>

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
      background: url("cho_wait.jpg") no-repeat center center;
      background-size: cover;
    }

    /* 초음파실 타이틀 */
    .room-title {
      position: absolute;
      font-size: 90px;
      font-weight: bold;
      color: #64574D;
      left: 100px;
    }

    .room-number {
        position: absolute;
        font-size: 170px;
        font-weight: bold;
        color: #E87722;
        left: 436px;
    }

    /* 날짜 및 시간 */
    .date-time {
      position: absolute;
      top: 80px;
      right: 80px;
      font-size: 38px;
      color: #64574D;
      text-align: right;
    }

    /* 초음파실 1 */
    .ultrasound-room1 {
      top: 211px;
    }

    /* 초음파실 2 */
    .ultrasound-room2 {
      top: 1057px;
    }

    /* 초음파실 1 대기 목록 */
    .waiting-list1 {
        position: absolute;
        top: 423px;
        left: 125px;
        width: 830px;
        height: 498px;
        background: #fff;
        border-radius: 15px;
        padding: 0px;
    }

    /* 초음파실 2 대기 목록 */
    .waiting-list2 {
        position: absolute;
        top: 1274px;
        left: 125px;
        width: 830px;
        height: 498px;
        background: #fff;
        border-radius: 15px;
        padding: 0px;
    }

    .waiting-patients {
      font-size: 81px;
      color: #64574D;
      line-height: 2.1;
    }

    /* 대기자 개별 항목 (이름과 "님"을 분리) */
    .waiting-item {
        display: flex;
        justify-content: space-between;
        width: 100%;
    }

    .waiting-name {
        flex-grow: 1;
        text-align: left;
    }

    .waiting-suffix {
      text-align: right;
      flex-shrink: 0;
      margin-left: 10px;
      color: #7f7f7f;
      font-size: 60px;
      line-height: 170px;
    }
    .waiting-index {
      margin-right: 50px;
    }

    .waiting-time {
      margin-right: 80px;
      color: #7f7f7f;
      font-size: 71px;
      line-height: 170px;
    }

  </style>
</head>
<body>
  <div class="container">

    <!-- 초음파실 1 -->
    <div class="room-number ultrasound-room1" id="roomNumber1">--</div>
    <div class="waiting-list1">
      <div class="waiting-patients" id="waitingPatients1">
        대기자가 없습니다.
      </div>
    </div>

    <!-- 초음파실 2 -->
    <div class="room-number ultrasound-room2" id="roomNumber2">--</div>
    <div class="waiting-list2">
      <div class="waiting-patients" id="waitingPatients2">
        대기자가 없습니다.
      </div>
    </div>

    <!-- 날짜 -->
    <div class="date-time" id="dateTime">--</div>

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
      const dayNames = ["일", "월", "화", "수", "목", "금", "토"];
      const day = dayNames[now.getDay()];
      const hours = String(now.getHours()).padStart(2, '0');
      const minutes = String(now.getMinutes()).padStart(2, '0');

      document.getElementById("dateTime").textContent = 
        `${year}년 ${month}월 ${date}일 (${day}) ${hours}:${minutes}`;
    }

    /**
     * 초음파실 정보 및 대기자 목록을 업데이트하는 함수
     */
    function updateRoomData(roomNumber, patientList, roomId) {
        document.getElementById(`roomNumber${roomId}`).textContent = roomNumber;

        const waitingListElement = document.getElementById(`waitingPatients${roomId}`);
        waitingListElement.innerHTML = patientList.length > 0 ? "" : "대기자가 없습니다.";

        // 최대 3명까지만 출력
        const visiblePatients = patientList.slice(0, 3);

        visiblePatients.forEach((patient, index) => {
            const div = document.createElement("div");
            div.classList.add("waiting-item");

            // 시간 포맷팅 (HH:MM:SS → HH:MM)
            const time = patient.JUPSUTIME ? patient.JUPSUTIME.substring(0, 5) : "";

            div.innerHTML = `
            <span class="waiting-index">${index + 1}</span>
            <span class="waiting-time">${time}</span>
            <span class="waiting-name">${patient.SNAME}</span>
            <span class="waiting-suffix">님</span>
            `;
            waitingListElement.appendChild(div);
        });
    }



    /**
     * 샘플 데이터 가져오기 (실제 API 요청 시 fetch() 사용)
     */
     function getSampleData() {
      return new Promise(resolve => {
        setTimeout(() => {
          resolve([
            { DRCODE: "D93", SNAME: "김 * 정", JUPSUTIME: "10:00" },
            { DRCODE: "D93", SNAME: "이 * 평", JUPSUTIME: "10:10" },
            { DRCODE: "D93", SNAME: "은평 * 평", JUPSUTIME: "10:10" },
            { DRCODE: "D99", SNAME: "박 * 민", JUPSUTIME: "10:05" },
            { DRCODE: "D99", SNAME: "최 * 희", JUPSUTIME: "10:15" },
            { DRCODE: "D99", SNAME: "최 * 희", JUPSUTIME: "10:15" }
          ]);
        }, 1000);
      });
    }

    /**
     * 특정 API를 호출하여 JSON 데이터를 가져온 후 업데이트
     */
    async function getRoomData() {
        try {
        const response = await fetch("/api/cho.php");
        const data = await response.json();

        const room1Patients = data.filter(d => d.DRCODE.trim() === "D93");
        const room2Patients = data.filter(d => d.DRCODE.trim() === "D99");

        updateRoomData("1", room1Patients, "1");
        updateRoomData("2", room2Patients, "2");

        } catch (error) {
        console.error("초음파 대기자 데이터 불러오기 실패:", error);
        }
    }

    /**
     * 페이지 로드 시 실행될 초기화 함수
     */
    function initializePage() {
      updateDateTime();
      getRoomData();
      setInterval(updateDateTime, 5000);
      setInterval(getRoomData, 5000);
    }

    document.addEventListener("DOMContentLoaded", initializePage);
  </script>
</body>
</html>
