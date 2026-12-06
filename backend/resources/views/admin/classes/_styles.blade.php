<style>
    .page-header { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:24px; flex-wrap:wrap; }
    .page-description { color:#64748B; font-size:14px; margin-top:6px; }
    .primary-btn { display:inline-block; background:#3478C8; color:white; padding:11px 17px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600; border:none; cursor:pointer; }
    .primary-btn:hover { background:#183B66; }
    .secondary-btn { display:inline-block; background:white; color:#183B66; padding:10px 16px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600; border:1px solid #E5EAF1; cursor:pointer; }
    .secondary-btn:hover { background:#EAF2FB; }
    .table-card, .form-card { background:white; border:1px solid #E5EAF1; border-radius:12px; overflow:hidden; margin-bottom:24px; }
    .form-card { padding:24px; }
    .card-title { color:#183B66; font-family:'Poppins',sans-serif; font-size:16px; margin:0 0 4px; }
    .card-head { padding:18px 18px 0; }
    .table-wrapper { width:100%; overflow-x:auto; }
    table { width:100%; border-collapse:collapse; min-width:760px; }
    th, td { padding:14px 18px; text-align:left; border-bottom:1px solid #E5EAF1; font-size:13px; }
    th { background:#F7F9FC; color:#475569; font-weight:600; }
    td { color:#334155; }
    .action-link { color:#3478C8; text-decoration:none; font-weight:600; margin-right:10px; }
    .status { display:inline-block; padding:5px 10px; border-radius:20px; font-size:11px; font-weight:600; }
    .status-aktif { background:#DCFCE7; color:#166534; }
    .status-dipindahkan { background:#FEF3C7; color:#92400E; }
    .empty-state { text-align:center; padding:35px 20px; color:#64748B; }
    .pagination { padding:16px; }
    .form-group { margin-bottom:18px; }
    .form-group label { display:block; margin-bottom:7px; font-size:13px; font-weight:600; color:#202B3C; }
    .form-control { width:100%; padding:11px 13px; border:1px solid #CBD5E1; border-radius:8px; background:white; font-size:13px; color:#202B3C; }
    .form-control:focus { outline:2px solid #3478C8; outline-offset:1px; }
    .form-control:disabled { background:#F1F5F9; color:#64748B; }
    .form-hint { margin-top:6px; font-size:12px; color:#64748B; }
    .form-error { margin-top:6px; font-size:12px; color:#B91C1C; }
    .form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:0 20px; }
    .check-list { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:8px; }
    .check-item { display:flex; align-items:center; gap:8px; font-size:13px; font-weight:400 !important; margin:0 !important; }
    .form-actions { display:flex; gap:10px; margin-top:8px; flex-wrap:wrap; }
    .info-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; }
    .info-item span { display:block; font-size:12px; color:#64748B; margin-bottom:4px; }
    .info-item strong { font-size:14px; color:#183B66; }
    .inline-form { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
    .inline-form .form-control { width:auto; min-width:150px; padding:8px 10px; }
    .toolbar { display:flex; gap:12px; flex-wrap:wrap; align-items:end; margin-bottom:20px; }
    .toolbar .form-group { margin-bottom:0; min-width:200px; }
    .alert-validation { background:#FEE2E2; color:#991B1B; padding:13px 16px; border-radius:8px; margin-bottom:18px; font-size:13px; }
    @media (max-width:768px) { .form-grid { grid-template-columns:1fr; } }
</style>
