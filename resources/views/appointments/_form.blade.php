{{-- Used by create and edit. $appointment is null on create. --}}
@php
    $field = 'w-full mt-1 px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm bg-white text-[#1f1318]';
    $label = 'block text-xs font-semibold text-[#735c65] dark:text-[#eadfe3]';
    $card = 'bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-6';
@endphp

<form method="POST" id="booking-form" class="grid lg:grid-cols-3 gap-6 items-start"
      action="{{ $appointment ? route('appointments.update', $appointment) : route('appointments.store') }}">
    @csrf
    @if ($appointment)
        @method('PUT')
    @endif

    <div class="{{ $card }} lg:col-span-2 grid sm:grid-cols-2 gap-4">
        @if ($isStaff)
            {{-- Admin and staff only book walk-ins. An online booking keeps its customer account. --}}
            @if ($appointment?->user_id)
                <p class="{{ $label }} sm:col-span-2">Patient
                    <span class="block mt-1 text-sm text-[#1f1318] dark:text-white">{{ $appointment->patient_name }} (registered account)</span>
                </p>
            @else
                <label class="{{ $label }}">Patient name
                    <input type="text" name="walk_in_name" required maxlength="100" class="{{ $field }}" value="{{ old('walk_in_name', $appointment?->walk_in_name) }}">
                    <span class="block mt-1 font-normal">The person who will be seen. For a child, the child's name.</span>
                    @error('walk_in_name') <span class="text-red-700 dark:text-red-300">{{ $message }}</span> @enderror
                </label>
                <label class="{{ $label }}">Contact number
                    <input type="text" name="walk_in_contact" required maxlength="20" class="{{ $field }}" value="{{ old('walk_in_contact', $appointment?->walk_in_contact) }}">
                    <span class="block mt-1 font-normal">For a child, the parent's or guardian's number.</span>
                    @error('walk_in_contact') <span class="text-red-700 dark:text-red-300">{{ $message }}</span> @enderror
                </label>
                <input type="hidden" name="patient_type" value="walk_in">
            @endif
        @endif

        <label class="{{ $label }} sm:col-span-2">Doctor
            <select name="doctor_id" id="doctor" required class="{{ $field }}">
                <option value="">Select a doctor</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(old('doctor_id', $appointment?->doctor_id) === (string) $doctor->id)
                            @disabled($doctor->doctors_status === 'on_leave')>
                        Dr. {{ $doctor->first_name }} {{ $doctor->last_name }} ({{ $doctor->specialization }}){{ $doctor->doctors_status === 'on_leave' ? ', on leave' : '' }}
                    </option>
                @endforeach
            </select>
            @error('doctor_id') <span class="text-red-700 dark:text-red-300">{{ $message }}</span> @enderror
        </label>

        <label class="{{ $label }}">Date
            <input type="date" name="appointment_date" id="date" required class="{{ $field }}"
                   @unless ($appointment) min="{{ today()->addDays($isStaff ? 1 : 0)->toDateString() }}" @endunless
                   value="{{ old('appointment_date', $appointment?->appointment_date) }}">
            @error('appointment_date') <span class="text-red-700 dark:text-red-300">{{ $message }}</span> @enderror
        </label>

        <div class="{{ $label }} sm:col-span-2">
            <p class="mb-2">Start time <span id="start-label" class="ml-1 text-sm font-bold text-[#6b1d3a] dark:text-white"></span></p>
            {{-- Kept for the form and the error checks. The buttons below fill it. --}}
            <input type="text" name="start_time" id="start" required tabindex="-1" aria-label="Start time" class="sr-only"
                   value="{{ old('start_time', $appointment?->start_time) }}">
            <div id="times" class="space-y-3"></div>
            <span class="block mt-2 font-normal">Lunch break is {{ \App\Support\AppointmentBooking::lunchLabel() }}. Greyed times are too late for the chosen services.</span>
            @error('start_time') <span class="text-red-700 dark:text-red-300">{{ $message }}</span> @enderror
        </div>

        <fieldset class="sm:col-span-2">
            <legend class="{{ $label }} mb-1">Services</legend>
            <div id="services" class="rounded-xl border border-[#eadfe3] dark:border-[#A83D5A]/40 divide-y divide-[#eadfe3] dark:divide-[#A83D5A]/40 text-sm">
                <p class="p-3.5 text-[#735c65] dark:text-[#eadfe3]">Select a doctor to see their services.</p>
            </div>
            @error('service_ids') <span class="text-xs font-semibold text-red-700 dark:text-red-300">{{ $message }}</span> @enderror
            @error('quantities.*') <span class="text-xs font-semibold text-red-700 dark:text-red-300">{{ $message }}</span> @enderror
        </fieldset>

        <label class="{{ $label }}">Appointment Type
            <select name="is_walk_in" class="w-full rounded-xl border border-[#eadfe3] px-3.5 py-2.5 text-sm bg-white">
                <option value="0" @selected(old('is_walk_in', $appointment?->is_walk_in ? '1' : '0') === '0')>Booked Appointment</option>
                <option value="1" @selected(old('is_walk_in', $appointment?->is_walk_in ? '1' : '0') === '1')>Walk-in</option>
            </select>
        </label>

        <label class="{{ $label }}">Priority (optional)
            <select name="priority_type" class="w-full rounded-xl border border-[#eadfe3] px-3.5 py-2.5 text-sm bg-white">
                <option value="">None (Regular)</option>
                <option value="PWD" @selected(old('priority_type') === 'PWD')>PWD</option>
                <option value="Pregnant" @selected(old('priority_type') === 'Pregnant')>Pregnant</option>
                <option value="Senior Citizen" @selected(old('priority_type') === 'Senior Citizen')>Senior Citizen</option>
            </select>
        </label>
        <label class="{{ $label }} sm:col-span-2">Reason for visit
            <input type="text" name="reason_for_visit" maxlength="255" required class="{{ $field }}"
                   value="{{ old('reason_for_visit', $appointment?->reason_for_visit) }}">
            @error('reason_for_visit') <span class="text-red-700 dark:text-red-300">{{ $message }}</span> @enderror
        </label>

        <div class="sm:col-span-2 grid w-full gap-2">
            <label class="{{ $label }}">Remarks (optional)</label>
            <textarea name="remarks" rows="3" maxlength="1000" placeholder="Type your message here." class="{{ $field }}">{{ old('remarks', $appointment?->remarks) }}</textarea>
            @error('remarks') <span class="text-red-700 dark:text-red-300">{{ $message }}</span> @enderror
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#6b1d3a] hover:bg-[#54152d] text-white text-sm font-semibold transition">
                Book appointment
            </button>
        </div>
    </div>

    <div class="space-y-6 lg:sticky lg:top-8">
        <section class="{{ $card }}">
            <h2 class="text-base font-bold mb-2">Schedule check</h2>
            <p id="day" aria-live="polite" class="text-sm mb-2"></p>
            <p id="slot" aria-live="polite" class="text-sm">Choose a doctor, service, date and time.</p>
            <div id="duty" class="text-sm"></div>
            <p class="text-xs mt-3 text-[#735c65] dark:text-[#eadfe3]">
                {{ $appointment ? 'Changing the date, time or doctor needs the admin\'s approval again.' : 'New bookings are pending until the admin approves them.' }}
            </p>
        </section>

        <section class="{{ $card }}">
            <h2 class="text-base font-bold mb-3">Fee summary</h2>
            <dl id="fees" class="space-y-2 text-sm"></dl>
            <div class="flex justify-between mt-3 pt-3 border-t border-[#eadfe3] dark:border-[#A83D5A]/40 font-bold">
                <span>Total</span><span id="total">₱0.00</span>
            </div>
        </section>

        <div class="flex items-center gap-4">
            <button class="px-5 py-2.5 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d]">
                {{ $appointment ? 'Save changes' : 'Book appointment' }}
            </button>
            <a href="{{ $appointment ? route('appointments.show', $appointment) : route('appointments.index') }}" class="text-sm font-semibold hover:underline">Back</a>
        </div>
    </div>
</form>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<style>
    .flatpickr-calendar { border: 1px solid #eadfe3; border-radius: 16px; box-shadow: 0 12px 30px rgba(107, 29, 58, .18); padding: 6px; width: 320px; }
    .flatpickr-calendar.open { box-sizing: content-box; }
    .flatpickr-months .flatpickr-month, .flatpickr-current-month, .flatpickr-weekdays, span.flatpickr-weekday { color: #6b1d3a; fill: #6b1d3a; font-weight: 700; }
    .flatpickr-day { border-radius: 10px; }
    .flatpickr-day.today { border-color: #6b1d3a; }
    .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #6b1d3a; border-color: #6b1d3a; color: #fff; }
    .flatpickr-day:hover { background: #f9eef2; }
    .flatpickr-day.flatpickr-disabled, .flatpickr-day.flatpickr-disabled:hover { color: #c9bcc1; text-decoration: line-through; background: transparent; }
</style>

<script>
    // The total here is only a preview. The server computes it again when saving.
    const catalog = @json($catalog);       // doctor id => { fee, services }
    const saved = @json($saved);           // prices saved at booking (edit page)
    const clinicHours = @json($clinicHours); // weekday => duty hours
    let selected = @json($selected);       // service ids that are ticked
    const quantities = @json($quantities); // service id => quantity
    const ignoreId = @json($appointment ? (string) $appointment->id : null);

    const byId = (id) => document.getElementById(id);
    const peso = (amount) => '₱' + amount.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const currentDoctor = () => catalog[byId('doctor').value];
    const consultationFee = () => byId('doctor').value === saved.doctor_id ? saved.fee : currentDoctor().fee;
    const priceOf = (service) => saved.prices[service.id] ?? service.price;

    // 1. The service list follows the chosen doctor.
    function showServices() {
        const box = byId('services');
        box.replaceChildren();

        if (!currentDoctor() || currentDoctor().services.length === 0) {
            const note = document.createElement('p');
            note.className = 'p-3.5';
            note.textContent = currentDoctor() ? 'This doctor has no services yet.' : 'Select a doctor to see their services.';
            box.append(note);
            return;
        }

        currentDoctor().services.forEach((service) => {
            const row = document.createElement('div');
            row.className = 'flex items-center gap-3 p-3.5';

            const label = document.createElement('label');
            label.className = 'flex items-center gap-3 flex-1 cursor-pointer';

            const tick = document.createElement('input');
            tick.type = 'checkbox';
            tick.name = 'service_ids[]';
            tick.value = service.id;
            tick.checked = selected.includes(service.id);

            const text = document.createElement('span');
            text.textContent = `${service.name} (${service.minutes} min) ${peso(priceOf(service))}`;

            const quantity = document.createElement('input');
            quantity.type = 'number';
            quantity.name = `quantities[${service.id}]`;
            quantity.min = 1;
            quantity.max = 20;
            quantity.value = quantities[service.id] ?? 1;
            quantity.disabled = !tick.checked;
            quantity.setAttribute('aria-label', `Quantity of ${service.name}`);
            quantity.className = 'w-16 px-2 py-1 rounded-lg border border-[#eadfe3] bg-white text-[#1f1318] disabled:opacity-40';

            tick.addEventListener('change', () => {
                quantity.disabled = !tick.checked;
                selected = tick.checked ? [...selected, service.id] : selected.filter((id) => id !== service.id);
                refresh();
            });
            quantity.addEventListener('input', () => {
                quantities[service.id] = quantity.value;
                showTotal();
            });

            label.append(tick, text);
            row.append(label, quantity);
            box.append(row);
        });
    }

    // 2. Duty hours and coming leave days of the chosen doctor.
    const longDate = (date) => new Date(`${date}T00:00`).toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
    function showDuty() {
        const box = byId('duty');
        box.replaceChildren();
        if (!currentDoctor()) return;

        const addList = (title, lines) => {
            const heading = document.createElement('p');
            heading.className = 'font-bold mt-3';
            heading.textContent = title;
            const list = document.createElement('ul');
            lines.forEach((line) => {
                const item = document.createElement('li');
                item.textContent = line;
                list.append(item);
            });
            box.append(heading, list);
        };

        const { name, duty, leaves } = currentDoctor();
        const days = Object.entries(leaves).map(([date, status]) => `${longDate(date)}: ${status === 'leave' ? 'on leave, no bookings' : 'half day, mornings only'}`);
        // Days with the same hours share one line: Mon, Wed, Fri: 8:00 AM to 5:00 PM
        const groups = {};
        Object.entries(duty).forEach(([day, hours]) => (groups[hours] ??= []).push(day.slice(0, 3)));
        const hours = Object.entries(groups).map(([time, weekdays]) => `${weekdays.join(', ')}: ${time}`);
        addList(`Duty hours of ${name}`, hours.length ? hours : ['No duty days yet.']);
        addList('Leave days', days.length ? days : ['No leave days coming up.']);
    }

    // 3. What the chosen date means, before a service or time is chosen.
    // problem is set when nobody can book that day.
    function checkDay() {
        const date = byId('date').value;
        if (!date) return { text: '' };

        const day = longDate(date);
        const weekday = new Date(`${date}T00:00`).toLocaleDateString('en-US', { weekday: 'long' });
        const doctor = currentDoctor();

        if (!clinicHours[weekday]) return { text: day, problem: `The clinic is closed on ${weekday}. Please choose another date.` };
        if (!doctor) return { text: `${day}: the clinic is open ${clinicHours[weekday]}.` };
        if (doctor.leaves[date] === 'leave') return { text: day, problem: `${doctor.name} is on leave on this date. Please choose another date.` };
        if (!doctor.duty[weekday]) return { text: day, problem: `${doctor.name} has no duty on ${weekday}. Please choose another date.` };
        if (doctor.leaves[date] === 'half') return { text: `${day}: ${doctor.name} is on half-day duty, mornings only.` };

        return { text: `${day}: ${doctor.name} is on duty ${doctor.duty[weekday]}.` };
    }

    // 4. Total = consultation fee + price x quantity of each ticked service.
    function showTotal() {
        const list = byId('fees');
        list.replaceChildren();
        let total = 0;

        const addLine = (name, amount) => {
            const line = document.createElement('div');
            const dt = document.createElement('dt');
            const dd = document.createElement('dd');
            line.className = 'flex justify-between gap-3';
            dt.textContent = name;
            dd.textContent = peso(amount);
            line.append(dt, dd);
            list.append(line);
            total += amount;
        };

        if (currentDoctor()) {

            currentDoctor().services.filter((service) => selected.includes(service.id)).forEach((service) => {
                const quantity = Number(quantities[service.id] ?? 1) || 0;
                addLine(`${service.name} x ${quantity}`, priceOf(service) * quantity);
            });
        }

        byId('total').textContent = peso(total);
    }

    // Start times as buttons, every 30 minutes within duty hours.
    const dutyTimes = @json(\App\Support\AppointmentBooking::DUTY_HOURS);
    const lunch = @json([\App\Support\AppointmentBooking::LUNCH_START, \App\Support\AppointmentBooking::LUNCH_END]);
    const toMinutes = (time) => Number(time.slice(0, 2)) * 60 + Number(time.slice(3, 5));
    const toTime = (minutes) => `${String(Math.floor(minutes / 60)).padStart(2, '0')}:${String(minutes % 60).padStart(2, '0')}`;
    const clock = (time) => new Date(`2000-01-01T${time}`).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });

    function showTimes() {
        const box = byId('times');
        const focused = box.contains(document.activeElement) ? document.activeElement.dataset.time : null;
        const value = byId('start').value.slice(0, 5);
        const date = byId('date').value;
        const hours = date && dutyTimes[new Date(`${date}T00:00`).toLocaleDateString('en-US', { weekday: 'long' })];
        byId('start-label').textContent = value ? clock(value) : '';
        box.replaceChildren();

        const note = (text) => {
            const line = document.createElement('p');
            line.className = 'rounded-xl border border-dashed border-[#eadfe3] p-3.5 text-sm font-normal';
            line.textContent = text;
            box.append(line);
        };
        if (!date) return note('Choose a date first.');
        if (!hours) return note('The clinic is closed on this date.');

        const length = (currentDoctor()?.services ?? [])
            .filter((service) => selected.includes(service.id))
            .reduce((total, service) => total + (Number(service.minutes) || 30), 0) || 30;
        const [opens, closes] = hours.map(toMinutes);
        const [lunchStart, lunchEnd] = lunch.map(toMinutes);
        const halfDay = currentDoctor()?.leaves[date] === 'half';

        [['Morning', opens, Math.min(lunchStart, closes)], ['Afternoon', Math.max(lunchEnd, opens), halfDay ? 0 : closes]].forEach(([title, from, to]) => {
            if (from >= to) return;
            const heading = document.createElement('p');
            heading.textContent = title;
            const grid = document.createElement('div');
            grid.className = 'grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2 mt-1';

            for (let minutes = from; minutes < to; minutes += 30) {
                const time = toTime(minutes);
                const button = document.createElement('button');
                button.type = 'button';
                button.dataset.time = time;
                button.textContent = clock(time);
                button.disabled = minutes + length > to;
                button.setAttribute('aria-pressed', time === value);
                button.className = 'rounded-xl border py-2 text-sm font-semibold disabled:opacity-35 disabled:cursor-not-allowed '
                    + (time === value ? 'border-[#6b1d3a] bg-[#6b1d3a] text-white' : 'border-[#eadfe3] bg-white text-[#1f1318] enabled:hover:border-[#6b1d3a]');
                button.addEventListener('click', () => {
                    byId('start').value = time;
                    byId('start').dispatchEvent(new Event('change'));
                });
                grid.append(button);
            }

            const group = document.createElement('div');
            group.append(heading, grid);
            box.append(group);
        });

        if (focused) box.querySelector(`[data-time="${focused}"]`)?.focus();
    }

    // 5. Ask the server if the slot is free. The same rules run again on save.
    let checkNumber = 0;
    async function checkSlot() {
        showTimes();
        const thisCheck = ++checkNumber;
        const chosen = currentDoctor() ? currentDoctor().services.filter((service) => selected.includes(service.id)) : [];
        const say = (message, color = '') => {
            byId('slot').textContent = message;
            byId('slot').className = `text-sm font-semibold ${color}`;
        };
        // Shows the problem and stops the form from being sent.
        const refuse = (input, message) => {
            say(message, 'text-red-700 dark:text-red-300');
            byId(input).setCustomValidity(message);
        };
        byId('date').setCustomValidity('');
        byId('start').setCustomValidity('');

        const day = checkDay();
        byId('day').textContent = day.text;
        if (day.problem) return refuse('date', day.problem);

        const missing = [
            !currentDoctor() && 'doctor',
            !chosen.length && 'service',
            !byId('date').value && 'date',
            !byId('start').value && 'start time',
        ].filter(Boolean);
        if (missing.length) return say(`Still to choose: ${missing.join(', ')}.`);

        const query = new URLSearchParams({
            doctor_id: byId('doctor').value,
            appointment_date: byId('date').value,
            start_time: byId('start').value.slice(0, 5),
        });
        chosen.forEach((service) => query.append('service_ids[]', service.id));
        if (ignoreId) query.append('ignore', ignoreId);
        if (document.querySelector('[name="patient_type"]')) query.append('walk_in', 1);

        try {
            const response = await fetch(`{{ route('appointments.availability') }}?${query}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error();
            const slot = await response.json();
            if (thisCheck !== checkNumber) return; // a newer check is running

            slot.problem
                ? refuse('start', slot.problem)
                : say(`This slot is free. The visit ends at ${slot.end_time}. This doctor has ${slot.slots_left} approved slots left on this day.`, 'text-green-700 dark:text-green-300');
        } catch {
            say('The slot could not be checked now. It will be checked when you save.');
        }
    }

    function refresh() {
        showTotal();
        checkSlot();
    }

    byId('doctor').addEventListener('change', () => { selected = []; showServices(); showDuty(); refresh(); });
    byId('date').addEventListener('change', checkSlot);
    byId('start').addEventListener('change', checkSlot);

    // A nicer calendar. Days that cannot be booked are crossed out.
    // If it cannot load, the browser's own date box is used.
    if (window.flatpickr) {
        const keptDate = @json($appointment?->appointment_date);
        const picker = flatpickr('#date', {
            dateFormat: 'Y-m-d',
            minDate: byId('date').min || null,
            allowInput: true, // keeps the "required" and error checks working
            disableMobile: true,
            disable: [(date) => {
                const key = flatpickr.formatDate(date, 'Y-m-d');
                if (key === keptDate) return false;
                const weekday = date.toLocaleDateString('en-US', { weekday: 'long' });
                const doctor = currentDoctor();
                return !clinicHours[weekday] || !!doctor && (doctor.leaves[key] === 'leave' || !doctor.duty[weekday]);
            }],
        });
        byId('date').placeholder = 'Choose a date';
        byId('doctor').addEventListener('change', () => picker.redraw());
    }

    showServices();
    showDuty();
    refresh();
</script>
