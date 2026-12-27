<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Calendar — A•H•C Medical Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.theme === 'dark') document.documentElement.classList.add('dark');
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --maroon: #6b0f2c;
            --maroon-soft: #f9e8ee;
            --cream: #F9E7B7;
            --white: #ffffff;
            --border: #e5e7eb;
            --green: #0f766e;
            --green-soft: #e6f6f4;
            --amber: #b45309;
            --amber-soft: #fef3c7;
            --red-soft: #fee2e2;
            --shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
            --radius: 14px;
        }

        body { background: var(--cream); font-family: system-ui, -apple-system, sans-serif; margin: 0; color: #1f1318; }
        .cal-grid { display: grid; grid-template-columns: 360px 1fr; gap: 22px; align-items: start; max-width: 1200px; margin: 0 auto; }
        .card { background: var(--white); border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow); margin-bottom: 20px; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .card-title { font-size: 16px; font-weight: 700; }

        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 20px; }
        .stat-card { background: var(--white); border-radius: var(--radius); padding: 16px 18px; box-shadow: var(--shadow); }
        .stat-card h3 { font-size: 22px; margin: 4px 0; color: var(--maroon); }
        .stat-card span, .stat-card small { font-size: 12px; color: #6b7280; }

        .cal-controls { display: flex; gap: 10px; margin-bottom: 14px; }
        .cal-controls select { flex: 1; padding: 7px 10px; border: 1px solid var(--border); border-radius: 8px; }
        .weekdays, .days { display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; gap: 4px; }
        .weekdays div { font-size: 11.5px; color: #6b7280; font-weight: 600; padding-bottom: 6px; }

        .day {
            aspect-ratio: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;
            border-radius: 10px; font-size: 13px; cursor: pointer; position: relative; border: 1.5px solid transparent;
        }
        .day:hover { background: #f3f4f6; }
        .day.today { border-color: var(--maroon); color: var(--maroon); font-weight: 700; }
        .day.leave { background: #e11d48; color: #fff; font-weight: 700; }
        .day.selected { background: var(--maroon); color: #fff; font-weight: 700; }
        .day.leave.selected { outline: 3px solid rgba(107, 15, 44, 0.3); }
        .tiny-dot { width: 4px; height: 4px; border-radius: 50%; background: var(--green); position: absolute; bottom: 5px; }
        .day.selected .tiny-dot, .day.leave .tiny-dot { background: rgba(255,255,255,0.85); }

        .leave-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 12px; background: var(--red-soft); border-left: 3px solid #e11d48;
            border-radius: 8px; margin-bottom: 8px; font-size: 13px;
        }
        .alert-banner {
            background: var(--amber-soft); border-left: 4px solid var(--amber); color: #92400e;
            padding: 10px 14px; border-radius: 8px; font-size: 12.5px; margin-bottom: 14px; display: none;
        }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
        .field label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; }
        .field select, .field input, .field textarea {
            width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 13.5px; box-sizing: border-box;
        }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .badge-duty { background: var(--green-soft); color: var(--green); }
        .badge-leave { background: var(--red-soft); color: #b91c1c; }

        .btn { padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; }
        .btn-primary { background: var(--maroon); color: #fff; }
        .btn-outline { background: #fff; border: 1px solid var(--border); color: #374151; }
        .btn-link { background: none; border: none; color: #9f1239; font-size: 12px; font-weight: 600; cursor: pointer; }

        .appt-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 14px; border: 1px solid var(--border); border-radius: 10px; margin-bottom: 10px;
        }
        .appt-time {
            font-size: 12px; font-weight: 700; color: var(--maroon);
            background: var(--maroon-soft); padding: 4px 10px; border-radius: 6px; margin-right: 10px;
        }

        @media (max-width: 960px) {
            .cal-grid, .stats-row, .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="bg-[#F9E7B7] dark:bg-[#240A12] text-slate-800 dark:text-white font-sans antialiased">

<div class="flex min-h-screen">
    <!-- Left Sidebar -->
    <aside class="w-64 sticky top-0 h-screen bg-white dark:bg-[#4A3A40] border-r border-[#eadfe3] dark:border-[#A83D5A]/40 flex flex-col justify-between p-4 shrink-0">
        <div>
            <div class="flex items-center gap-3 px-2 mb-8">
                <div class="w-11 h-9 rounded-lg bg-[#6b1d3a] text-white flex items-center justify-center font-bold text-xs tracking-tight">
                    A•H•C
                </div>
                <div>
                    <h1 class="font-bold text-[#1f1318] dark:text-[#A83D5A] leading-tight">A•H•C Doctor</h1>
                    <p class="text-xs text-[#735c65] dark:text-[#D98A9B]">Medical Clinic Portal</p>
                </div>
            </div>

            <nav class="space-y-1 text-sm font-medium">
                <a href="{{ route('doctor.dashboard') }}" onclick="localStorage.setItem('doctorTab', 'dashboard')"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('doctor.dashboard') }}" onclick="localStorage.setItem('doctorTab', 'appointments')"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>My Appointments</span>
                </a>
                <a href="{{ route('doctor.calendar.index') }}"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#6b1d3a] text-white transition">
                    <span>My Calendar</span>
                </a>
                <a href="{{ route('doctor.dashboard') }}" onclick="localStorage.setItem('doctorTab', 'services')"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>My Services</span>
                </a>
                <a href="{{ route('doctor.profile.index') }}"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>Profile</span>
                </a>
            </nav>
        </div>

        <!-- AvatarDropdown (Logout only) -->
        <div class="pt-4 border-t border-[#eadfe3] dark:border-[#A83D5A]/40 relative" x-data="{ open: false }">
            <button type="button" @click="open = !open"
                    class="w-full flex items-center gap-3 px-2 py-1.5 rounded-xl hover:bg-[#faf8f9] dark:hover:bg-[#240A12] transition text-left">
                <div class="w-9 h-9 rounded-full bg-[#f9eef2] dark:bg-[#240A12] text-[#6b1d3a] dark:text-[#D98A9B] font-bold flex items-center justify-center text-sm shrink-0">
                    {{ substr($doctor->first_name ?? auth()->user()->first_name, 0, 1) }}{{ substr($doctor->last_name ?? auth()->user()->last_name, 0, 1) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold truncate">Dr. {{ $doctor->first_name ?? auth()->user()->first_name }} {{ $doctor->last_name ?? auth()->user()->last_name }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-300 truncate">{{ $doctor->specialization ?? 'Doctor' }}</p>
                </div>
            </button>

            <div x-show="open" @click.away="open = false" x-transition
                 class="absolute bottom-full left-0 mb-2 w-40 rounded-xl border border-[#eadfe3] dark:border-[#A83D5A]/40 bg-white dark:bg-[#4A3A40] p-1.5 shadow-lg z-50"
                 style="display: none;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-3 py-2 rounded-lg text-xs font-semibold text-red-700 dark:text-red-400 hover:bg-red-50 dark:hover:bg-[#240A12] transition">
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-1 p-6 lg:p-8 overflow-x-hidden flex flex-col justify-between">
        <div>

<div class="cal-grid">
    <div>
        <div class="card">
            <div class="card-title" style="margin-bottom: 12px;">My Calendar</div>
            <div class="cal-controls">
                <select id="monthSelect"></select>
                <select id="yearSelect"></select>
            </div>
            <div class="weekdays">
                <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
            </div>
            <div class="days" id="calendarDays"></div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Tagged Leaves</div>
                <span style="font-size:12px; color:#6b7280;" id="leaveCount">0 dates</span>
            </div>
            <div id="leavesList"></div>
        </div>

        <div class="card">
            <div class="card-title" style="margin-bottom:10px;">Regular Duty Hours</div>
            <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:13px;">
                <span>Mon – Fri</span><strong>8:00 AM – 5:00 PM</strong>
            </div>
            <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:13px;">
                <span>Saturday</span><strong>8:00 AM – 12:00 PM</strong>
            </div>
            <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:13px;">
                <span>Lunch Break (Daily)</span><strong>12:00 PM – 1:00 PM</strong>
            </div>
            <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:13px;">
                <span>Max Reading Slots</span><strong>20 patients / day</strong>
            </div>
        </div>
    </div>

    <div>
        <div class="stats-row">
            <div class="stat-card">
                <span>Scheduled This Month</span>
                <h3>{{ $stats['scheduled_month'] }}</h3>
                <small>X-Ray &amp; Ultrasound readings</small>
            </div>
            <div class="stat-card">
                <span>Days Off</span>
                <h3 id="statDaysOff">{{ $stats['days_off_month'] }}</h3>
                <small>Includes emergency leave</small>
            </div>
            <div class="stat-card">
                <span>Remaining Leave Credits</span>
                <h3>{{ $stats['remaining_credits'] }}</h3>
                <small>Out of 15 annual days</small>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title" id="selectedDateHeading">Select a date</div>
                    <small style="color:#6b7280;">Manage availability, remarks, or reliever doctor.</small>
                </div>
                <span class="badge badge-duty" id="dayStatusBadge">On Duty</span>
            </div>

            <div class="alert-banner" id="conflictAlert">
                <strong>Heads up:</strong> Scheduled diagnostic appointments exist on this date. Marking leave will notify the front desk to reassign patients.
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="statusSelect">Availability Status</label>
                    <select id="statusSelect">
                        <option value="duty">On Duty (Accepting Patients)</option>
                        <option value="half">Half-Day Duty (AM Only)</option>
                        <option value="leave">On Leave / Emergency</option>
                    </select>
                </div>
                <div class="field">
                    <label for="relieverInput">Reliever / Covering Doctor</label>
                    <input type="text" id="relieverInput" placeholder="e.g., Dr. Marco Reyes">
                </div>
            </div>

            <div class="field">
                <label for="remarksInput">Leave / Shift Remarks</label>
                <textarea id="remarksInput" rows="2" placeholder="Emergency, Medical Conference, etc."></textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:12px;">
                <button class="btn btn-outline" id="clearLeaveBtn">Reset to On Duty</button>
                <button class="btn btn-primary" id="saveDateBtn">Save Changes</button>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Scheduled Diagnostic Readings &amp; Procedures</div>
                <span style="font-size:12px; color:#6b7280;" id="apptCountLabel">0 appointments</span>
            </div>
            <div id="appointmentsList"></div>
        </div>
    </div>
</div>

<script>
    const csrfToken = '{{ csrf_token() }}';
    const saveUrl = '{{ route("doctor.calendar.save") }}';
    const destroyBaseUrl = '{{ url("/doctor/calendar") }}';

    const leaves = @json($leaves);
    const appointments = @json($appointments);

    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const fullMonths = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    const dayNames = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

    let currentYear = {{ $year }};
    let currentMonth = {{ $month - 1 }};
    let selectedDate = `${currentYear}-${String(currentMonth + 1).padStart(2,'0')}-07`;
    const todayKey = '{{ now()->format("Y-m-d") }}';

    const monthSelect = document.getElementById('monthSelect');
    const yearSelect = document.getElementById('yearSelect');

    months.forEach((m, i) => monthSelect.add(new Option(m, i, i === currentMonth, i === currentMonth)));
    for (let y = 2025; y <= 2028; y++) yearSelect.add(new Option(y, y, y === currentYear, y === currentYear));

    const pad = n => String(n).padStart(2, '0');
    const toKey = (y, m, d) => `${y}-${pad(m + 1)}-${pad(d)}`;

    function renderCalendar() {
        const container = document.getElementById('calendarDays');
        container.innerHTML = '';
        const firstDay = new Date(currentYear, currentMonth, 1).getDay();
        const totalDays = new Date(currentYear, currentMonth + 1, 0).getDate();

        for (let i = 0; i < firstDay; i++) {
            const empty = document.createElement('div');
            empty.className = 'day';
            container.appendChild(empty);
        }

        for (let d = 1; d <= totalDays; d++) {
            const key = toKey(currentYear, currentMonth, d);
            const el = document.createElement('div');
            el.className = 'day';
            el.textContent = d;

            if (key === todayKey) el.classList.add('today');
            if (leaves[key]) el.classList.add('leave');
            if (key === selectedDate) el.classList.add('selected');
            if (appointments[key]?.length) {
                el.innerHTML += '<span class="tiny-dot"></span>';
            }

            el.onclick = () => {
                selectedDate = key;
                renderCalendar();
                renderDetails();
            };
            container.appendChild(el);
        }
        renderLeavesList();
    }

    function renderDetails() {
        const [y, m, d] = selectedDate.split('-').map(Number);
        const dt = new Date(y, m - 1, d);
        document.getElementById('selectedDateHeading').textContent =
            `${dayNames[dt.getDay()]}, ${fullMonths[m - 1]} ${d}, ${y}`;

        const info = leaves[selectedDate];
        const badge = document.getElementById('dayStatusBadge');
        document.getElementById('statusSelect').value = info ? info.status : 'duty';
        document.getElementById('remarksInput').value = info ? (info.remarks || '') : '';
        document.getElementById('relieverInput').value = info ? (info.reliever_name || '') : '';

        badge.textContent = info ? (info.status === 'leave' ? 'On Leave' : 'Half-Day') : 'On Duty';
        badge.className = `badge ${info ? 'badge-leave' : 'badge-duty'}`;

        const dayAppts = appointments[selectedDate] || [];
        document.getElementById('conflictAlert').style.display = (info && dayAppts.length > 0) ? 'block' : 'none';
        document.getElementById('apptCountLabel').textContent = `${dayAppts.length} appointment${dayAppts.length === 1 ? '' : 's'}`;

        const list = document.getElementById('appointmentsList');
        if (!dayAppts.length) {
            list.innerHTML = `<div style="text-align:center; padding:22px; color:#6b7280; border:1px dashed #e5e7eb; border-radius:10px; font-size:13px;">No diagnostic readings scheduled for this date.</div>`;
        } else {
            list.innerHTML = dayAppts.map(a => `
                <div class="appt-item">
                    <div style="display:flex; align-items:center;">
                        <span class="appt-time">${a.time}</span>
                        <div>
                            <div style="font-weight:600; font-size:14px;">${a.patient}</div>
                            <div style="font-size:12px; color:#6b7280;">${a.test}</div>
                        </div>
                    </div>
                    <span class="badge ${info ? 'badge-leave' : 'badge-duty'}">${info ? 'Pending Reassign' : a.status}</span>
                </div>
            `).join('');
        }
    }

    function renderLeavesList() {
        const container = document.getElementById('leavesList');
        const keys = Object.keys(leaves).sort();
        document.getElementById('leaveCount').textContent = `${keys.length} date${keys.length === 1 ? '' : 's'}`;
        document.getElementById('statDaysOff').textContent = keys.length;

        if (!keys.length) {
            container.innerHTML = '<div style="font-size:12.5px; color:#6b7280;">No leaves tagged.</div>';
            return;
        }

        container.innerHTML = keys.map(k => {
            const [, m, d] = k.split('-').map(Number);
            return `
                <div class="leave-item">
                    <div><strong>${months[m - 1]} ${pad(d)}:</strong> ${leaves[k].remarks || 'Leave'}</div>
                    <button class="btn-link" onclick="removeLeave('${k}')">Remove</button>
                </div>
            `;
        }).join('');
    }

    async function saveDate() {
        const payload = {
            leave_date: selectedDate,
            status: document.getElementById('statusSelect').value,
            reliever_name: document.getElementById('relieverInput').value.trim(),
            remarks: document.getElementById('remarksInput').value.trim(),
        };

        const res = await fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });

        if (res.ok) {
            if (payload.status === 'duty') {
                delete leaves[selectedDate];
            } else {
                leaves[selectedDate] = {
                    leave_date: selectedDate,
                    status: payload.status,
                    reliever_name: payload.reliever_name,
                    remarks: payload.remarks || (payload.status === 'leave' ? 'On Leave' : 'Half-Day'),
                };
            }
            renderCalendar();
            renderDetails();
        }
    }

    window.removeLeave = async function(date) {
        const res = await fetch(`${destroyBaseUrl}/${date}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        });

        if (res.ok) {
            delete leaves[date];
            renderCalendar();
            renderDetails();
        }
    };

    document.getElementById('saveDateBtn').onclick = saveDate;
    document.getElementById('clearLeaveBtn').onclick = () => window.removeLeave(selectedDate);
    monthSelect.onchange = e => { currentMonth = +e.target.value; renderCalendar(); };
    yearSelect.onchange = e => { currentYear = +e.target.value; renderCalendar(); };

    renderCalendar();
    renderDetails();
</script>
        </div>
        @include('partials.clinic-vmo')
    </main>
</div>
</body>
</html>
