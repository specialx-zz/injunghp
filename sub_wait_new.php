<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <title>인정병원 - 진료실 대기</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/moonspam/NanumSquare@1.0/nanumsquare.css">
  <style>
    html, body { margin: 0; padding: 0; width: 100%; height: 100%; font-family: 'NanumSquare', sans-serif; }
    .container { width: 1080px; height: 1920px; margin: 0 auto; position: relative; background: url("sub_order_wait_20250225.jpg?ver=1") no-repeat center center; background-size: cover; }
    .doctor-info { position: absolute; top: 189px; left: 115px; text-align: center; }
    .doctor-photo { width: 298px; height: 455px; background: #ccc; }
    .doctor-name { position: absolute; top: 750px; left: 81px; width: 367px; font-size: 60px; font-weight: bold; color: #64574D; text-align: center; }
    .room-number { position: absolute; top: 190px; left: 767px; font-size: 200px; font-weight: 900; color: #E87722; }
    .department { position: absolute; top: 471px; left: 483px; font-size: 98px; width: 477px; font-weight: bold; color: #64574D; background: #fff; border-radius: 15px; padding: 15px 20px; text-align: center; }
    .date-time { width: 487px; position: absolute; top: 693px; left: 482px; font-size: 35px; color: #64574D; background: #fff; border-radius: 15px; padding: 10px 15px; text-align: center; }
    .date-year-date { display: block; font-size: 46px; font-weight: bold; }
    .date-weekday { display: block; font-size: 50px; margin-top: 5px; }
    .waiting-list { position: absolute; top: 1048px; left: 94px; width: 410px; height: 776px; background: #fff; border-radius: 15px; overflow-y: auto; }
    .pending-orders-list { position: absolute; top: 1048px; left: 570px; width: 410px; height: 776px; background: #fff; border-radius: 15px; overflow-y: auto; }
    .waiting-patients { font-size: 81px; color: #64574D; line-height: 2.1; }
    .waiting-item, .pending-order-item { display: flex; justify-content: space-between; width: 100%; align-items: center; }
    .waiting-name, .pending-order-name { flex-grow: 1; text-align: left; font-weight: bold; font-size: 72px; }
    .waiting-name .number, .pending-order-name .number { font-weight: normal; color: #797979; font-size: 60px; }
    .waiting-suffix, .pending-suffix { text-align: right; flex-shrink: 0; margin-left: 10px; font-size: 45px; font-weight: normal; color: #797979; }
    #statusTimeDisplay { display:none; position:absolute; top:1292px; width:100%; left:490px; font-size:48px; font-weight:bold; color:#000;z-index:10; }
  </style>
</head>
<body>
  <div class="container">
    <div class="doctor-info"><img id="doctorPhoto" class="doctor-photo" src="" alt="진료의 사진"></div>
    <div class="doctor-name" id="doctorName">--</div>
    <div class="room-number" id="roomNumber">--</div>
    <div class="department" id="departmentName">산부인과</div>
    <div class="date-time">
      <span class="date-year-date" id="dateYearDate">--</span>
      <span class="date-weekday" id="dateWeekday">--</span>
    </div>
    <div class="waiting-list"><div class="waiting-patients" id="waitingPatients"></div></div>
    <div class="pending-orders-list"><div class="waiting-patients" id="pendingOrders"></div></div>
    <div id="statusTimeDisplay"></div>
  </div>

  <script>
    function updateDateTime() {
      const now = new Date();
      document.getElementById("dateYearDate").textContent = `${now.getFullYear()} ${String(now.getMonth() + 1).padStart(2, '0')}.${String(now.getDate()).padStart(2, '0')}`;
      document.getElementById("dateWeekday").textContent = ["일요일", "월요일", "화요일", "수요일", "목요일", "금요일", "토요일"][now.getDay()];
    }

    async function updateRoomData(roomNumber, doctorName, drCode, patients) {
      const imgT = new Date().getTime();
      document.getElementById("roomNumber").textContent = roomNumber;
      document.getElementById("doctorName").textContent = doctorName;
      document.getElementById("doctorPhoto").src = `./images/${drCode.trim()}.jpg?t=${imgT}`;
      const el = document.getElementById("waitingPatients");
      el.innerHTML = "";
      patients.slice(0, 5).forEach((name, idx) => {
        el.innerHTML += `<div class="waiting-item"><span class="waiting-name"><span class="number">${idx+1}</span>&nbsp;&nbsp;${name}</span><span class="waiting-suffix">님</span></div>`;
      });
    }

    async function updatePendingOrders(orders) {
      const el = document.getElementById("pendingOrders");
      el.innerHTML = "";
      orders.slice(0, 5).forEach((name, idx) => {
        el.innerHTML += `<div class="pending-order-item"><span class="pending-order-name"><span class="number">${idx+1}</span>&nbsp;&nbsp;${name}</span><span class="pending-suffix">님</span></div>`;
      });
    }

    async function getRoomData(roomNumber) {
      try {
        const t = new Date().getTime();
        const drCode = (await (await fetch(`rooms.json?t=${t}`)).json())[roomNumber] || 'D40';
        const doctorName = (await (await fetch(`doctorNames.json?t=${t}`)).json())[drCode] || '알 수 없음';
        const patients = (await (await fetch(`/api/patients.php?room_number=${roomNumber}&dr_code=${drCode}`)).json()).map(p => p.SNAME.trim());
        updateRoomData(roomNumber, doctorName, drCode, patients);
      } catch (e) { console.error("진료실 데이터 실패", e); }
    }

    async function getPendingOrders(roomNumber) {
      try {
        const t = new Date().getTime();
        const drCode = (await (await fetch(`rooms.json?t=${t}`)).json())[roomNumber] || 'D40';
        const orders = (await (await fetch(`/api/pending_orders.php?dr_code=${drCode}&t=${t}`)).json()).map(p => p.SNAME.trim());
        updatePendingOrders(orders);
      } catch (e) { console.error("검사 대기자 실패", e); }
    }

    async function checkRoomStatus(roomNumber) {
      try {
        const t = new Date().getTime();
        const statusData = (await (await fetch(`roomsStatus.json?t=${t}`)).json())[roomNumber] || { status: '진료중' };
        const status = statusData.status || '진료중';
        const start = statusData.start_time || '';
        const end = statusData.end_time || '';

        const container = document.querySelector('.container');
        const waitList = document.querySelector('.waiting-list');
        const pendingList = document.querySelector('.pending-orders-list');
        const timeDisplay = document.getElementById('statusTimeDisplay');

        const isWait = !status || status === '진료중';

        if (isWait) {
          window.__isPaused__ = false;
          container.style.backgroundImage = 'url("sub_order_wait_20250225.jpg?ver=1")';
          waitList.style.display = 'block';
          pendingList.style.display = 'block';
          timeDisplay.style.display = 'none';
          if (window.__statusToggleInterval__) {
            clearInterval(window.__statusToggleInterval__);
            window.__statusToggleInterval__ = null;
          }
        } else {
          window.__isPaused__ = true;
          const bgImage = status === '수술중' ? 'sub_wait_susul.jpg' : 'sub_wait_bunman.jpg';
          timeDisplay.textContent = start && end ? `${start} ~ ${end}` : '';

          // ✨ 처음 상태 진입할 때만 토글 타이머 설정
          if (!window.__statusToggleInterval__) {
            window.__toggleState__ = false;
            window.__statusToggleInterval__ = setInterval(() => {
              window.__toggleState__ = !window.__toggleState__;
              if (window.__toggleState__) {
                container.style.backgroundImage = 'url("sub_order_wait_20250225.jpg?ver=1")';
                waitList.style.display = 'block';
                pendingList.style.display = 'block';
                timeDisplay.style.display = 'none';
              } else {
                container.style.backgroundImage = `url("${bgImage}")`;
                waitList.style.display = 'none';
                pendingList.style.display = 'none';
                timeDisplay.style.display = 'block';
              }
            }, 30000);
          }
          // ✅ checkRoomStatus 내에서는 토글 강제 적용 금지
        }
      } catch (e) {
        console.error("상태 체크 실패", e);
      }
    }


    function initializePage() {
      const room = new URLSearchParams(location.search).get('room_number') || '01';
      updateDateTime();
      getRoomData(room);
      getPendingOrders(room);
      checkRoomStatus(room);
      setInterval(updateDateTime, 1000);
      setInterval(() => getRoomData(room), 5000);
      setInterval(() => getPendingOrders(room), 5000);
      setInterval(() => checkRoomStatus(room), 5000);
    }

    document.addEventListener("DOMContentLoaded", initializePage);
  </script>
</body>
</html>