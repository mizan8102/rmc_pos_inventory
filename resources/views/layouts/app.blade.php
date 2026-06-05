<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('assets/img/logo2.png') }}">
  <title>RMC Inventory</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome 4 LOCAL (sidebar icons + old pages) -->
  <link href="{{ asset('assets/lib/font-awesome/css/font-awesome.css') }}" rel="stylesheet">
  <!-- jQuery UI -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/base/jquery-ui.min.css">
  <!-- DataTables Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
  <!-- Select2 -->
  <link href="{{ asset('assets/lib/select2/css/select2.min.css') }}" rel="stylesheet">
  <!-- Toastr -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  <!-- RMC Professional UI -->
  <link rel="stylesheet" href="{{ asset('css/rmc.css') }}">

  <style>
    /* ══════════════════════════════════════
       VARIABLES & RESET
    ══════════════════════════════════════ */
    :root {
      --sb-w: 255px;
      --sb-bg: #1e2d40;
      --sb-hover: #28394f;
      --sb-active: #2563eb;
      --sb-active-light: rgba(37,99,235,.15);
      --tb-h: 60px;
      --radius: 8px;
      --white: #ffffff;
      --text-muted: rgba(255,255,255,.5);
      --text-normal: rgba(255,255,255,.78);
    }
    *, *::before, *::after { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: #eef1f6;
      color: #1f2937;
      font-size: 14px;
    }

    /* ══════════════════════════════════════
       SIDEBAR
    ══════════════════════════════════════ */
    #sidebar {
      position: fixed;
      top: 0; left: 0;
      width: var(--sb-w);
      height: 100vh;
      background: var(--sb-bg);
      z-index: 1050;
      overflow-x: hidden;
      overflow-y: auto;
      transition: transform .25s ease, width .25s ease;
      display: flex;
      flex-direction: column;
    }
    #sidebar::-webkit-scrollbar { width: 3px; }
    #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 3px; }

    /* Brand */
    .sb-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 0 18px;
      height: var(--tb-h);
      border-bottom: 1px solid rgba(255,255,255,.06);
      text-decoration: none;
      flex-shrink: 0;
    }
    .sb-brand img {
      width: 34px; height: 34px;
      border-radius: 8px;
      object-fit: cover;
      flex-shrink: 0;
    }
    .sb-brand-text .sb-name {
      display: block;
      color: #fff;
      font-size: .9rem;
      font-weight: 700;
      line-height: 1.2;
      letter-spacing: .2px;
    }
    .sb-brand-text .sb-sub {
      display: block;
      color: rgba(255,255,255,.4);
      font-size: .65rem;
      margin-top: 1px;
    }

    /* Section label */
    .sb-label {
      padding: 16px 18px 5px;
      font-size: .6rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1.6px;
      color: rgba(255,255,255,.28);
    }

    /* Nav item */
    .sb-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 9px 18px;
      color: var(--text-normal);
      font-size: .82rem;
      font-weight: 500;
      text-decoration: none;
      cursor: pointer;
      border: none;
      background: transparent;
      width: 100%;
      text-align: left;
      transition: background .15s, color .15s;
      position: relative;
    }
    .sb-item:hover {
      background: var(--sb-hover);
      color: #fff;
      text-decoration: none;
    }
    .sb-item.active {
      background: var(--sb-active);
      color: #fff;
    }
    .sb-item.active::before {
      content: '';
      position: absolute;
      left: 0; top: 0; bottom: 0;
      width: 3px;
      background: #93c5fd;
      border-radius: 0 2px 2px 0;
    }

    /* Icon wrapper */
    .sb-icon {
      width: 20px;
      text-align: center;
      font-size: 13px;
      flex-shrink: 0;
      color: rgba(255,255,255,.55);
    }
    .sb-item:hover .sb-icon,
    .sb-item.active .sb-icon { color: #fff; }

    /* Label flex */
    .sb-text { flex: 1; }

    /* Caret arrow */
    .sb-caret {
      font-size: 10px;
      color: rgba(255,255,255,.35);
      transition: transform .2s;
      flex-shrink: 0;
    }
    .sb-item[aria-expanded="true"] .sb-caret { transform: rotate(90deg); }

    /* Sub menu */
    .sb-sub { background: rgba(0,0,0,.15); }
    .sb-sub .sb-item {
      padding-left: 48px;
      font-size: .79rem;
      color: rgba(255,255,255,.58);
    }
    .sb-sub .sb-item:hover { background: rgba(255,255,255,.06); color: rgba(255,255,255,.9); }
    .sb-sub .sb-item.active {
      background: var(--sb-active-light);
      color: #93c5fd;
      border-left: none;
    }
    .sb-sub .sb-item.active::before { display: none; }

    /* ══════════════════════════════════════
       TOPBAR
    ══════════════════════════════════════ */
    #topbar {
      position: fixed;
      top: 0;
      left: var(--sb-w); right: 0;
      height: var(--tb-h);
      background: #fff;
      border-bottom: 1px solid #e5e7eb;
      z-index: 1040;
      display: flex;
      align-items: center;
      padding: 0 20px;
      gap: 10px;
      transition: left .25s ease;
    }
    .tb-toggle {
      width: 34px; height: 34px;
      border-radius: 6px;
      border: none;
      background: #f3f4f6;
      color: #6b7280;
      cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      font-size: 14px;
      transition: background .15s;
      flex-shrink: 0;
    }
    .tb-toggle:hover { background: #e5e7eb; color: #374151; }
    .tb-title {
      font-size: .85rem;
      font-weight: 600;
      color: #374151;
      flex: 1;
    }
    .tb-right {
      display: flex;
      align-items: center;
      gap: 4px;
      margin-left: auto;
    }
    .tb-btn {
      width: 36px; height: 36px;
      border-radius: 7px;
      border: none;
      background: transparent;
      color: #6b7280;
      cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      font-size: 14px;
      position: relative;
      transition: background .15s;
    }
    .tb-btn:hover { background: #f3f4f6; color: #374151; }
    .tb-badge {
      position: absolute;
      top: 4px; right: 4px;
      width: 8px; height: 8px;
      background: #ef4444;
      border-radius: 50%;
      border: 2px solid #fff;
    }
    .tb-avatar {
      width: 34px; height: 34px;
      border-radius: 8px;
      background: linear-gradient(135deg, #2563eb, #7c3aed);
      color: #fff;
      font-size: .75rem;
      font-weight: 700;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
      flex-shrink: 0;
    }
    .tb-dropdown {
      min-width: 195px;
      border: 1px solid #e5e7eb;
      border-radius: var(--radius);
      box-shadow: 0 6px 24px rgba(0,0,0,.1);
      padding: 0;
      overflow: hidden;
    }
    .tb-dropdown .dropdown-item {
      font-size: .82rem;
      padding: 8px 14px;
      display: flex; align-items: center; gap: 8px;
      color: #374151;
    }
    .tb-dropdown .dropdown-item:hover { background: #f3f4f6; }
    .tb-user-info {
      padding: 12px 14px;
      border-bottom: 1px solid #f3f4f6;
    }
    .tb-user-info .tb-uname { font-size: .85rem; font-weight: 600; color: #1f2937; }
    .tb-user-info .tb-uemail { font-size: .72rem; color: #9ca3af; margin-top: 1px; }

    /* Stock warning dropdown */
    .stock-dd {
      width: 300px;
      border: 1px solid #e5e7eb;
      border-radius: var(--radius);
      box-shadow: 0 6px 24px rgba(0,0,0,.1);
      padding: 0; overflow: hidden;
    }
    .stock-dd-head {
      padding: 12px 14px;
      border-bottom: 1px solid #f3f4f6;
      font-size: .82rem; font-weight: 600;
      display: flex; align-items: center; justify-content: space-between;
    }
    .stock-dd-item {
      padding: 9px 14px;
      border-bottom: 1px solid #f9fafb;
      font-size: .78rem;
    }
    .stock-dd-item:last-child { border: none; }
    .stock-dd-empty { padding: 20px 14px; text-align: center; color: #9ca3af; font-size: .8rem; }

    /* ══════════════════════════════════════
       MAIN CONTENT
    ══════════════════════════════════════ */
    #main-content {
      margin-left: var(--sb-w);
      margin-top: var(--tb-h);
      min-height: calc(100vh - var(--tb-h));
      transition: margin-left .25s ease;
    }

    /* ══════════════════════════════════════
       SIDEBAR OVERLAY (mobile)
    ══════════════════════════════════════ */
    .sb-overlay {
      display: none;
      position: fixed; inset: 0;
      background: rgba(0,0,0,.45);
      z-index: 1049;
    }
    .sb-overlay.show { display: block; }

    @media (max-width: 991.98px) {
      #sidebar { transform: translateX(calc(-1 * var(--sb-w))); }
      #sidebar.open { transform: translateX(0); }
      #topbar { left: 0; }
      #main-content { margin-left: 0; }
    }

    /* ══════════════════════════════════════
       LOADING OVERLAY
    ══════════════════════════════════════ */
    #loading {
      display: none;
      position: fixed; inset: 0; z-index: 9999;
      background: rgba(238,241,246,.8);
    }
    .ld-spin {
      position: absolute; top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      width: 40px; height: 40px;
      border: 3px solid #e5e7eb;
      border-top-color: #2563eb;
      border-radius: 50%;
      animation: spin .7s linear infinite;
    }
    @keyframes spin { to { transform: translate(-50%,-50%) rotate(360deg); } }

    /* ══════════════════════════════════════
       CARDS
    ══════════════════════════════════════ */
    .card {
      border: none;
      border-radius: var(--radius);
      box-shadow: 0 1px 4px rgba(0,0,0,.07);
    }
    .card-header {
      background: transparent;
      border-bottom: 1px solid #f0f2f5;
      padding: 13px 16px;
      font-weight: 600;
      font-size: .84rem;
      color: #374151;
    }
    .card-body { padding: 16px; }

    /* ══════════════════════════════════════
       TABLES
    ══════════════════════════════════════ */
    .table { font-size: .82rem; }
    .table thead th {
      background: #f8fafc;
      font-size: .7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .5px;
      color: #6b7280;
      border-bottom: 1px solid #e5e7eb;
      white-space: nowrap;
    }
    .table td { vertical-align: middle; }
    .dataTables_wrapper .dataTables_filter input {
      border-radius: 6px; border: 1px solid #e5e7eb;
      font-size: .82rem; padding: 4px 9px;
    }
    .dataTables_wrapper .dataTables_length select {
      border-radius: 6px; border: 1px solid #e5e7eb;
      font-size: .82rem; padding: 3px 7px;
    }

    /* ══════════════════════════════════════
       FORMS
    ══════════════════════════════════════ */
    .form-control, .form-select {
      border-radius: 6px;
      font-size: .84rem;
      border-color: #d1d5db;
    }
    .form-control:focus, .form-select:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 2px rgba(37,99,235,.12);
    }
    .form-label, .form-control-label {
      font-size: .82rem;
      font-weight: 500;
      color: #374151;
      margin-bottom: 4px;
      display: inline-block;
    }

    /* ══════════════════════════════════════
       BUTTONS
    ══════════════════════════════════════ */
    .btn { border-radius: 6px; font-size: .82rem; font-weight: 500; }
    .btn-sm { border-radius: 5px; font-size: .76rem; }
    .btn-primary { background: #2563eb; border-color: #2563eb; }
    .btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }

    /* ══════════════════════════════════════
       APP FOOTER
    ══════════════════════════════════════ */
    .app-footer {
      padding: 14px 22px;
      font-size: .75rem;
      color: #9ca3af;
      border-top: 1px solid #e5e7eb;
      margin-top: 14px;
    }

    /* ══════════════════════════════════════
       BOOTSTRAP 4 / STARLIGHT COMPAT
    ══════════════════════════════════════ */
    button.close {
      background: transparent; border: none;
      font-size: 1.4rem; line-height: 1; color: #000;
      opacity: .4; padding: 0; cursor: pointer; float: right;
    }
    button.close:hover { opacity: .7; }
    .card-body-title {
      font-size: .9rem; font-weight: 700; color: #1e2a3b;
      margin-bottom: 12px; padding-bottom: 10px;
      border-bottom: 1px solid #f0f2f5;
    }
    .form-layout { width: 100%; }
    .form-layout-footer {
      margin-top: 14px; padding-top: 12px;
      border-top: 1px solid #f0f2f5;
    }
    .table-wrapper { overflow-x: auto; }
    nav.breadcrumb { background: transparent; padding: 0; }
    .sl-mainpanel { padding: 0 22px 22px; }
    .sl-pagebody { padding-top: 12px; }
    .sl-breadcrumb {
      display: flex; align-items: center; gap: 6px;
      padding: 16px 0 0; background: transparent;
      border: none; box-shadow: none;
      font-size: .8rem; color: #9ca3af;
      flex-wrap: wrap;
    }
    .sl-breadcrumb a, .breadcrumb-item a { color: #6b7280; text-decoration: none; }
    .sl-breadcrumb a:hover, .breadcrumb-item a:hover { color: #2563eb; }
    .breadcrumb-item.active { color: #374151; font-weight: 600; }
    .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #d1d5db; padding: 0 4px; }
    .sl-footer {
      padding: 12px 0; font-size: .76rem; color: #9ca3af;
      border-top: 1px solid #f0f2f5; margin-top: 18px;
    }
    .modal-backdrop { z-index: 1055; }
    .modal { z-index: 1060; }
    .ui-datepicker { z-index: 9999 !important; font-size: .82rem; }
    .select2-container--default .select2-selection--single {
      height: 36px; border-color: #d1d5db; border-radius: 6px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 36px; padding-left: 10px; font-size: .84rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
    .tx-danger { color: #ef4444; }
    .bg-purple { background: #7c3aed !important; }
    .bg-sl-primary { background: #1e2d40 !important; }
    .tx-white { color: #fff !important; }
    .tx-white-5 { color: rgba(255,255,255,.5) !important; }
    .tx-white-6 { color: rgba(255,255,255,.6) !important; }
    .tx-white-8 { color: rgba(255,255,255,.8) !important; }
    .tx-11 { font-size: 11px !important; }
    .tx-13 { font-size: 13px !important; }
    .tx-uppercase { text-transform: uppercase !important; }
    .tx-spacing-1 { letter-spacing: 1px !important; }
    .tx-medium { font-weight: 500 !important; }
    .tx-bold { font-weight: 700 !important; }
    .tx-lato { font-family: sans-serif !important; }
    .tx-gray-600 { color: #6b7280 !important; }
    .tx-gray-800 { color: #374151 !important; }
    .tx-inverse { color: #1f2937 !important; }
    .tx-dark { color: #1f2937 !important; }
    .tx-center { text-align: center !important; }
    .mg-b-0 { margin-bottom: 0 !important; }
    .mg-b-8 { margin-bottom: 8px !important; }
    .mg-b-10 { margin-bottom: 10px !important; }
    .mg-b-25 { margin-bottom: 25px !important; }
    .mg-b-60 { margin-bottom: 60px !important; }
    .mg-l-15 { margin-left: 15px !important; }
    .mg-t-5  { margin-top: 5px !important; }
    .mg-t-10 { margin-top: 10px !important; }
    .mg-t-15 { margin-top: 15px !important; }
    .mg-t-20 { margin-top: 20px !important; }
    .mg-r-5  { margin-right: 5px !important; }
    .pd-10 { padding: 10px !important; }
    .pd-15 { padding: 15px !important; }
    .pd-20 { padding: 20px !important; }
    .pd-25 { padding: 25px !important; }
    .pd-50 { padding: 30px !important; }
    .pd-t-10 { padding-top: 10px !important; }
    .ht-100v { height: 100vh !important; }
    .bd-t { border-top: 1px solid !important; }
    .bd-white-2 { border-color: rgba(255,255,255,.2) !important; }
    .row-sm { margin-left: -10px; margin-right: -10px; }
    .row-sm > [class*="col"] { padding-left: 10px; padding-right: 10px; }
    @media (min-width: 576px) {
      .pd-sm-40 { padding: 40px !important; }
      .pd-sm-15 { padding: 15px !important; }
      .mg-sm-t-0 { margin-top: 0 !important; }
    }
    @media (min-width: 1200px) {
      .mg-xl-t-0 { margin-top: 0 !important; }
    }
  </style>
</head>
<body>

@guest
  @yield('content')
@else

<div id="loading"><div class="ld-spin"></div></div>
<div class="sb-overlay" id="sbOverlay"></div>

{{-- ══════════ SIDEBAR ══════════ --}}
<nav id="sidebar">

  {{-- Brand --}}
  <a href="{{ route('home') }}" class="sb-brand">
    <img src="{{ asset('assets/img/logo2.png') }}" alt="RMC">
    <div class="sb-brand-text">
      <span class="sb-name">RMC Inventory</span>
      <span class="sb-sub">Management System</span>
    </div>
  </a>

  {{-- Navigation --}}
  <div class="sb-label">Main Menu</div>

  <a href="{{ route('home') }}" class="sb-item {{ request()->is('home') ? 'active' : '' }}">
    <i class="sb-icon fa fa-home"></i>
    <span class="sb-text">Dashboard</span>
  </a>

  {{-- Employee --}}
  @php $empActive = request()->is('employeere','employee_salary','salestarget'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-emp" aria-expanded="{{ $empActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-users"></i>
    <span class="sb-text">Employee</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $empActive ? 'show' : '' }}" id="sub-emp">
    <a href="{{ route('employee_salary') }}" class="sb-item {{ request()->is('employee_salary') ? 'active' : '' }}">
      <span class="sb-text">Employee Salary</span>
    </a>
    @if(Auth::user()->role_id == 1)
    <a href="{{ route('employee') }}" class="sb-item {{ request()->is('employeere') ? 'active' : '' }}">
      <span class="sb-text">Employee Info</span>
    </a>
    <a href="{{ route('employee.target') }}" class="sb-item {{ request()->is('salestarget') ? 'active' : '' }}">
      <span class="sb-text">Sales Target</span>
    </a>
    @endif
  </div>

  {{-- Stock --}}
  @php $stockActive = request()->is('stock','dipostock'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-stock" aria-expanded="{{ $stockActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-cubes"></i>
    <span class="sb-text">Stock</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $stockActive ? 'show' : '' }}" id="sub-stock">
    <a href="{{ route('stock') }}" class="sb-item {{ request()->is('stock') ? 'active' : '' }}">
      <span class="sb-text">Product Stock</span>
    </a>
    <a href="{{ route('dipostock') }}" class="sb-item {{ request()->is('dipostock') ? 'active' : '' }}">
      <span class="sb-text">Dipo Stock</span>
    </a>
  </div>

  {{-- Sales --}}
  @php $salesActive = request()->is('salesproduct','salesHistory','salesReport','salesDue'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-sales" aria-expanded="{{ $salesActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-shopping-cart"></i>
    <span class="sb-text">Sales</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $salesActive ? 'show' : '' }}" id="sub-sales">
    <a href="{{ route('product.sales') }}" class="sb-item {{ request()->is('salesproduct') ? 'active' : '' }}">
      <span class="sb-text">Product Sales (POS)</span>
    </a>
    <a href="{{ route('sales.history') }}" class="sb-item {{ request()->is('salesHistory') ? 'active' : '' }}">
      <span class="sb-text">Sales History</span>
    </a>
    <a href="{{ route('sales.report') }}" class="sb-item {{ request()->is('salesReport') ? 'active' : '' }}">
      <span class="sb-text">Sales Report</span>
    </a>
    <a href="{{ route('sales.due') }}" class="sb-item {{ request()->is('salesDue') ? 'active' : '' }}">
      <span class="sb-text">Sales Due</span>
    </a>
  </div>

  {{-- Expense --}}
  @php $expActive = request()->is('expenseItem','expenseManage'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-exp" aria-expanded="{{ $expActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-money"></i>
    <span class="sb-text">Expense</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $expActive ? 'show' : '' }}" id="sub-exp">
    <a href="{{ route('expense.item') }}" class="sb-item {{ request()->is('expenseItem') ? 'active' : '' }}">
      <span class="sb-text">Expense Items</span>
    </a>
    <a href="{{ route('expense.manage') }}" class="sb-item {{ request()->is('expenseManage') ? 'active' : '' }}">
      <span class="sb-text">Manage Expense</span>
    </a>
  </div>

  {{-- Customer --}}
  <a href="{{ route('customer') }}" class="sb-item {{ request()->is('customer') ? 'active' : '' }}">
    <i class="sb-icon fa fa-user-circle-o"></i>
    <span class="sb-text">Customers</span>
  </a>

  {{-- Reference --}}
  @php $refActive = request()->is('comission','newreffer'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-ref" aria-expanded="{{ $refActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-handshake-o"></i>
    <span class="sb-text">Reference / Commission</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $refActive ? 'show' : '' }}" id="sub-ref">
    <a href="{{ route('comission') }}" class="sb-item {{ request()->is('comission') ? 'active' : '' }}">
      <span class="sb-text">Commission</span>
    </a>
    <a href="{{ route('new.reffer') }}" class="sb-item {{ request()->is('newreffer') ? 'active' : '' }}">
      <span class="sb-text">New Reference</span>
    </a>
  </div>

  @if(Auth::user()->role_id == 1)
  <div class="sb-label" style="margin-top:6px">Admin Only</div>

  {{-- Due Info --}}
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-due" aria-expanded="false">
    <i class="sb-icon fa fa-credit-card"></i>
    <span class="sb-text">Due Info</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub" id="sub-due">
    <a href="{{ route('purchase.due') }}" class="sb-item"><span class="sb-text">Supplier Due</span></a>
    <a href="{{ route('sales.due') }}" class="sb-item"><span class="sb-text">Customer Due</span></a>
  </div>

  {{-- Purchase --}}
  @php $purActive = request()->is('purchase','managepurcahse','purchasereport','purchaseDue'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-pur" aria-expanded="{{ $purActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-shopping-bag"></i>
    <span class="sb-text">Purchase</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $purActive ? 'show' : '' }}" id="sub-pur">
    <a href="{{ route('purchase.add') }}" class="sb-item {{ request()->is('purchase') ? 'active' : '' }}">
      <span class="sb-text">New Purchase</span>
    </a>
    <a href="{{ route('manage.purchase') }}" class="sb-item {{ request()->is('managepurcahse') ? 'active' : '' }}">
      <span class="sb-text">Manage Purchase</span>
    </a>
    <a href="{{ route('purchase.report') }}" class="sb-item {{ request()->is('purchasereport') ? 'active' : '' }}">
      <span class="sb-text">Purchase Report</span>
    </a>
    <a href="{{ route('purchase.due') }}" class="sb-item {{ request()->is('purchaseDue') ? 'active' : '' }}">
      <span class="sb-text">Purchase Due</span>
    </a>
  </div>

  {{-- Products --}}
  @php $proActive = request()->is('product','catagory'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-pro" aria-expanded="{{ $proActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-cube"></i>
    <span class="sb-text">Products</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $proActive ? 'show' : '' }}" id="sub-pro">
    <a href="{{ route('product') }}" class="sb-item {{ request()->is('product') ? 'active' : '' }}">
      <span class="sb-text">Product Info</span>
    </a>
    <a href="{{ route('catagory') }}" class="sb-item {{ request()->is('catagory') ? 'active' : '' }}">
      <span class="sb-text">Categories</span>
    </a>
  </div>

  {{-- Banking --}}
  @php $bankActive = request()->is('newbank','mobilebank'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-bank" aria-expanded="{{ $bankActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-university"></i>
    <span class="sb-text">Banking</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $bankActive ? 'show' : '' }}" id="sub-bank">
    <a href="{{ route('add.bank') }}" class="sb-item {{ request()->is('newbank') ? 'active' : '' }}">
      <span class="sb-text">Bank Accounts</span>
    </a>
    <a href="{{ route('mobile.bank') }}" class="sb-item {{ request()->is('mobilebank') ? 'active' : '' }}">
      <span class="sb-text">Mobile Banking</span>
    </a>
  </div>

  {{-- Dipo --}}
  <a href="{{ route('dipo') }}" class="sb-item {{ request()->is('dipo') ? 'active' : '' }}">
    <i class="sb-icon fa fa-archive"></i>
    <span class="sb-text">Depot (Dipo)</span>
  </a>

  {{-- Suppliers --}}
  <a href="{{ route('supplierinfo') }}" class="sb-item {{ request()->is('supplier') ? 'active' : '' }}">
    <i class="sb-icon fa fa-truck"></i>
    <span class="sb-text">Suppliers</span>
  </a>

  {{-- Transactions --}}
  @php $transActive = request()->is('handcash','bkashpay','bankpay','exchange','invest'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-trans" aria-expanded="{{ $transActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-exchange"></i>
    <span class="sb-text">Transactions</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $transActive ? 'show' : '' }}" id="sub-trans">
    <a href="{{ route('handcash') }}" class="sb-item {{ request()->is('handcash') ? 'active' : '' }}">
      <span class="sb-text">Hand Cash</span>
    </a>
    <a href="{{ route('bkashpay') }}" class="sb-item {{ request()->is('bkashpay') ? 'active' : '' }}">
      <span class="sb-text">Mobile Bank</span>
    </a>
    <a href="{{ route('bankpay') }}" class="sb-item {{ request()->is('bankpay') ? 'active' : '' }}">
      <span class="sb-text">Bank Transfer</span>
    </a>
    <a href="{{ route('exchange') }}" class="sb-item {{ request()->is('exchange') ? 'active' : '' }}">
      <span class="sb-text">Exchange</span>
    </a>
    <a href="{{ route('invest') }}" class="sb-item {{ request()->is('invest') ? 'active' : '' }}">
      <span class="sb-text">Invest</span>
    </a>
  </div>

  {{-- Accounts --}}
  @php $accActive = request()->is('cashbook','incomesheet','balancesheet'); @endphp
  <button class="sb-item" data-bs-toggle="collapse" data-bs-target="#sub-acc" aria-expanded="{{ $accActive ? 'true' : 'false' }}">
    <i class="sb-icon fa fa-book"></i>
    <span class="sb-text">Accounts</span>
    <i class="sb-caret fa fa-chevron-right"></i>
  </button>
  <div class="collapse sb-sub {{ $accActive ? 'show' : '' }}" id="sub-acc">
    <a href="{{ route('account.report') }}" class="sb-item {{ request()->is('cashbook') ? 'active' : '' }}">
      <span class="sb-text">Cash Book</span>
    </a>
    <a href="{{ route('incomesheet') }}" class="sb-item {{ request()->is('incomesheet') ? 'active' : '' }}">
      <span class="sb-text">Income Sheet</span>
    </a>
    <a href="{{ route('balancesheet') }}" class="sb-item {{ request()->is('balancesheet') ? 'active' : '' }}">
      <span class="sb-text">Balance Sheet</span>
    </a>
  </div>
  @endif

  <div style="height:20px;flex-shrink:0"></div>
</nav>
{{-- ══════════ END SIDEBAR ══════════ --}}

{{-- ══════════ TOPBAR ══════════ --}}
<header id="topbar">
  <button class="tb-toggle" id="sbToggle">
    <i class="fa fa-bars"></i>
  </button>

  <div class="tb-right">
    {{-- Stock Warning --}}
    <div class="dropdown">
      <button class="tb-btn" data-bs-toggle="dropdown" title="Stock Warning">
        <i class="fa fa-bell-o"></i>
        <span class="tb-badge d-none" id="bellBadge"></span>
      </button>
      <div class="dropdown-menu stock-dd dropdown-menu-end">
        <div class="stock-dd-head">
          <span><i class="fa fa-warning text-warning me-1"></i>Low Stock</span>
          <div class="input-group input-group-sm" style="width:120px">
            <input type="number" class="form-control" id="warnQty" placeholder="Warn qty" min="0" style="border-radius:5px 0 0 5px;font-size:.76rem">
            <button class="btn btn-primary btn-sm px-2" id="btnWarnSave" style="border-radius:0 5px 5px 0">
              <i class="fa fa-check"></i>
            </button>
          </div>
        </div>
        <div id="stockList">
          <div class="stock-dd-empty">
            <i class="fa fa-check-circle text-success fa-lg"></i><br>All stock OK
          </div>
        </div>
        <div class="p-2">
          <a href="{{ route('purchase.add') }}" class="btn btn-sm btn-outline-primary w-100">
            <i class="fa fa-plus me-1"></i>New Purchase
          </a>
        </div>
      </div>
    </div>

    {{-- User --}}
    <div class="dropdown ms-1">
      <div class="tb-avatar" data-bs-toggle="dropdown" style="cursor:pointer" title="{{ Auth::user()->name }}">
        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
      </div>
      <ul class="dropdown-menu tb-dropdown dropdown-menu-end">
        <li>
          <div class="tb-user-info">
            <div class="tb-uname">{{ Auth::user()->name }}</div>
            <div class="tb-uemail">{{ Auth::user()->email }}</div>
            @if(Auth::user()->role_id == 1)
              <span class="badge bg-primary mt-1" style="font-size:.65rem">Super Admin</span>
            @else
              <span class="badge bg-secondary mt-1" style="font-size:.65rem">Staff</span>
            @endif
          </div>
        </li>
        <li>
          <a class="dropdown-item" href="#">
            <i class="fa fa-user-o text-muted"></i> My Profile
          </a>
        </li>
        <li><hr class="dropdown-divider my-1"></li>
        <li>
          <a class="dropdown-item text-danger" href="{{ route('logout') }}"
             onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            <i class="fa fa-sign-out"></i> Sign Out
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </li>
      </ul>
    </div>
  </div>
</header>
{{-- ══════════ END TOPBAR ══════════ --}}

{{-- ══════════ MAIN ══════════ --}}
<main id="main-content">
  @yield('content')
  <footer class="app-footer">
    &copy; {{ date('Y') }} RMC Chemical Co. Ltd &mdash; All rights reserved.
  </footer>
</main>

@endguest

{{-- ══════════ SCRIPTS ══════════ --}}
<!-- jQuery -->
<script src="{{ asset('assets/lib/jquery/jquery.js') }}"></script>
<!-- jQuery UI -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>

<!-- Bootstrap 4 → 5 shim (must run before BS5 bundle) -->
<script>
(function () {
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-toggle]').forEach(function (el) {
      el.setAttribute('data-bs-toggle', el.getAttribute('data-toggle'));
      el.removeAttribute('data-toggle');
    });
    document.querySelectorAll('[data-target]').forEach(function (el) {
      el.setAttribute('data-bs-target', el.getAttribute('data-target'));
      el.removeAttribute('data-target');
    });
    document.querySelectorAll('[data-dismiss]').forEach(function (el) {
      el.setAttribute('data-bs-dismiss', el.getAttribute('data-dismiss'));
      el.removeAttribute('data-dismiss');
    });
  });
}());
</script>

<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<!-- SweetAlert -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<!-- Select2 -->
<script src="{{ asset('assets/lib/select2/js/select2.min.js') }}"></script>

<script>
$(function () {
  /* Toastr */
  toastr.options = { closeButton: true, progressBar: true, positionClass: 'toast-top-right', timeOut: 3000 };

  /* Sidebar toggle */
  $('#sbToggle').on('click', function () {
    $('#sidebar').toggleClass('open');
    $('#sbOverlay').toggleClass('show');
  });
  $('#sbOverlay').on('click', function () {
    $('#sidebar').removeClass('open');
    $(this).removeClass('show');
  });

  /* Hide loading */
  setTimeout(function () { $('#loading').fadeOut(250); }, 600);

  /* Stock warning */
  function fetchStock() {
    $.getJSON('{{ url("fetchstock") }}', function (res) {
      var list = $('#stockList');
      list.empty();
      var count = 0;
      if (res.wsstock != null) $('#warnQty').val(res.wsstock);
      $.each(res.ws || [], function (k, item) {
        if (item.stock >= 0) {
          count++;
          list.append(
            '<div class="stock-dd-item">' +
              '<div style="font-weight:600;font-size:.8rem">' + item.pro_name + '</div>' +
              '<div style="color:#ef4444;font-size:.75rem"><i class="fa fa-warning me-1"></i>Stock: ' + item.stock + '</div>' +
            '</div>'
          );
        }
      });
      if (count === 0) {
        list.html('<div class="stock-dd-empty"><i class="fa fa-check-circle text-success fa-lg"></i><br>All stock OK</div>');
        $('#bellBadge').addClass('d-none');
      } else {
        $('#bellBadge').removeClass('d-none');
      }
    });
  }
  fetchStock();

  $('#btnWarnSave').on('click', function () {
    var qty = $('#warnQty').val();
    if (!qty) { toastr.warning('Enter a quantity'); return; }
    $.getJSON('{{ url("warningdata") }}', { id: qty }, function (res) {
      if (res.success) { toastr.success(res.success); fetchStock(); }
      else toastr.error(res.error);
    });
  });

  /* DataTables auto-init */
  if ($('#datatable1').length && !$.fn.dataTable.isDataTable('#datatable1')) {
    $('#datatable1').DataTable({
      responsive: true,
      dom: 'Bfrtip',
      buttons: [
        { extend: 'copy',  className: 'btn btn-sm btn-outline-secondary' },
        { extend: 'excel', className: 'btn btn-sm btn-outline-success' },
        { extend: 'pdf',   className: 'btn btn-sm btn-outline-danger' },
        { extend: 'print', className: 'btn btn-sm btn-outline-primary' }
      ],
      language: { searchPlaceholder: 'Search…', sSearch: '', lengthMenu: '_MENU_ rows' }
    });
  }
  if ($('#datatable2').length && !$.fn.dataTable.isDataTable('#datatable2')) {
    $('#datatable2').DataTable({ bLengthChange: false, searching: false, responsive: true });
  }

  /* Select2 auto-init */
  $('select[data-placeholder]').each(function () {
    $(this).select2({ placeholder: $(this).data('placeholder'), allowClear: true, width: '100%' });
  });

  /* SweetAlert delete */
  $(document).on('click', '#delete', function (e) {
    e.preventDefault();
    var link = $(this).attr('href');
    swal({ title: 'Delete this record?', text: 'This cannot be undone!', icon: 'warning', buttons: true, dangerMode: true })
      .then(function (ok) { if (ok) window.location.href = link; });
  });

  /* Flash messages */
  @if(Session::has('message')) toastr.success("{{ session('message') }}"); @endif
  @if(Session::has('error'))   toastr.error("{{ session('error') }}"); @endif
  @if(Session::has('info'))    toastr.info("{{ session('info') }}"); @endif
  @if(Session::has('warning')) toastr.warning("{{ session('warning') }}"); @endif
});
</script>

@stack('script')
</body>
</html>
