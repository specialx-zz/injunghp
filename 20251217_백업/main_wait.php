<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <title>인정병원</title>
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
      overflow: hidden;
    }

    /* 1920x1080 고정 컨테이너 */
    .container {
      width: 1920px;
      height: 1080px;
      margin: 0 auto;
      position: relative;
      background: url("main_wait.jpg") no-repeat center center;
      background-size: cover;
    }

    /* 날짜/시간 */
    .date-time {
      position: absolute;
      top: 47px;
      right: 58px;
      font-size: 37px;
      color: #64574D;
    }

    /* 원장 그룹 */
    .doctor-group-wrapper {
      display: none; /* 기본적으로 숨김 */
      position: absolute;
      width: 100%;
      height: 100%;
      opacity: 0;
    }

    /* 애니메이션 */
    .fade-in {
      animation: fadeIn 1s forwards;
    }

    .fade-out {
      animation: fadeOut 1s forwards;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes fadeOut {
      from { opacity: 1; }
      to { opacity: 0; }
    }

    /* 원장별 그룹 */
    .doctor-group {
      position: absolute;
      font-size: 28px;
      color: #64574D;
    }

    /* 원장명 */
    .doctor-name {
      font-weight: bold;
      font-size: 60px;
      margin-bottom: 10px;
    }

    /* 대기자 목록 */
    .queue {
      font-size: 54px;
      line-height: 1.5;
      list-style-type: none;
      padding: 0;
      margin: 0;
      margin-top: 30px;
    }

    /* 각 원장별 위치 */
    .doctor1, .doctor6 { top: 145px; left: 86px; }
    .doctor2, .doctor7 { top: 145px; left: 455px; }
    .doctor3, .doctor8 { top: 145px; left: 822px; }
    .doctor4, .doctor9 { top: 145px; left: 1187px; }
    .doctor5, .doctor10 { top: 145px; left: 1554px; }

    /* 공지사항 */
    .notice {
      position: absolute;
      bottom: 59px;
      left: 420px;
      width: 1410px;
      height: 50px;
      font-size: 44px;
      color: #000;
      overflow: hidden;
      white-space: nowrap;
      display: flex;
      align-items: center;
    }

    /* 공지사항 텍스트 */
    .notice-content {
      display: inline-block;
      white-space: nowrap;
      will-change: transform;
      padding-left: 100%;
      animation: marquee 20s linear infinite;
    }

    @keyframes marquee {
      0% { transform: translateX(0); }
      100% { transform: translateX(-100%); }
    }

  </style>
</head>

<body>
  <div class="container">

    <!-- 날짜/시간 -->
    <div class="date-time" id="dateTime"></div>

    <!-- 원장별 대기자 목록 그룹1 -->
    <div class="doctor-group-wrapper" id="group-1">
      <div class="doctor-group doctor1" data-doctor="D01">
        <div class="doctor-name"></div>
        <ul class="queue"></ul>
      </div>

      <div class="doctor-group doctor2" data-doctor="D40">
        <div class="doctor-name"></div>
        <ul class="queue"></ul>
      </div>

      <div class="doctor-group doctor3" data-doctor="D04">
        <div class="doctor-name"></div>
        <ul class="queue"></ul>
      </div>

      <div class="doctor-group doctor4" data-doctor="D02">
        <div class="doctor-name"></div>
        <ul class="queue"></ul>
      </div>

      <div class="doctor-group doctor5" data-doctor="D36">
        <div class="doctor-name"></div>
        <ul class="queue"></ul>
      </div>
    </div>

    <!-- 원장별 대기자 목록 그룹2 -->
    <div class="doctor-group-wrapper" id="group-2">
      <div class="doctor-group doctor6" data-doctor="D03">
        <div class="doctor-name"></div>
        <ul class="queue"></ul>
      </div>

      <div class="doctor-group doctor7" data-doctor="D56">
        <div class="doctor-name"></div>
        <ul class="queue"></ul>
      </div>

      <div class="doctor-group doctor8" data-doctor="D57">
        <div class="doctor-name"></div>
        <ul class="queue"></ul>
      </div>
    </div>

    <!-- 공지사항 -->
    <div class="notice">
      <div class="notice-content" id="noticeContent">
        진료 전 반드시 혈압과 체중을 측정하고 대기하시기 바랍니다. 진료는 예약 환자 우선으로 호명됩니다. 임신성 당뇨 및 태동검사 예정인 산모님께서는 반드시 예진실로 방문 바랍니다.
      </div>
    </div>
  </div>

  <script>
    let doctorNames = {}; // doctorNames.json 데이터를 담을 객체

    /**
     * 초기화 함수
     */
    async function initializePage() {
      await loadDoctorNames(); // doctorNames.json 로드
      updateDateTime();
      getAllDoctorsQueue();
      initializeMarquee();
      setInterval(updateDateTime, 1000); // 시간 업데이트
      setInterval(await getAllDoctorsQueue, 5000); // 5초 데이터 갱신
      startGroupRotation(); // 의사 그룹 순환 시작
    }

    document.addEventListener("DOMContentLoaded", initializePage);

    /**
     * doctorNames.json 로드
     */
    async function loadDoctorNames() {
      try {
        const timestamp = new Date().getTime();
        const response = await fetch(`doctorNames.json?t=${timestamp}`);
        doctorNames = await response.json();
        console.log("Doctor Names Loaded:", doctorNames);
      } catch (error) {
        console.error("Failed to load doctorNames.json:", error);
      }
    }

    let currentGroupIndex = 1; // 현재 표시 중인 그룹 인덱스

    /**
     * 그룹 순환 표시 (20초마다)
     */
    function startGroupRotation() {
      showGroup(currentGroupIndex);

      setInterval(() => {
        const nextGroupIndex = currentGroupIndex === 1 ? 2 : 1;
        transitionGroups(currentGroupIndex, nextGroupIndex);
        currentGroupIndex = nextGroupIndex;
      }, 20000); // 20초마다 그룹 전환
    }

    /**
     * 그룹 전환 (페이드 인/아웃)
     */
    function transitionGroups(currentIndex, nextIndex) {
      const currentGroup = document.getElementById(`group-${currentIndex}`);
      const nextGroup = document.getElementById(`group-${nextIndex}`);

      currentGroup.classList.remove("fade-in");
      currentGroup.classList.add("fade-out");

      nextGroup.classList.remove("fade-out");
      nextGroup.classList.add("fade-in");
      nextGroup.style.display = "block";

      setTimeout(() => {
        currentGroup.style.display = "none";
      }, 1000);
    }

    /**
     * 특정 그룹을 처음 표시
     */
    function showGroup(groupIndex) {
      const group = document.getElementById(`group-${groupIndex}`);
      if (group) {
        group.style.display = "block";
        group.classList.add("fade-in");
      }
    }

    /**
     * 모든 의사의 대기자 목록을 가져오는 함수
     */
    async function getAllDoctorsQueue() {
        await loadDoctorNames();
        const today = new Date().toISOString().split('T')[0];
        const timestamp = new Date().getTime();

        fetch(`/api/patients.php?t=${timestamp}`)
            .then(response => response.json())
            .then(data => {
            Object.keys(doctorNames).forEach(drCode => {
                const doctorPatients = data.filter(patient => patient.DRCODE.trim() === drCode);
                const patientNames = doctorPatients.map(patient => patient.SNAME);
                updateDoctorInfo(drCode, doctorNames[drCode], patientNames);
            });
            })
            .catch(error => {
            console.error("Error fetching data:", error);
        });
    }


    /**
     * 특정 원장의 정보 업데이트
     */
    function updateDoctorInfo(doctorCode, doctorName, patients) {
      const doctorGroup = document.querySelector(`.doctor-group[data-doctor="${doctorCode}"]`);
      if (doctorGroup) {
        const doctorNameElement = doctorGroup.querySelector(".doctor-name");
        if (doctorNameElement) doctorNameElement.textContent = doctorName;

        const queueList = doctorGroup.querySelector(".queue");
        if (queueList) {
          queueList.innerHTML = "";
          patients.slice(0, 8).forEach((name, index) => {
            const li = document.createElement("li");
            li.innerHTML = `${index + 1}&nbsp;&nbsp;&nbsp;&nbsp;${name}`;
            queueList.appendChild(li);
          });
        }
      }
    }

    /**
     * 현재 날짜와 시간을 실시간으로 업데이트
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
      const seconds = String(now.getSeconds()).padStart(2, '0');

      const formattedDateTime = `${year}년 ${month}월 ${date}일 (${day}) ${hours}:${minutes}:${seconds}`;

      document.getElementById("dateTime").textContent = formattedDateTime;
    }

    /**
     * 공지사항 무한 스크롤 초기화
     */
    function initializeMarquee() {
      const noticeContent = document.getElementById("noticeContent");
      const contentWidth = noticeContent.offsetWidth;
      const containerWidth = document.querySelector('.notice').offsetWidth;
      const scrollSpeed = (contentWidth + containerWidth) / 300;

      noticeContent.style.animationDuration = `${scrollSpeed}s`;

      window.addEventListener("resize", () => {
        initializeMarquee();
      });
    }

  </script>
</body>
</html>
