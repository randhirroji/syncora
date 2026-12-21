@extends('layouts.backend')


@section('css_after')
  <style type="text/css">
    .calendar { background:#fff; padding:20px; border-radius:12px; }
    .calendar-day {
      width:14.28%;
      height:150px;
      border:1px solid #eee;
      padding:5px;
      cursor:pointer;
    }
    .calendar-day:hover { background:#f1f3f5; }
    .today { border:2px solid #0d6efd; border-radius:8px; }
    .event {
      font-size:12px;
      background:#0d6efd;
      color:#fff;
      padding:2px 4px;
      border-radius:4px;
      margin-top:4px;
      display:block;
    }
    .timesheets {
      font-size:12px;
      background:#dc3545;
      color:#fff;
      padding:2px 4px;
      border-radius:4px;
      margin-top:4px;
      display:block;
    }

  </style>
@endsection

@section('content')
    <div class="container my-5">
      <div class="calendar">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <button class="btn btn-outline-primary btn-sm" onclick="changeMonth(-1)">Prev</button>
          <h4 id="monthYear"></h4>
          <button class="btn btn-outline-primary btn-sm" onclick="changeMonth(1)">Next</button>
        </div>

        <!-- Week Days -->
        <div class="row text-center fw-bold mb-2">
          <div class="col">Sun</div>
          <div class="col">Mon</div>
          <div class="col">Tue</div>
          <div class="col">Wed</div>
          <div class="col">Thu</div>
          <div class="col">Fri</div>
          <div class="col">Sat</div>
        </div>

        <!-- Calendar Grid -->
        <div id="calendarDays" class="d-flex flex-wrap"></div>

      </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="modalDate" class="modal-title"></h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div>
              
            </div>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
  <script type="text/javascript">
    let currentDate = new Date();

    const timesheets = <?php echo json_encode($timesheet_list);?>;

    function renderCalendar() {
      const monthYear = document.getElementById("monthYear");
      const calendarDays = document.getElementById("calendarDays");

      calendarDays.innerHTML = "";

      let year = currentDate.getFullYear();
      let month = currentDate.getMonth();

      monthYear.innerText = currentDate.toLocaleString("default", { month: "long", year: "numeric" });

      let firstDay = new Date(year, month, 1).getDay();
      let totalDays = new Date(year, month + 1, 0).getDate();

      // Empty slots
      for (let i = 0; i < firstDay; i++) {
        calendarDays.innerHTML += `<div class="calendar-day text-muted"></div>`;
      }

      // Days
      for (let day = 1; day <= totalDays; day++) {
        let dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
        let isToday = new Date().toDateString() === new Date(year, month, day).toDateString();

        let eventHtml = "";
        if (timesheets[dateStr]) {
          timesheets[dateStr].forEach(e => {
            eventHtml += `<div class="timesheets" onclick="showEvent('${dateStr}','${e.title}')">${e.title}</div>`;
          });
        }

        calendarDays.innerHTML += `
          <div class="calendar-day ${isToday ? 'today' : ''}">
            <div><strong>${day}</strong></div>
            ${eventHtml}
          </div>
        `;
      }
    }

    function changeMonth(direction) {
      currentDate.setMonth(currentDate.getMonth() + direction);
      renderCalendar();
    }

    function showEvent(date,title) {
      console.log(title);
      document.getElementById("modalDate").innerText = date;
      new bootstrap.Modal(document.getElementById("eventModal")).show();
    }

    renderCalendar();

  </script>
@endsection