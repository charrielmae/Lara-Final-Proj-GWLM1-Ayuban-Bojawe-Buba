<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — A•H•C Medical Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.theme === 'dark') document.documentElement.classList.add('dark');
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --maroon: #6b0f2c;
            --maroon-dark: #4f091f;
            --maroon-soft: #f9e8ee;
            --cream: #F9E7B7;
            --white: #ffffff;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --radius: 16px;
        }
        .profile-grid { display: grid; grid-template-columns: 330px 1fr; gap: 24px; align-items: start; }
        .card { background: var(--white); border-radius: var(--radius); padding: 24px; border: 1px solid rgba(107, 15, 44, 0.06); box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05); margin-bottom: 20px; position: relative; overflow: hidden; transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease; }
        .card::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--maroon); opacity: 0; transition: opacity 0.22s ease; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba(107, 15, 44, 0.12); border-color: rgba(107, 15, 44, 0.22); }
        .card:hover::before { opacity: 1; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .card-title { font-size: 16px; font-weight: 700; color: var(--text-dark); }
        .summary-card { text-align: center; }
        .avatar-ring { width: 118px; height: 118px; border-radius: 50%; padding: 4px; border: 3px solid var(--maroon); margin: 8px auto 16px; overflow: hidden; }
        .avatar-ring img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: block; }
        .summary-name { font-size: 19px; font-weight: 700; color: var(--text-dark); }
        .summary-spec { font-size: 13.5px; font-weight: 600; color: var(--maroon); margin-top: 2px; }
        .summary-email { font-size: 13px; color: var(--text-muted); margin-top: 2px; }
        .pill-row { display: flex; justify-content: center; flex-wrap: wrap; gap: 8px; margin: 16px 0 20px; }
        .pill-blush { background: var(--maroon-soft); color: var(--maroon); font-size: 11.5px; font-weight: 600; padding: 5px 12px; border-radius: 999px; }
        .btn { padding: 10px 18px; border-radius: 9px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: opacity 0.15s, background 0.15s; }
        .btn:hover { opacity: 0.92; }
        .btn-primary { background: var(--maroon); color: var(--white); }
        .btn-full { width: 100%; }
        .btn-outline { background: var(--white); border: 1px solid var(--border); color: #374151; padding: 7px 14px; }
        .btn-outline:hover { border-color: var(--maroon); color: var(--maroon); }
        .upload-hint { font-size: 11.5px; color: var(--text-muted); margin-top: 8px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .field label { display: block; font-size: 12px; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; }
        .field input, .field textarea { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 9px; font-size: 13.5px; color: var(--text-dark); background: #fff; outline: none; transition: border-color 0.15s; }
        .field input:focus, .field textarea:focus { border-color: var(--maroon); }
        .field input:disabled { background: #f9fafb; border-color: transparent; padding-left: 0; font-weight: 500; }
        .tag-list { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        .tag-item { background: #f3f4f6; color: #374151; font-size: 12px; font-weight: 500; padding: 5px 12px; border-radius: 999px; border: 1px solid #e5e7eb; }
        .security-row { display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid #f3f4f6; }
        .security-row:last-child { border-bottom: none; padding-bottom: 0; }
        .security-row h4 { font-size: 14px; font-weight: 600; margin-bottom: 2px; }
        .security-row p { font-size: 12.5px; color: var(--text-muted); }
        .switch { position: relative; display: inline-block; width: 44px; height: 24px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; inset: 0; background-color: #d1d5db; border-radius: 999px; transition: 0.25s; }
        .slider::before { content: ""; position: absolute; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; border-radius: 50%; transition: 0.25s; }
        input:checked + .slider { background-color: var(--maroon); }
        input:checked + .slider::before { transform: translateX(20px); }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 10px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 18px; }
        @media (max-width: 960px) { .profile-grid, .form-grid { grid-template-columns: 1fr; } }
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
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>My Calendar</span>
                </a>
                <a href="{{ route('doctor.dashboard') }}" onclick="localStorage.setItem('doctorTab', 'services')"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>My Services</span>
                </a>
                <a href="{{ route('doctor.profile.index') }}"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#6b1d3a] text-white transition">
                    <span>Profile</span>
                </a>
            </nav>
        </div>

        <!-- AvatarDropdown (Logout only) -->
        <div class="pt-4 border-t border-[#eadfe3] dark:border-[#A83D5A]/40 relative" x-data="{ open: false }">
            <button type="button" @click="open = !open"
                    class="w-full flex items-center gap-3 px-2 py-1.5 rounded-xl hover:bg-[#faf8f9] dark:hover:bg-[#240A12] transition text-left">
                <div class="w-9 h-9 rounded-full bg-[#f9eef2] dark:bg-[#240A12] text-[#6b1d3a] dark:text-[#D98A9B] font-bold flex items-center justify-center text-sm shrink-0">
                    {{ substr($doctor->first_name, 0, 1) }}{{ substr($doctor->last_name, 0, 1) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold truncate">Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-300 truncate">{{ $doctor->email }}</p>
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
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @php
            $fullName = trim($doctor->first_name . ' ' . $doctor->last_name);
            $avatarSrc = $doctor->avatar
                ? (str_starts_with($doctor->avatar, 'data:') ? $doctor->avatar : asset($doctor->avatar))
                : 'https://ui-avatars.com/api/?name=' . urlencode($fullName) . '&background=6b0f2c&color=fff&size=256';
        @endphp

        <div class="profile-grid">
            <!-- Left Column: Profile Summary -->
            <div class="card summary-card">
                <div class="card-title" style="text-align:left; margin-bottom: 10px;">Profile Summary</div>
                <div class="avatar-ring">
                    <img src="{{ $avatarSrc }}" alt="{{ $fullName }}">
                </div>

                <div class="summary-name">Dr. {{ $fullName }}</div>
                <div class="summary-spec">{{ $doctor->specialty ?? 'Diagnostic Radiology' }}</div>
                <div class="summary-email">{{ $doctor->email }}</div>

                <div class="pill-row">
                    <span class="pill-blush">{{ $doctor->experience_tag ?? 'Consultant • 8 Years Exp' }}</span>
                    <span class="pill-blush">{{ $doctor->role_tag ?? 'Radiology Dept Head' }}</span>
                </div>

                <form action="{{ route('doctor.profile.photo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="photo" id="photoInput" accept="image/png,image/jpeg" hidden onchange="this.form.submit()">
                    <button type="button" class="btn btn-primary btn-full" onclick="document.getElementById('photoInput').click()">
                        Update Profile Photo
                    </button>
                </form>
                <div class="upload-hint">JPG, PNG up to 2MB</div>
            </div>

            <!-- Right Column -->
            <div>
                <!-- 1. Personal & Contact Information -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Personal &amp; Contact Information</div>
                        <button type="button" class="btn btn-outline" id="editInfoBtn">Edit</button>
                    </div>

                    <form action="{{ route('doctor.profile.info') }}" method="POST" id="infoForm">
                        @csrf
                        @method('PUT')
                        <div class="form-grid">
                            <div class="field">
                                <label>Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $fullName) }}" disabled required>
                            </div>
                            <div class="field">
                                <label>Email Address</label>
                                <input type="email" name="email" value="{{ old('email', $doctor->email) }}" disabled required>
                            </div>
                            <div class="field">
                                <label>Mobile Number</label>
                                <input type="text" name="phone" value="{{ old('phone', $doctor->phone_number ?? '+63 917 123 4567') }}" disabled>
                            </div>
                            <div class="field">
                                <label>Emergency Contact</label>
                                <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $doctor->emergency_contact_name ?? 'Mr. Robert Dagani') }}" disabled>
                            </div>
                        </div>

                        <div style="display:flex; justify-content:flex-end; margin-top:16px;" id="infoSaveWrap" hidden>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>

                <!-- 2. Short Bio & Sub-Specialty -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Short Bio &amp; Sub-Specialty</div>
                        <button type="button" class="btn btn-outline" id="editBioBtn">Edit</button>
                    </div>

                    <div id="bioView">
                        <p style="font-size:13.5px; color:#374151; line-height:1.6;">
                            {{ $doctor->bio ?? 'Specialist in Diagnostic Radiology with sub-specialty focus on musculoskeletal imaging, CT-guided biopsies, and chest radiology. Dedicated to delivering accurate, timely diagnostic interpretations.' }}
                        </p>
                        <div class="tag-list">
                            @foreach(($doctor->sub_specialties ?? ['Musculoskeletal Imaging', 'CT & MRI', 'Ultrasonography', 'Chest Radiography']) as $tag)
                                <span class="tag-item">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>

                    <form action="{{ route('doctor.profile.bio') }}" method="POST" id="bioForm" hidden>
                        @csrf
                        @method('PUT')
                        <div class="field" style="margin-bottom:12px;">
                            <label>Short Bio</label>
                            <textarea name="bio" rows="3">{{ old('bio', $doctor->bio) }}</textarea>
                        </div>
                        <div class="field">
                            <label>Sub-Specialties (comma separated)</label>
                            <input type="text" name="sub_specialties"
                                   value="{{ old('sub_specialties', implode(', ', $doctor->sub_specialties ?? ['Musculoskeletal Imaging', 'CT & MRI', 'Ultrasonography', 'Chest Radiography'])) }}">
                        </div>
                        <div style="display:flex; justify-content:flex-end; margin-top:14px;">
                            <button type="submit" class="btn btn-primary">Save Bio</button>
                        </div>
                    </form>
                </div>

                <!-- 3. Account Security -->
                <div class="card">
                    <div class="card-title" style="margin-bottom: 6px;">Account Security</div>

                    <div class="security-row">
                        <div>
                            <h4>Password</h4>
                            <p>Keep your portal account protected with a strong password.</p>
                        </div>
                        <button type="button" class="btn btn-outline" onclick="document.getElementById('passwordForm').hidden = !document.getElementById('passwordForm').hidden">
                            Change Password
                        </button>
                    </div>

                    <form action="{{ route('doctor.profile.security') }}" method="POST" id="passwordForm" hidden style="padding:14px 0; border-bottom:1px solid #f3f4f6;">
                        @csrf
                        @method('PUT')
                        <div class="form-grid" style="margin-bottom:12px;">
                            <div class="field">
                                <label>Current Password</label>
                                <input type="password" name="current_password" required>
                            </div>
                            <div class="field">
                                <label>New Password</label>
                                <input type="password" name="password" required>
                            </div>
                            <div class="field">
                                <label>Confirm New Password</label>
                                <input type="password" name="password_confirmation" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </form>

                    <div class="security-row">
                        <div>
                            <h4>Session Activity</h4>
                            <p>Last login: {{ now()->format('M d, Y • g:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

        @include('partials.clinic-vmo')
    </main>
</div>

<script>
    const editInfoBtn = document.getElementById('editInfoBtn');
    const infoInputs = document.querySelectorAll('#infoForm input:not([type="hidden"])');
    const infoSaveWrap = document.getElementById('infoSaveWrap');

    editInfoBtn.addEventListener('click', () => {
        const isEditing = !infoSaveWrap.hidden;
        infoInputs.forEach(input => input.disabled = isEditing);
        infoSaveWrap.hidden = isEditing;
        editInfoBtn.textContent = isEditing ? 'Edit' : 'Cancel';
    });

    const editBioBtn = document.getElementById('editBioBtn');
    const bioView = document.getElementById('bioView');
    const bioForm = document.getElementById('bioForm');

    editBioBtn.addEventListener('click', () => {
        const isEditing = !bioForm.hidden;
        bioView.hidden = !isEditing;
        bioForm.hidden = isEditing;
        editBioBtn.textContent = isEditing ? 'Edit' : 'Cancel';
    });
</script>
</body>
</html>
