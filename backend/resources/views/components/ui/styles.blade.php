<style>
.ui-page-header {
    display:flex; justify-content:space-between; align-items:center;
    gap:16px; flex-wrap:wrap; margin-bottom:24px;
}
.ui-page-header h2 {
    margin:0; color:#183B66; font-size:21px; font-weight:700;
}
.ui-page-header p {
    margin:7px 0 0; color:#64748B; font-size:13px;
}
.ui-stat-grid {
    display:grid; grid-template-columns:repeat(4,minmax(0,1fr));
    gap:15px; margin-bottom:22px;
}
.ui-stat-card {
    background:#fff; border:1px solid #E5EAF1;
    border-radius:12px; padding:19px;
}
.ui-stat-label { color:#64748B; font-size:12px; }
.ui-stat-value { color:#183B66; font-size:27px; font-weight:700; margin-top:8px; }
.ui-stat-description { color:#94A3B8; font-size:11px; margin-top:4px; }
.ui-badge {
    display:inline-flex; padding:5px 10px; border-radius:20px;
    font-size:11px; font-weight:700; white-space:nowrap;
}
.ui-badge-success { background:#DCFCE7; color:#166534; }
.ui-badge-danger { background:#FEE2E2; color:#991B1B; }
.ui-badge-warning { background:#FEF3C7; color:#92400E; }
.ui-badge-neutral { background:#F1F5F9; color:#475569; }
.ui-alert { padding:13px 16px; border-radius:9px; margin-bottom:17px; font-size:13px; }
.ui-alert ul { margin:8px 0 0; padding-left:20px; }
.ui-alert-success { background:#DCFCE7; color:#166534; }
.ui-alert-danger { background:#FEE2E2; color:#991B1B; }
.ui-empty-state { text-align:center; padding:45px 20px; color:#64748B; }
.ui-empty-state strong { display:block; color:#183B66; margin-bottom:6px; }
.ui-empty-state p { font-size:13px; margin:0; }
.ui-empty-icon { font-size:28px; margin-bottom:10px; }
.ui-button {
    display:inline-flex; align-items:center; justify-content:center;
    border:0; border-radius:8px; padding:10px 16px;
    font-size:12px; font-weight:650; cursor:pointer; text-decoration:none;
}
.ui-button-primary { background:#3478C8; color:#fff; }
.ui-button-primary:hover { background:#183B66; color:#fff; }
.ui-button-secondary { background:#EAF2FB; color:#183B66; }
.ui-button-danger { background:#FEE2E2; color:#991B1B; }
@media(max-width:900px) {
    .ui-stat-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media(max-width:560px) {
    .ui-stat-grid { gap:9px; }
    .ui-stat-card { padding:14px; }
    .ui-stat-value { font-size:23px; }
}
</style>