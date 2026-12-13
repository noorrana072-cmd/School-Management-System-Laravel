<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School Management System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 272px;
            --primary:       #1d4ed8;
            --primary-dark:  #1e3a8a;
            --primary-light: #3b82f6;
            --primary-pale:  #eef2f6;
            --sidebar-bg:    #1e3a8a;
            --sidebar-text:  #bfdbfe;
            --body-bg:       #f0f4f8;
            --card-radius:   16px;
            --card-shadow:   0 4px 24px rgba(30,58,138,0.07);
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--body-bg);
            color: #1e293b;
            overflow-x: hidden;
            font-size: 0.95rem;
        }

        /* ── SIDEBAR ───────────────────────────────────── */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; z-index: 1050;
            overflow-y: auto;
            transition: transform 0.3s ease;
            display: flex; flex-direction: column;
            box-shadow: 4px 0 20px rgba(30,58,138,0.18);
        }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 14px;
        }
        .sidebar-brand-icon {
            width: 46px; height: 46px; border-radius: 12px;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: #fff; flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(59,130,246,0.4);
        }
        .sidebar-brand-text { line-height: 1.2; }
        .sidebar-brand-text strong {
            display: block; font-size: 1.05rem; font-weight: 800;
            color: #fff; letter-spacing: -0.3px;
        }
        .sidebar-brand-text span { font-size: 0.72rem; color: #93c5fd; font-weight: 500; }

        .nav-section-label {
            padding: 20px 24px 6px;
            font-size: 0.65rem; font-weight: 800; text-transform: uppercase;
            letter-spacing: 1.5px; color: #60a5fa; opacity: 0.7;
        }
        #sidebar .nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 20px; margin: 2px 12px;
            border-radius: 10px; color: var(--sidebar-text);
            font-weight: 600; font-size: 0.88rem;
            transition: all 0.2s ease; text-decoration: none;
        }
        #sidebar .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; flex-shrink: 0; }
        #sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1); color: #fff;
            transform: translateX(3px);
        }
        #sidebar .nav-link.active {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: #fff;
            box-shadow: 0 4px 14px rgba(59,130,246,0.45);
        }
        /* Finance submenu */
        #sidebar .sub-nav { padding: 0 0 4px; }
        #sidebar .sub-nav .nav-link {
            font-size: 0.82rem; padding: 9px 16px; margin: 1px 12px 1px 28px;
            font-weight: 500;
        }
        .sidebar-footer {
            margin-top: auto; padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-footer .user-info { display: flex; align-items: center; gap: 10px; }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.9rem; color: #fff; flex-shrink: 0;
        }
        .user-name { font-size: 0.82rem; font-weight: 700; color: #fff; }
        .user-role { font-size: 0.68rem; color: #93c5fd; font-weight: 500; }

        /* ── MAIN CONTENT ──────────────────────────────── */
        #main-content { margin-left: var(--sidebar-width); min-height: 100vh; }

        /* ── TOPBAR ────────────────────────────────────── */
        .topbar {
            background: #fff;
            padding: 0 32px;
            height: 66px;
            border-bottom: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 999;
            box-shadow: 0 1px 8px rgba(30,58,138,0.06);
        }
        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .back-btn {
            display: flex; align-items: center; gap: 6px;
            padding: 7px 14px; border-radius: 8px;
            background: var(--primary-pale); color: var(--primary);
            font-size: 0.8rem; font-weight: 700; text-decoration: none;
            transition: all 0.2s ease; border: none; cursor: pointer;
        }
        .back-btn:hover { background: #dbeafe; color: var(--primary-dark); transform: translateX(-2px); }
        .back-btn i { font-size: 0.9rem; }
        .page-title-bar {
            font-size: 1rem; font-weight: 800; color: #1e3a8a; letter-spacing: -0.3px;
        }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .role-badge {
            padding: 4px 12px; border-radius: 20px; font-size: 0.72rem; font-weight: 700;
            background: var(--primary-pale); color: var(--primary-dark); text-transform: uppercase; letter-spacing: 0.5px;
        }
        .topbar-user-btn {
            display: flex; align-items: center; gap: 8px;
            padding: 6px 14px 6px 8px; border-radius: 10px;
            background: var(--primary-pale); border: none; cursor: pointer;
            transition: all 0.2s ease;
        }
        .topbar-user-btn:hover { background: #dbeafe; }
        .topbar-avatar {
            width: 32px; height: 32px; border-radius: 8px;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.8rem; color: #fff;
        }
        .topbar-username { font-size: 0.82rem; font-weight: 700; color: #1e3a8a; }

        /* ── PAGE CONTENT ──────────────────────────────── */
        .page-content { padding: 28px 32px; }

        /* ── CARDS ─────────────────────────────────────── */
        .card {
            border: 1px solid #e8edf4;
            border-radius: var(--card-radius);
            box-shadow: var(--card-shadow);
            background: #fff;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .card:hover { box-shadow: 0 8px 32px rgba(30,58,138,0.11); transform: translateY(-2px); }
        .card-header { border-radius: var(--card-radius) var(--card-radius) 0 0 !important; }

        /* ── STAT CARDS ─────────────────────────────────── */
        .stat-card { overflow: hidden; position: relative; }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }

        /* ── BUTTONS ────────────────────────────────────── */
        .btn { border-radius: 9px; font-weight: 700; padding: 9px 20px; transition: all 0.2s ease; font-size: 0.875rem; }
        .btn-primary { background: var(--primary); border: none; box-shadow: 0 3px 10px rgba(29,78,216,0.3); }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 6px 18px rgba(29,78,216,0.35); }
        .btn-outline-primary { border-color: var(--primary-light); color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); }
        .btn-sm { padding: 6px 14px; font-size: 0.8rem; border-radius: 7px; }

        /* ── TABLES ─────────────────────────────────────── */
        .table thead th { font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; color: #64748b; border-bottom: 2px solid #e8edf4; background: #f8fafc; padding: 14px 16px; }
        .table td { padding: 14px 16px; vertical-align: middle; font-weight: 500; border-color: #f1f5f9; }
        .table tbody tr:hover td { background: #f8fafc; }

        /* ── ALERTS ─────────────────────────────────────── */
        .alert { border-radius: 10px; font-weight: 600; font-size: 0.875rem; border: none; }
        .alert-success { background: #dcfce7; color: #15803d; }
        .alert-danger { background: #fee2e2; color: #b91c1c; }

        /* ── FORMS ──────────────────────────────────────── */
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0; border-radius: 9px;
            padding: 10px 14px; font-size: 0.875rem; font-weight: 500;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
        }
        .form-label { font-size: 0.8rem; font-weight: 700; color: #374151; margin-bottom: 6px; }

        /* ── BADGES ─────────────────────────────────────── */
        .badge { font-weight: 700; letter-spacing: 0.3px; }

        /* ── PAGINATION ─────────────────────────────────── */
        .pagination .page-link { font-weight: 600; border-radius: 8px; margin: 0 2px; border-color: #e2e8f0; color: var(--primary); }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }

        /* ── RESPONSIVE ─────────────────────────────────── */
        @media (max-width: 992px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }
    </style>
    @yield('styles')
</head>
<body>

<!-- ═══════════════════════════════════════ SIDEBAR ══ -->
<nav id="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div class="sidebar-brand-text">
            <strong>School MS</strong>
            <span>Management System</span>
        </div>
    </div>

    <!-- Navigation Links -->
    <ul class="nav flex-column py-2 flex-grow-1">

        @if(auth()->user()->isAdmin())
            <li><span class="nav-section-label">Overview</span></li>
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> Dashboard
                </a>
            </li>

            <li><span class="nav-section-label">Academic</span></li>
            <li class="nav-item">
                <a href="{{ route('admin.classes.index') }}" class="nav-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                    <i class="bi bi-building-fill"></i> Classes
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Students
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.subjects.index') }}" class="nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                    <i class="bi bi-book-half"></i> Subjects
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.attendance.report') }}" class="nav-link {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check-fill"></i> Attendance
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.exams.index') }}" class="nav-link {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-richtext"></i> Exams
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.results.entry') }}" class="nav-link {{ request()->routeIs('admin.results.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-fill"></i> Results
                </a>
            </li>

            <li><span class="nav-section-label">Staff</span></li>
            <li class="nav-item">
                <a href="{{ route('admin.teachers.index') }}" class="nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i> Teachers
                </a>
            </li>

            <li><span class="nav-section-label">Finance</span></li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.fee-structures.*', 'admin.fee-payments.*') ? 'active' : '' }} collapsed"
                   data-bs-toggle="collapse" href="#financeMenu" role="button">
                    <i class="bi bi-cash-coin"></i> Finance
                    <i class="bi bi-chevron-down ms-auto" style="font-size:0.7rem;"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.fee-structures.*','admin.fee-payments.*') ? 'show' : '' }}" id="financeMenu">
                    <ul class="nav flex-column sub-nav">
                        <li class="nav-item">
                            <a href="{{ route('admin.fee-structures.index') }}" class="nav-link {{ request()->routeIs('admin.fee-structures.*') ? 'active' : '' }}">
                                <i class="bi bi-receipt"></i> Fee Structures
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.fee-payments.bulk') }}" class="nav-link {{ request()->routeIs('admin.fee-payments.bulk') ? 'active' : '' }}">
                                <i class="bi bi-ui-checks-grid"></i> Collect Fees
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.fee-payments.index') }}" class="nav-link {{ request()->routeIs('admin.fee-payments.index') ? 'active' : '' }}">
                                <i class="bi bi-clock-history"></i> Fee History
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li><span class="nav-section-label">System</span></li>
            <li class="nav-item">
                <a href="{{ route('admin.logs') }}" class="nav-link {{ request()->routeIs('admin.logs') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock-fill"></i> Security Logs
                </a>
            </li>

        @elseif(auth()->user()->isTeacher())
            <li><span class="nav-section-label">Overview</span></li>
            <li class="nav-item">
                <a href="{{ route('teacher.dashboard') }}" class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('teacher.profile') }}" class="nav-link {{ request()->routeIs('teacher.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> My Profile
                </a>
            </li>
            <li><span class="nav-section-label">My Work</span></li>
            <li class="nav-item">
                <a href="{{ route('teacher.attendance.mark') }}" class="nav-link {{ request()->routeIs('teacher.attendance.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check-fill"></i> Mark Attendance
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('teacher.results.entry') }}" class="nav-link {{ request()->routeIs('teacher.results.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-fill"></i> Enter Marks
                </a>
            </li>
            <li><span class="nav-section-label">Account</span></li>
            <li class="nav-item">
                <a href="{{ route('teacher.change-password') }}" class="nav-link {{ request()->routeIs('teacher.change-password') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock-fill"></i> Change Password
                </a>
            </li>

        @elseif(auth()->user()->isStudent())
            <li><span class="nav-section-label">Overview</span></li>
            <li class="nav-item">
                <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.profile') }}" class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> My Profile
                </a>
            </li>
            <li><span class="nav-section-label">Academics</span></li>
            <li class="nav-item">
                <a href="{{ route('student.attendance') }}" class="nav-link {{ request()->routeIs('student.attendance') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check-fill"></i> My Attendance
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.datesheet') }}" class="nav-link {{ request()->routeIs('student.datesheet') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event-fill"></i> Exam Datesheet
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.results') }}" class="nav-link {{ request()->routeIs('student.results') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line-fill"></i> My Results
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.fees') }}" class="nav-link {{ request()->routeIs('student.fees') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i> Fee History
                </a>
            </li>
            <li><span class="nav-section-label">Account</span></li>
            <li class="nav-item">
                <a href="{{ route('student.change-password') }}" class="nav-link {{ request()->routeIs('student.change-password') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock-fill"></i> Change Password
                </a>
            </li>
        @endif
    </ul>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                @if(auth()->user()->isStudent() && auth()->user()->student)
                    {{ strtoupper(substr(auth()->user()->student->name, 0, 1)) }}
                @elseif(auth()->user()->isTeacher() && auth()->user()->teacher)
                    {{ strtoupper(substr(auth()->user()->teacher->name, 0, 1)) }}
                @else
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                @endif
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="user-name text-truncate">
                    @if(auth()->user()->isStudent() && auth()->user()->student)
                        {{ auth()->user()->student->name }}
                    @elseif(auth()->user()->isTeacher() && auth()->user()->teacher)
                        {{ auth()->user()->teacher->name }}
                    @else
                        {{ auth()->user()->name }}
                    @endif
                </div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="ms-auto">
                @csrf
                <button type="submit" class="btn p-0" style="color:#93c5fd; font-size:1.1rem;" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- ════════════════════════════════════ MAIN CONTENT ══ -->
<div id="main-content">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <!-- Mobile toggle -->
            <button class="btn btn-sm d-lg-none" style="background:var(--primary-pale);color:var(--primary);"
                    onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>

            <!-- Back Button (shown on non-dashboard pages) -->
            @if(!request()->routeIs('admin.dashboard','teacher.dashboard','student.dashboard'))
                <a href="javascript:history.back()" class="back-btn">
                    <i class="bi bi-arrow-left-short"></i> Back
                </a>
            @endif

            <span class="page-title-bar">@yield('page-title', 'Dashboard')</span>
        </div>

        <div class="topbar-right">
            <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>

            <div class="dropdown">
                <button class="topbar-user-btn dropdown-toggle" data-bs-toggle="dropdown" style="border:none;">
                    <div class="topbar-avatar">
                        @if(auth()->user()->isStudent() && auth()->user()->student)
                            {{ strtoupper(substr(auth()->user()->student->name, 0, 1)) }}
                        @elseif(auth()->user()->isTeacher() && auth()->user()->teacher)
                            {{ strtoupper(substr(auth()->user()->teacher->name, 0, 1)) }}
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>
                    <span class="topbar-username d-none d-md-inline">
                        @if(auth()->user()->isStudent() && auth()->user()->student)
                            {{ auth()->user()->student->name }}
                        @elseif(auth()->user()->isTeacher() && auth()->user()->teacher)
                            {{ auth()->user()->teacher->name }}
                        @else
                            {{ auth()->user()->name }}
                        @endif
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:12px; min-width:180px;">
                    @if(auth()->user()->isStudent())
                        <li><a class="dropdown-item fw-600" href="{{ route('student.change-password') }}"><i class="bi bi-shield-lock me-2 text-primary"></i>Change Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                    @elseif(auth()->user()->isTeacher())
                        <li><a class="dropdown-item fw-600" href="{{ route('teacher.change-password') }}"><i class="bi bi-shield-lock me-2 text-primary"></i>Change Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                    @endif
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item fw-600 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Page Content -->
    <div class="page-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
