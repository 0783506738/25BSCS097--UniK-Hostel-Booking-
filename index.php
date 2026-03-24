<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>UniK Hostel Booking — Admin Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
:root {
  --maroon:#7B1F2E; --maroon-dark:#5A1520; --maroon-light:#a02840;
  --yellow:#F5C518; --yellow-pale:#FFF8DC; --yellow-dark:#c9a00e;
  --blue:#1A3A6B; --blue-mid:#2255A4; --blue-light:#4A7EC7; --blue-pale:#E8F0FC;
  --white:#FFFFFF; --off-white:#F9F7F2;
  --gray-100:#F3F4F6; --gray-200:#E5E7EB; --gray-400:#9CA3AF;
  --gray-500:#6B7280; --gray-700:#374151; --gray-900:#111827;
  --shadow-sm:0 1px 3px rgba(0,0,0,.08); --shadow-md:0 4px 16px rgba(0,0,0,.12);
  --shadow-lg:0 12px 40px rgba(0,0,0,.18);
  --radius:12px; --radius-sm:8px; --transition:.22s cubic-bezier(.4,0,.2,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:var(--off-white);color:var(--gray-900);min-height:100vh;overflow-x:hidden;}

/* LOGIN */
#loginPage{min-height:100vh;display:flex;align-items:stretch;}
.login-left{flex:0 0 48%;background:var(--maroon);display:flex;flex-direction:column;justify-content:center;align-items:center;padding:60px 48px;position:relative;overflow:hidden;}
.login-left::before{content:'';position:absolute;inset:0;background:url('assets/img/unik_logo_bg.png') center center/55% no-repeat,radial-gradient(ellipse at 20% 80%,rgba(245,197,24,.12) 0%,transparent 60%),radial-gradient(ellipse at 80% 10%,rgba(26,58,107,.35) 0%,transparent 60%);opacity:.18;}
.login-left::after{content:'';position:absolute;bottom:-80px;right:-80px;width:320px;height:320px;border-radius:50%;border:60px solid rgba(245,197,24,.12);}
.login-logo{position:relative;text-align:center;z-index:1;}
.login-logo .crest-img{width:110px;height:110px;margin:0 auto 24px;filter:drop-shadow(0 0 18px rgba(245,197,24,.45));animation:logoPulse 3s ease-in-out infinite;}
.login-logo .crest-img img{width:100%;height:100%;object-fit:contain;}
@keyframes logoPulse{0%,100%{filter:drop-shadow(0 0 14px rgba(245,197,24,.4))}50%{filter:drop-shadow(0 0 28px rgba(245,197,24,.75));}}
.login-logo h1{font-family:'Playfair Display',serif;font-size:2.6rem;color:var(--white);line-height:1.1;margin-bottom:12px;}
.login-logo h1 span{color:var(--yellow);}
.login-logo p{color:rgba(255,255,255,.65);font-size:.95rem;letter-spacing:.04em;text-transform:uppercase;}
.login-feature-list{position:relative;z-index:1;margin-top:48px;display:flex;flex-direction:column;gap:16px;}
.login-feature-list li{display:flex;align-items:center;gap:14px;color:rgba(255,255,255,.8);font-size:.92rem;list-style:none;}
.login-feature-list li i{width:36px;height:36px;background:rgba(245,197,24,.18);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--yellow);flex-shrink:0;}
.login-right{flex:1;display:flex;align-items:center;justify-content:center;padding:60px 48px;background:var(--white);}
.login-card{width:100%;max-width:420px;}
.login-card .tab-bar{display:flex;background:var(--gray-100);border-radius:var(--radius);padding:4px;margin-bottom:36px;}
.login-card .tab-bar button{flex:1;padding:10px;border:none;background:transparent;border-radius:var(--radius-sm);font-family:'DM Sans',sans-serif;font-size:.92rem;font-weight:500;color:var(--gray-500);cursor:pointer;transition:var(--transition);}
.login-card .tab-bar button.active{background:var(--maroon);color:var(--white);box-shadow:var(--shadow-sm);}
.form-title{font-family:'Playfair Display',serif;font-size:1.9rem;color:var(--maroon);margin-bottom:6px;}
.form-subtitle{color:var(--gray-500);font-size:.9rem;margin-bottom:32px;}
.form-group{margin-bottom:20px;}
.form-group label{display:block;font-size:.85rem;font-weight:600;color:var(--gray-700);margin-bottom:7px;letter-spacing:.02em;text-transform:uppercase;}
.input-wrap{position:relative;}
.input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--gray-500);font-size:.9rem;pointer-events:none;}
.input-wrap input,.input-wrap select{width:100%;padding:12px 14px 12px 40px;border:2px solid var(--gray-200);border-radius:var(--radius-sm);font-family:'DM Sans',sans-serif;font-size:.95rem;color:var(--gray-900);background:var(--white);transition:var(--transition);outline:none;appearance:none;}
.input-wrap input:focus,.input-wrap select:focus{border-color:var(--maroon);box-shadow:0 0 0 3px rgba(123,31,46,.1);}
.btn-primary{width:100%;padding:14px;background:var(--maroon);color:var(--white);border:none;border-radius:var(--radius-sm);font-family:'DM Sans',sans-serif;font-size:1rem;font-weight:600;cursor:pointer;transition:var(--transition);}
.btn-primary:hover{background:var(--maroon-light);transform:translateY(-1px);box-shadow:var(--shadow-md);}
.login-footer{text-align:center;margin-top:24px;font-size:.85rem;color:var(--gray-500);}
.alert{padding:12px 16px;border-radius:var(--radius-sm);font-size:.88rem;margin-bottom:20px;display:none;align-items:center;gap:8px;}
.alert.error{background:#FEF2F2;color:#DC2626;border:1px solid #FCA5A5;}
.alert.success-msg{background:#F0FDF4;color:#16A34A;border:1px solid #86EFAC;}

/* NOTICE BOARD */
.notice-board{margin-bottom:24px;}
.notice-item{display:flex;align-items:flex-start;gap:14px;padding:14px 20px;border-bottom:1px solid var(--gray-100);transition:var(--transition);}
.notice-item:last-child{border-bottom:none;}
.notice-item:hover{background:var(--blue-pale);}
.notice-icon{width:38px;height:38px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0;margin-top:2px;}
.notice-body{flex:1;}
.notice-title{font-size:.9rem;font-weight:600;color:var(--gray-900);margin-bottom:3px;}
.notice-desc{font-size:.82rem;color:var(--gray-500);line-height:1.5;}
.notice-date{font-size:.73rem;color:var(--gray-400);margin-top:4px;}

/* APP SHELL */
#app{display:none;min-height:100vh;flex-direction:column;}
.topbar{height:64px;background:var(--maroon);display:flex;align-items:center;justify-content:space-between;padding:0 28px;position:fixed;top:0;left:0;right:0;z-index:100;box-shadow:0 2px 20px rgba(0,0,0,.25);}
.topbar-brand{display:flex;align-items:center;gap:12px;}
.topbar-brand .icon{width:38px;height:38px;background:var(--yellow);border-radius:8px;display:flex;align-items:center;justify-content:center;}
.topbar-brand .icon i{color:var(--maroon);font-size:1rem;}
.topbar-brand span{font-family:'Playfair Display',serif;font-size:1.25rem;color:var(--white);font-weight:700;}
.topbar-brand span em{color:var(--yellow);font-style:normal;}
.topbar-right{display:flex;align-items:center;gap:20px;}
.admin-pill{display:flex;align-items:center;gap:10px;background:rgba(255,255,255,.1);padding:6px 14px 6px 6px;border-radius:40px;}
.admin-pill .av{width:32px;height:32px;background:var(--yellow);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;color:var(--maroon);}
.admin-pill span{color:var(--white);font-size:.88rem;font-weight:500;}
.topbar-logout{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:var(--white);padding:7px 16px;border-radius:6px;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:.85rem;font-weight:500;transition:var(--transition);}
.topbar-logout:hover{background:rgba(255,255,255,.22);}
.layout{display:flex;padding-top:64px;min-height:100vh;}
.sidebar{width:260px;background:var(--blue);min-height:calc(100vh - 64px);position:fixed;top:64px;left:0;bottom:0;overflow-y:auto;padding:24px 0;z-index:90;}
.sidebar-section{margin-bottom:8px;}
.sidebar-label{padding:4px 20px 8px;font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.35);}
.sidebar-item{display:flex;align-items:center;gap:12px;padding:11px 20px;cursor:pointer;transition:var(--transition);color:rgba(255,255,255,.65);font-size:.92rem;font-weight:500;border:none;background:transparent;width:100%;text-align:left;}
.sidebar-item i{width:20px;text-align:center;font-size:.95rem;}
.sidebar-item:hover{background:rgba(255,255,255,.08);color:var(--white);}
.sidebar-item.active{background:rgba(245,197,24,.15);color:var(--yellow);border-right:3px solid var(--yellow);}
.sidebar-item .badge{margin-left:auto;background:var(--maroon);color:var(--white);font-size:.7rem;padding:2px 8px;border-radius:20px;font-weight:600;}
.main{margin-left:260px;flex:1;padding:32px;min-height:calc(100vh - 64px);}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;}
.page-header h2{font-family:'Playfair Display',serif;font-size:1.9rem;color:var(--maroon);}
.page-header p{color:var(--gray-500);font-size:.88rem;margin-top:2px;}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:28px;}
.stat-card{background:var(--white);border-radius:var(--radius);padding:24px;box-shadow:var(--shadow-sm);border-top:4px solid transparent;position:relative;overflow:hidden;transition:var(--transition);}
.stat-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-md);}
.stat-card.maroon{border-top-color:var(--maroon);}.stat-card.blue{border-top-color:var(--blue-mid);}
.stat-card.yellow{border-top-color:var(--yellow-dark);}.stat-card.green{border-top-color:#16A34A;}
.stat-icon{width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:16px;}
.stat-card.maroon .stat-icon{background:rgba(123,31,46,.1);color:var(--maroon);}
.stat-card.blue   .stat-icon{background:rgba(34,85,164,.1);color:var(--blue-mid);}
.stat-card.yellow .stat-icon{background:rgba(201,160,14,.1);color:var(--yellow-dark);}
.stat-card.green  .stat-icon{background:rgba(22,163,74,.1);color:#16A34A;}
.stat-value{font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:900;color:var(--gray-900);line-height:1;margin-bottom:4px;}
.stat-label{color:var(--gray-500);font-size:.85rem;}
.stat-delta{font-size:.78rem;font-weight:600;margin-top:8px;color:#16A34A;}
.panel{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;margin-bottom:24px;}
.panel-header{padding:18px 24px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--gray-100);}
.panel-title{font-family:'Playfair Display',serif;font-size:1.15rem;color:var(--maroon);display:flex;align-items:center;gap:10px;}
.panel-title i{width:32px;height:32px;background:rgba(123,31,46,.1);border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:.85rem;color:var(--maroon);}
.panel-body{padding:24px;}
table{width:100%;border-collapse:collapse;}
thead th{padding:10px 16px;text-align:left;font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--gray-500);background:var(--gray-100);border-bottom:2px solid var(--gray-200);}
tbody td{padding:14px 16px;font-size:.9rem;color:var(--gray-700);border-bottom:1px solid var(--gray-100);vertical-align:middle;}
tbody tr:last-child td{border-bottom:none;}
tbody tr:hover td{background:var(--blue-pale);}
.badge-pill{padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:600;display:inline-block;}
.badge-pill.confirmed{background:#D1FAE5;color:#065F46;}
.badge-pill.pending{background:#FEF3C7;color:#92400E;}
.badge-pill.cancelled{background:#FEE2E2;color:#991B1B;}
.badge-pill.available{background:#DBEAFE;color:#1E40AF;}
.badge-pill.occupied{background:#F3F4F6;color:#374151;}
.badge-pill.paid{background:#D1FAE5;color:#065F46;}
.badge-pill.unpaid{background:#FEE2E2;color:#991B1B;}
.badge-pill.male{background:#DBEAFE;color:#1E40AF;}
.badge-pill.female{background:#FCE7F3;color:#9D174D;}
.badge-pill.sent{background:#FEF3C7;color:#92400E;}
.action-btn{padding:5px 12px;border:none;border-radius:6px;font-size:.8rem;font-weight:600;cursor:pointer;transition:var(--transition);margin-right:4px;font-family:'DM Sans',sans-serif;}
.action-btn.approve{background:#D1FAE5;color:#065F46;}.action-btn.approve:hover{background:#6EE7B7;}
.action-btn.reject{background:#FEE2E2;color:#991B1B;}.action-btn.reject:hover{background:#FCA5A5;}
.action-btn.view{background:var(--blue-pale);color:var(--blue-mid);}
.action-btn.edit{background:#FEF9C3;color:#854D0E;}
.action-btn.delete{background:#FEE2E2;color:#991B1B;}
.action-btn.demand{background:rgba(123,31,46,.1);color:var(--maroon);}
.action-btn.demand:hover{background:var(--maroon);color:var(--white);}
.action-btn.book{background:rgba(34,85,164,.1);color:var(--blue-mid);}
.action-btn.book:hover{background:var(--blue-mid);color:var(--white);}
.btn{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:var(--radius-sm);font-family:'DM Sans',sans-serif;font-size:.88rem;font-weight:600;cursor:pointer;border:none;transition:var(--transition);}
.btn-maroon{background:var(--maroon);color:var(--white);}.btn-maroon:hover{background:var(--maroon-light);}
.btn-blue{background:var(--blue-mid);color:var(--white);}.btn-blue:hover{background:var(--blue-light);}
.btn-yellow{background:var(--yellow);color:var(--maroon);}
.btn-outline{background:transparent;border:2px solid var(--gray-200);color:var(--gray-700);}
.btn-outline:hover{border-color:var(--maroon);color:var(--maroon);}
.btn-danger{background:#FEE2E2;color:#991B1B;border:none;}.btn-danger:hover{background:#FCA5A5;}
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;display:none;align-items:center;justify-content:center;backdrop-filter:blur(4px);}
.modal-overlay.open{display:flex;}
.modal{background:var(--white);border-radius:16px;width:90%;max-width:620px;max-height:92vh;overflow-y:auto;box-shadow:var(--shadow-lg);animation:modalIn .25s cubic-bezier(.4,0,.2,1);}
.modal.wide{max-width:780px;}
@keyframes modalIn{from{opacity:0;transform:scale(.95) translateY(20px)}to{opacity:1;transform:scale(1) translateY(0)}}
.modal-header{padding:24px 28px 0;display:flex;align-items:center;justify-content:space-between;}
.modal-header h3{font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--maroon);}
.modal-close{width:32px;height:32px;background:var(--gray-100);border:none;border-radius:6px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:var(--transition);}
.modal-close:hover{background:var(--gray-200);}
.modal-body{padding:24px 28px 32px;}
.modal-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.modal-grid .full{grid-column:1/-1;}
.modal-label{display:block;font-size:.8rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--gray-500);margin-bottom:6px;}
.modal-input{width:100%;padding:10px 14px;border:2px solid var(--gray-200);border-radius:var(--radius-sm);font-family:'DM Sans',sans-serif;font-size:.92rem;color:var(--gray-900);outline:none;transition:var(--transition);}
.modal-input:focus{border-color:var(--maroon);box-shadow:0 0 0 3px rgba(123,31,46,.1);}
.modal-footer{padding:0 28px 24px;display:flex;gap:12px;justify-content:flex-end;}
.toast{position:fixed;bottom:28px;right:28px;background:var(--gray-900);color:var(--white);padding:14px 20px;border-radius:var(--radius-sm);font-size:.88rem;font-weight:500;z-index:500;transform:translateY(80px);opacity:0;transition:all .3s cubic-bezier(.4,0,.2,1);display:flex;align-items:center;gap:10px;box-shadow:var(--shadow-lg);}
.toast.show{transform:translateY(0);opacity:1;}
.toast.success{border-left:4px solid #16A34A;}
.toast.warning{border-left:4px solid var(--yellow-dark);}
.toast.info{border-left:4px solid var(--blue-mid);}
.rooms-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px;}
.room-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;transition:var(--transition);}
.room-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-md);}
.room-card-header{height:80px;display:flex;align-items:center;justify-content:center;font-size:2rem;position:relative;}
.room-card-header.maroon-bg{background:rgba(123,31,46,.08);}
.room-card-header.blue-bg{background:rgba(26,58,107,.08);}
.room-card-header .room-status{position:absolute;top:12px;right:12px;}
.room-card-body{padding:16px;}
.room-card-body h4{font-family:'Playfair Display',serif;font-size:1.05rem;color:var(--gray-900);margin-bottom:4px;}
.room-card-body p{font-size:.82rem;color:var(--gray-500);margin-bottom:10px;}
.room-price{font-family:'JetBrains Mono',monospace;font-size:.95rem;font-weight:600;color:var(--maroon);}
.filter-bar{display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap;}
.search-box{position:relative;flex:1;min-width:200px;}
.search-box i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--gray-500);font-size:.85rem;}
.search-box input{width:100%;padding:9px 14px 9px 36px;border:2px solid var(--gray-200);border-radius:var(--radius-sm);font-family:'DM Sans',sans-serif;font-size:.88rem;outline:none;transition:var(--transition);background:var(--white);}
.search-box input:focus{border-color:var(--maroon);}
.filter-select{padding:9px 14px;border:2px solid var(--gray-200);border-radius:var(--radius-sm);font-family:'DM Sans',sans-serif;font-size:.88rem;color:var(--gray-700);background:var(--white);outline:none;cursor:pointer;}
.page{display:none;}.page.active{display:block;}
.chart-area{height:200px;background:linear-gradient(135deg,var(--blue-pale) 0%,var(--yellow-pale) 100%);border-radius:var(--radius-sm);display:flex;align-items:flex-end;padding:20px 16px 0;gap:8px;overflow:hidden;}
.chart-bar{flex:1;border-radius:4px 4px 0 0;transition:opacity .2s;cursor:pointer;position:relative;}
.chart-bar:hover{opacity:.8;}
.chart-bar .bar-tip{position:absolute;bottom:100%;left:50%;transform:translateX(-50%);background:var(--gray-900);color:var(--white);font-size:.72rem;padding:3px 7px;border-radius:4px;white-space:nowrap;opacity:0;pointer-events:none;transition:opacity .2s;margin-bottom:4px;}
.chart-bar:hover .bar-tip{opacity:1;}
.chart-labels{display:flex;padding:8px 16px 0;gap:8px;}
.chart-labels span{flex:1;text-align:center;font-size:.72rem;color:var(--gray-500);}
.welcome-banner{background:linear-gradient(135deg,var(--maroon) 0%,var(--blue) 100%);border-radius:var(--radius);padding:28px 32px;display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;position:relative;overflow:hidden;}
.welcome-banner::after{content:'';position:absolute;bottom:-40px;right:100px;width:200px;height:200px;border-radius:50%;background:rgba(245,197,24,.08);}
.welcome-banner h2{font-family:'Playfair Display',serif;font-size:1.7rem;color:var(--white);margin-bottom:6px;}
.welcome-banner h2 span{color:var(--yellow);}
.welcome-banner p{color:rgba(255,255,255,.65);font-size:.9rem;}
.welcome-banner .quick-stats{display:flex;gap:24px;}
.quick-stat{text-align:center;background:rgba(255,255,255,.1);padding:12px 20px;border-radius:var(--radius-sm);}
.quick-stat strong{display:block;font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--yellow);}
.quick-stat span{font-size:.78rem;color:rgba(255,255,255,.6);}
/* Hostel cards */
.hostels-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:22px;}
.hostel-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;transition:var(--transition);}
.hostel-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-md);}
.hostel-card-img{height:180px;background:linear-gradient(135deg,var(--maroon),var(--blue));display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;}
.hostel-card-img img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;}
.hostel-card-img .img-overlay{position:absolute;inset:0;background:rgba(0,0,0,.25);display:flex;align-items:center;justify-content:center;}
.hostel-card-img .placeholder-icon{font-size:3rem;color:rgba(255,255,255,.5);z-index:1;}
.hostel-img-upload{position:absolute;bottom:10px;right:10px;z-index:2;}
.hostel-img-btn{background:rgba(255,255,255,.9);border:none;border-radius:8px;padding:6px 12px;font-size:.78rem;font-weight:600;cursor:pointer;color:var(--maroon);display:flex;align-items:center;gap:5px;transition:var(--transition);}
.hostel-img-btn:hover{background:var(--white);}
.hostel-card-body{padding:18px;}
.hostel-card-body h3{font-family:'Playfair Display',serif;font-size:1.15rem;margin-bottom:6px;color:var(--gray-900);}
.hostel-card-meta{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px;}
.hostel-card-body p{font-size:.83rem;color:var(--gray-500);margin-bottom:14px;}
.hostel-card-footer{display:flex;justify-content:space-between;align-items:center;padding:12px 18px;border-top:1px solid var(--gray-100);background:var(--gray-100);}
.hostel-card-footer .room-count{font-size:.83rem;color:var(--gray-500);}
.hostel-card-footer .room-count strong{color:var(--gray-900);}
/* Student booking modal */
.room-option{border:2px solid var(--gray-200);border-radius:var(--radius-sm);padding:14px;cursor:pointer;transition:var(--transition);margin-bottom:10px;display:flex;align-items:center;justify-content:space-between;}
.room-option:hover{border-color:var(--maroon);background:rgba(123,31,46,.03);}
.room-option.selected{border-color:var(--maroon);background:rgba(123,31,46,.06);}
.room-option .r-info h5{font-size:.92rem;font-weight:600;color:var(--gray-900);}
.room-option .r-info p{font-size:.8rem;color:var(--gray-500);}
.room-option .r-price{font-family:'JetBrains Mono',monospace;font-size:.9rem;font-weight:700;color:var(--maroon);}
/* Demand note preview */
.demand-preview{background:var(--white);border:2px solid var(--gray-200);border-radius:var(--radius);padding:28px;font-family:'DM Sans',sans-serif;}
.demand-preview .header{display:flex;justify-content:space-between;margin-bottom:20px;padding-bottom:16px;border-bottom:3px double var(--maroon);}
.demand-preview .uni-name{font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--maroon);}
.demand-preview .uni-name small{display:block;font-family:'DM Sans',sans-serif;font-size:.78rem;color:var(--gray-500);}
.demand-preview .stamp{font-family:'JetBrains Mono',monospace;font-size:.78rem;color:var(--blue-mid);text-align:right;}
.demand-preview h4{text-align:center;font-size:1rem;text-transform:uppercase;letter-spacing:.1em;margin-bottom:20px;color:var(--maroon);font-weight:700;}
.demand-preview .footer-note{margin-top:20px;font-size:.8rem;color:var(--gray-500);border-top:1px solid var(--gray-200);padding-top:14px;}
/* Confirm dialog */
.confirm-dialog{background:var(--white);border-radius:var(--radius);padding:28px;max-width:420px;width:90%;text-align:center;box-shadow:var(--shadow-lg);}
.confirm-dialog h4{font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--maroon);margin-bottom:10px;}
.confirm-dialog p{color:var(--gray-500);font-size:.9rem;margin-bottom:24px;}
.confirm-dialog .btns{display:flex;gap:12px;justify-content:center;}
</style>
</head>
<body>

<!-- LOGIN PAGE -->
<div id="loginPage">
  <div class="login-left">
    <div class="login-logo">
      <div class="crest-img">
        <img src="assets/img/download.jfif" alt="University of Kisubi Crest"/>
      </div>
      <h1>UniK<br/><span>Hostel</span></h1>
      <p>University of Kisubi — Booking System</p>
    </div>
    <ul class="login-feature-list">
      <?php
        // ── DYNAMIC LOOP via db_connect.php + tbl_content ──
        // Hard-coded <li> blocks removed. Data now comes from DB.
        include __DIR__ . '/partials/features.php';
      ?>
    </ul>
  </div>
  <div class="login-right">
    <div class="login-card">
      <div class="tab-bar">
        <button class="active" onclick="switchAuthTab('login',this)">Sign In</button>
        <button onclick="switchAuthTab('signup',this)">Create Account</button>
      </div>
      <div id="loginForm">
        <h2 class="form-title">Welcome back</h2>
        <p class="form-subtitle">Sign in to your Admin Portal</p>
        <div class="alert error" id="loginError"><i class="fas fa-exclamation-circle"></i> <span id="loginErrMsg">Invalid credentials.</span></div>
        <div class="form-group">
          <label>Email Address</label>
          <div class="input-wrap"><i class="fas fa-envelope"></i>
            <input type="email" id="loginEmail" placeholder="admin@unik.ac.ug" value="admin@unik.ac.ug"/>
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="input-wrap"><i class="fas fa-lock"></i>
            <input type="password" id="loginPassword" placeholder="••••••••" value="admin123"/>
          </div>
        </div>
        <button class="btn-primary" onclick="doLogin()">Sign In <i class="fas fa-arrow-right" style="margin-left:8px"></i></button>
        <div class="login-footer" style="margin-top:20px">
          <span style="font-size:.75rem;color:var(--gray-400)">Login: admin@unik.ac.ug &nbsp;/&nbsp; admin123</span>
        </div>
      </div>
      <div id="signupForm" style="display:none">
        <h2 class="form-title">Create Account</h2>
        <p class="form-subtitle">Register a new admin account</p>
        <div class="alert success-msg" id="signupSuccess" style="display:none"><i class="fas fa-check-circle"></i> Account created! You can now sign in.</div>
        <div class="form-group">
          <label>Full Name</label>
          <div class="input-wrap"><i class="fas fa-user"></i><input type="text" id="signupName" placeholder="e.g. Grace Nakabugo"/></div>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <div class="input-wrap"><i class="fas fa-envelope"></i><input type="email" id="signupEmail" placeholder="you@unik.ac.ug"/></div>
        </div>
        <div class="form-group">
          <label>Role</label>
          <div class="input-wrap"><i class="fas fa-id-badge"></i>
            <select id="signupRole"><option value="admin">Admin</option><option value="warden">Warden</option><option value="bursar">Bursar</option></select>
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="input-wrap"><i class="fas fa-lock"></i><input type="password" id="signupPassword" placeholder="Min. 6 characters"/></div>
        </div>
        <button class="btn-primary" onclick="doSignup()">Create Account</button>
      </div>
    </div>
  </div>
</div>

<!-- MAIN APP -->
<div id="app">
  <header class="topbar">
    <div class="topbar-brand">
      <div class="icon" style="background:transparent;padding:2px"><img src="assets/img/unik_logo.png" alt="UNiK" style="width:34px;height:34px;object-fit:contain"/></div>
      <span>UniK <em>Hostel</em></span>
    </div>
    <div class="topbar-right">
      <div class="admin-pill">
        <div class="av" id="adminAvatar">MS</div>
        <span id="adminName">Maurice Semuga</span>
      </div>
      <button class="topbar-logout" onclick="doLogout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </div>
  </header>

  <div class="layout">
    <nav class="sidebar">
      <div class="sidebar-section">
        <div class="sidebar-label">Main</div>
        <button class="sidebar-item active" onclick="navTo('dashboard',this)"><i class="fas fa-th-large"></i> Dashboard</button>
        <button class="sidebar-item" onclick="navTo('bookings',this)"><i class="fas fa-calendar-check"></i> Bookings <span class="badge" id="pendingBadge">0</span></button>
        <button class="sidebar-item" onclick="navTo('payments',this)"><i class="fas fa-money-bill-wave"></i> Payments <span class="badge" id="unpaidBadge">0</span></button>
      </div>
      <div class="sidebar-section">
        <div class="sidebar-label">Hostel Management</div>
        <button class="sidebar-item" onclick="navTo('hostels',this)"><i class="fas fa-building"></i> Hostels</button>
        <button class="sidebar-item" onclick="navTo('rooms',this)"><i class="fas fa-door-open"></i> Rooms</button>
        <button class="sidebar-item" onclick="navTo('students',this)"><i class="fas fa-user-graduate"></i> Students</button>
      </div>
      <div class="sidebar-section">
        <div class="sidebar-label">Finance</div>
        <button class="sidebar-item" onclick="navTo('demand',this)"><i class="fas fa-file-invoice"></i> Demand Notes</button>
        <button class="sidebar-item" onclick="navTo('maintenance',this)"><i class="fas fa-tools"></i> Maintenance</button>
      </div>
      <div class="sidebar-section">
        <div class="sidebar-label">System</div>
        <button class="sidebar-item" onclick="navTo('settings',this)"><i class="fas fa-cog"></i> Settings</button>
        <a class="sidebar-item" href="content_manager.php" style="text-decoration:none"><i class="fas fa-database"></i> Content Manager</a>
      </div>
    </nav>

    <main class="main">

      <!-- DASHBOARD -->
      <div class="page active" id="page-dashboard">
        <div class="welcome-banner">
          <div>
            <h2>Good day, <span id="wbName">Admin</span>! 👋</h2>
            <p>UniK Hostel Admin Portal — <span id="todayDate"></span></p>
          </div>
          <div class="quick-stats">
            <div class="quick-stat"><strong id="qsOccupancy">—</strong><span>Occupancy</span></div>
            <div class="quick-stat"><strong id="qsRevenue">—</strong><span>Revenue</span></div>
            <div class="quick-stat"><strong id="qsPending">—</strong><span>Pending</span></div>
          </div>
        </div>
        <div class="stats-grid">
          <div class="stat-card maroon"><div class="stat-icon"><i class="fas fa-building"></i></div><div class="stat-value" id="statHostels">—</div><div class="stat-label">Total Hostels</div></div>
          <div class="stat-card blue"><div class="stat-icon"><i class="fas fa-door-open"></i></div><div class="stat-value" id="statRooms">—</div><div class="stat-label">Total Rooms</div><div class="stat-delta" id="statAvailable"></div></div>
          <div class="stat-card yellow"><div class="stat-icon"><i class="fas fa-user-graduate"></i></div><div class="stat-value" id="statStudents">—</div><div class="stat-label">Booked Students</div></div>
          <div class="stat-card green"><div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div><div class="stat-value" id="statRevenue">—</div><div class="stat-label">Revenue Collected</div></div>
        </div>
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
          <div class="panel">
            <div class="panel-header"><div class="panel-title"><i class="fas fa-chart-bar"></i>Monthly Bookings</div></div>
            <div class="panel-body"><div class="chart-area" id="monthlyChart"></div><div class="chart-labels" id="chartLabels"></div></div>
          </div>
          <div class="panel">
            <div class="panel-header"><div class="panel-title"><i class="fas fa-clock"></i>Recent Activity</div></div>
            <div class="panel-body" style="padding:0"><div id="activityFeed"></div></div>
          </div>
        </div>
        <!-- DYNAMIC NOTICE BOARD — powered by tbl_content via db_connect.php -->
        <div class="panel notice-board">
          <div class="panel-header">
            <div class="panel-title"><i class="fas fa-bell"></i>Notice Board</div>
            <span style="font-size:.78rem;color:var(--gray-400)">From database &rarr; tbl_content</span>
          </div>
          <div class="panel-body" style="padding:0">
            <?php
              // ── DYNAMIC LOOP: fetches notices from tbl_content ──
              // Add a row in phpMyAdmin → appears here instantly.
              include __DIR__ . '/partials/notices.php';
            ?>
          </div>
        </div>

        <div class="panel">
          <div class="panel-header">
            <div class="panel-title"><i class="fas fa-calendar-check"></i>Pending Approvals</div>
            <button class="btn btn-maroon" onclick="navTo('bookings',null)">View All</button>
          </div>
          <div class="panel-body" style="padding:0">
            <table><thead><tr><th>Student</th><th>Room</th><th>Hostel</th><th>Semester</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody id="pendingTable"></tbody></table>
          </div>
        </div>
      </div>

      <!-- BOOKINGS -->
      <div class="page" id="page-bookings">
        <div class="page-header">
          <div><h2>Bookings</h2><p>Manage all student booking requests</p></div>
          <button class="btn btn-maroon" onclick="openModal('bookingModal')"><i class="fas fa-plus"></i> New Booking</button>
        </div>
        <div class="filter-bar">
          <div class="search-box"><i class="fas fa-search"></i><input type="text" placeholder="Search student or room…" oninput="filterBookings(this.value)"/></div>
          <select class="filter-select" onchange="filterBookingStatus(this.value)">
            <option value="">All Status</option><option>Confirmed</option><option>Pending</option><option>Cancelled</option>
          </select>
        </div>
        <div class="panel"><div class="panel-body" style="padding:0">
          <table><thead><tr><th>#</th><th>Student</th><th>Room</th><th>Hostel</th><th>Semester</th><th>Check-in</th><th>Check-out</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody id="bookingsTable"></tbody></table>
        </div></div>
      </div>

      <!-- PAYMENTS -->
      <div class="page" id="page-payments">
        <div class="page-header">
          <div><h2>Payments</h2><p>Verify and manage student payments</p></div>
          <button class="btn btn-maroon" onclick="openModal('paymentModal')"><i class="fas fa-plus"></i> Add Payment</button>
        </div>
        <div class="filter-bar">
          <div class="search-box"><i class="fas fa-search"></i><input type="text" placeholder="Search student or reference…" oninput="filterPayments(this.value)"/></div>
          <select class="filter-select" onchange="filterPaymentStatus(this.value)">
            <option value="">All Status</option><option>Pending</option><option>Confirmed</option><option>Failed</option>
          </select>
        </div>
        <div class="panel"><div class="panel-body" style="padding:0">
          <table><thead><tr><th>#</th><th>Student</th><th>Amount (UGX)</th><th>Method</th><th>Reference</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody id="paymentsTable"></tbody></table>
        </div></div>
      </div>

      <!-- HOSTELS -->
      <div class="page" id="page-hostels">
        <div class="page-header">
          <div><h2>Hostels</h2><p>Manage hostel blocks, wardens and photos</p></div>
          <button class="btn btn-maroon" onclick="openModal('hostelModal')"><i class="fas fa-plus"></i> Add Hostel</button>
        </div>
        <div class="hostels-grid" id="hostelsGrid"></div>
      </div>

      <!-- ROOMS -->
      <div class="page" id="page-rooms">
        <div class="page-header">
          <div><h2>Rooms</h2><p>View and manage all rooms</p></div>
          <button class="btn btn-maroon" onclick="openModal('roomModal')"><i class="fas fa-plus"></i> Add Room</button>
        </div>
        <div class="filter-bar">
          <select class="filter-select" id="roomHostelFilter" onchange="applyRoomFilters()"><option value="">All Hostels</option></select>
          <select class="filter-select" onchange="applyRoomFilters()" id="roomStatusFilter">
            <option value="">All Status</option><option>Available</option><option>Occupied</option>
          </select>
        </div>
        <div class="rooms-grid" id="roomsGrid"></div>
      </div>

      <!-- STUDENTS -->
      <div class="page" id="page-students">
        <div class="page-header">
          <div><h2>Students</h2><p>Add, manage and book rooms for students</p></div>
          <button class="btn btn-maroon" onclick="openModal('studentModal')"><i class="fas fa-user-plus"></i> Add Student</button>
        </div>
        <div class="filter-bar">
          <div class="search-box"><i class="fas fa-search"></i><input type="text" placeholder="Search by name or reg number…" oninput="filterStudents(this.value)"/></div>
          <select class="filter-select" onchange="filterStudentPayment(this.value)">
            <option value="">All Payment Status</option><option>Paid</option><option>Unpaid</option>
          </select>
        </div>
        <div class="panel"><div class="panel-body" style="padding:0">
          <table><thead><tr><th>Photo</th><th>Reg. No.</th><th>Name</th><th>Gender</th><th>Department</th><th>Year</th><th>Room</th><th>Payment</th><th>Actions</th></tr></thead>
          <tbody id="studentsTable"></tbody></table>
        </div></div>
      </div>

      <!-- DEMAND NOTES -->
      <div class="page" id="page-demand">
        <div class="page-header"><div><h2>Demand Notes</h2><p>Generate and send payment demand notices</p></div></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
          <div class="panel">
            <div class="panel-header"><div class="panel-title"><i class="fas fa-user-graduate"></i>Generate Note</div></div>
            <div class="panel-body">
              <div class="form-group"><label class="modal-label">Student</label>
                <select class="modal-input" id="demandStudent" onchange="updateDemandPreview()"><option value="">-- Choose student --</option></select>
              </div>
              <div class="form-group"><label class="modal-label">Academic Year</label>
                <select class="modal-input" id="demandYear" onchange="updateDemandPreview()">
                  <option>2025/2026</option><option>2024/2025</option>
                </select>
              </div>
              <div class="form-group"><label class="modal-label">Semester</label>
                <select class="modal-input" id="demandSem" onchange="updateDemandPreview()">
                  <option>Semester 1</option><option>Semester 2</option><option>Full Year</option>
                </select>
              </div>
              <div class="form-group"><label class="modal-label">Due Date</label>
                <input class="modal-input" type="date" id="demandDue" onchange="updateDemandPreview()"/>
              </div>
              <button class="btn btn-maroon" onclick="sendDemandNote()" style="width:100%;justify-content:center">
                <i class="fas fa-paper-plane"></i> Send Demand Note
              </button>
            </div>
          </div>
          <div>
            <div class="panel">
              <div class="panel-header"><div class="panel-title"><i class="fas fa-eye"></i>Preview</div></div>
              <div class="panel-body"><div id="demandPreview" style="text-align:center;color:var(--gray-400);padding:40px 0"><i class="fas fa-file-invoice" style="font-size:2.5rem;margin-bottom:12px;display:block"></i>Select a student to preview</div></div>
            </div>
          </div>
        </div>
        <div class="panel">
          <div class="panel-header"><div class="panel-title"><i class="fas fa-history"></i>Sent Demand Notes</div></div>
          <div class="panel-body" style="padding:0">
            <table><thead><tr><th>Ref</th><th>Student</th><th>Amount (UGX)</th><th>Semester</th><th>Due Date</th><th>Sent On</th><th>Status</th></tr></thead>
            <tbody id="demandTable"></tbody></table>
          </div>
        </div>
      </div>

      <!-- MAINTENANCE -->
      <div class="page" id="page-maintenance">
        <div class="page-header">
          <div><h2>Maintenance</h2><p>Track and resolve maintenance issues</p></div>
          <button class="btn btn-maroon" onclick="openModal('maintModal')"><i class="fas fa-plus"></i> Log Issue</button>
        </div>
        <div class="panel"><div class="panel-body" style="padding:0">
          <table><thead><tr><th>Room</th><th>Issue</th><th>Priority</th><th>Reported By</th><th>Assigned To</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
          <tbody id="maintTable"></tbody></table>
        </div></div>
      </div>

      <!-- SETTINGS -->
      <div class="page" id="page-settings">
        <div class="page-header"><div><h2>Settings</h2><p>System and account preferences</p></div></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
          <div class="panel">
            <div class="panel-header"><div class="panel-title"><i class="fas fa-user-cog"></i>Account Settings</div></div>
            <div class="panel-body">
              <div class="form-group"><label class="modal-label">Full Name</label><input class="modal-input" id="settName"/></div>
              <div class="form-group"><label class="modal-label">Email</label><input class="modal-input" id="settEmail"/></div>
              <div class="form-group"><label class="modal-label">Role</label><input class="modal-input" id="settRole" readonly/></div>
              <button class="btn btn-maroon" onclick="showToast('Settings saved!','success')"><i class="fas fa-save"></i> Save Changes</button>
            </div>
          </div>
          <div class="panel">
            <div class="panel-header"><div class="panel-title"><i class="fas fa-cog"></i>System Settings</div></div>
            <div class="panel-body">
              <div class="form-group"><label class="modal-label">Institution Name</label><input class="modal-input" value="University of Kisubi (UNiK)"/></div>
              <div class="form-group"><label class="modal-label">Current Academic Year</label>
                <select class="modal-input"><option>2025/2026</option><option>2024/2025</option></select>
              </div>
              <div class="form-group"><label class="modal-label">Booking Open Date</label><input class="modal-input" type="date" value="2025-07-01"/></div>
              <div class="form-group"><label class="modal-label">Booking Close Date</label><input class="modal-input" type="date" value="2025-09-30"/></div>
              <button class="btn btn-blue" onclick="showToast('System settings updated!','success')"><i class="fas fa-save"></i> Save Settings</button>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- ══════════ MODALS ══════════ -->

<!-- ADD HOSTEL -->
<div class="modal-overlay" id="hostelModal">
  <div class="modal">
    <div class="modal-header"><h3 id="hostelModalTitle">Add New Hostel</h3><button class="modal-close" onclick="closeModal('hostelModal')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <input type="hidden" id="hEditId"/>
      <div class="modal-grid">
        <div class="full"><label class="modal-label">Hostel Name</label><input class="modal-input" id="hName" placeholder="e.g. St. Patrick Hostel"/></div>
        <div><label class="modal-label">Gender Type</label><select class="modal-input" id="hGender"><option>Male</option><option>Female</option><option>Mixed</option></select></div>
        <div><label class="modal-label">Total Floors</label><input class="modal-input" type="number" id="hFloors" min="1" value="2"/></div>
        <div><label class="modal-label">Location</label><input class="modal-input" id="hLocation" placeholder="e.g. East Wing"/></div>
        <div><label class="modal-label">Warden Name</label><input class="modal-input" id="hWarden" placeholder="e.g. Grace Nakabugo"/></div>
        <div class="full"><label class="modal-label">Description</label><input class="modal-input" id="hDesc" placeholder="Brief description…"/></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('hostelModal')">Cancel</button>
      <button class="btn btn-maroon" onclick="saveHostel()"><i class="fas fa-save"></i> Save Hostel</button>
    </div>
  </div>
</div>

<!-- ADD ROOM -->
<div class="modal-overlay" id="roomModal">
  <div class="modal">
    <div class="modal-header"><h3>Add New Room</h3><button class="modal-close" onclick="closeModal('roomModal')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <div class="modal-grid">
        <div><label class="modal-label">Hostel</label>
          <select class="modal-input" id="rHostel"><option value="">-- Select hostel --</option></select>
        </div>
        <div><label class="modal-label">Room Number</label><input class="modal-input" id="rNumber" placeholder="e.g. SJ-301"/></div>
        <div><label class="modal-label">Room Type</label>
          <select class="modal-input" id="rType"><option>Single</option><option>Double</option><option>Triple</option><option>Quad</option></select>
        </div>
        <div><label class="modal-label">Floor</label><input class="modal-input" type="number" id="rFloor" min="1" value="1"/></div>
        <div><label class="modal-label">Price / Semester (UGX)</label><input class="modal-input" type="number" id="rPrice" placeholder="e.g. 600000"/></div>
        <div><label class="modal-label">Status</label><select class="modal-input" id="rStatus"><option>Available</option><option>Occupied</option></select></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('roomModal')">Cancel</button>
      <button class="btn btn-maroon" onclick="addRoom()"><i class="fas fa-plus"></i> Add Room</button>
    </div>
  </div>
</div>

<!-- ADD / EDIT STUDENT -->
<div class="modal-overlay" id="studentModal">
  <div class="modal">
    <div class="modal-header"><h3 id="studentModalTitle">Add New Student</h3><button class="modal-close" onclick="closeModal('studentModal')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <input type="hidden" id="sEditId"/>
      <div class="modal-grid">
        <div><label class="modal-label">Registration No.</label><input class="modal-input" id="sReg" placeholder="UNiK/2024/0001"/></div>
        <div><label class="modal-label">Full Name</label><input class="modal-input" id="sName" placeholder="e.g. John Ssekandi"/></div>
        <div><label class="modal-label">Gender</label><select class="modal-input" id="sGender"><option>Male</option><option>Female</option></select></div>
        <div><label class="modal-label">Year of Study</label><input class="modal-input" type="number" id="sYear" min="1" max="6" value="1"/></div>
        <div class="full"><label class="modal-label">Department / Programme</label><input class="modal-input" id="sDept" placeholder="e.g. Computer Science"/></div>
        <div><label class="modal-label">Payment Status</label><select class="modal-input" id="sPayment"><option>Unpaid</option><option>Paid</option></select></div>
        <div><label class="modal-label">Room (optional)</label><select class="modal-input" id="sRoom"><option value="—">— No room yet —</option></select></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('studentModal')">Cancel</button>
      <button class="btn btn-maroon" onclick="saveStudent()"><i class="fas fa-save"></i> Save Student</button>
    </div>
  </div>
</div>

<!-- BOOK ROOM FOR STUDENT (Admin-assisted booking) -->
<div class="modal-overlay" id="bookingModal">
  <div class="modal wide">
    <div class="modal-header"><h3>Create Booking</h3><button class="modal-close" onclick="closeModal('bookingModal')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <div class="modal-grid">
        <div><label class="modal-label">Student</label>
          <select class="modal-input" id="bStudent" onchange="filterRoomsForBooking()">
            <option value="">-- Select student --</option>
          </select>
        </div>
        <div><label class="modal-label">Semester</label>
          <select class="modal-input" id="bSem"><option>Semester 1</option><option>Semester 2</option><option>Full Year</option></select>
        </div>
        <div><label class="modal-label">Check-in Date</label><input class="modal-input" type="date" id="bCheckin"/></div>
        <div><label class="modal-label">Check-out Date</label><input class="modal-input" type="date" id="bCheckout"/></div>
        <div><label class="modal-label">Gender Filter</label>
          <select class="modal-input" id="bGenderFilter" onchange="filterRoomsForBooking()">
            <option value="">All</option><option>Male</option><option>Female</option><option>Mixed</option>
          </select>
        </div>
        <div><label class="modal-label">Booking Status</label>
          <select class="modal-input" id="bStatus"><option>Confirmed</option><option>Pending</option></select>
        </div>
      </div>
      <div style="margin-top:16px">
        <label class="modal-label">Select Available Room</label>
        <div id="roomPickerList" style="max-height:280px;overflow-y:auto;margin-top:8px">
          <p style="color:var(--gray-400);font-size:.88rem;padding:16px 0">Select a student first to see matching rooms.</p>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('bookingModal')">Cancel</button>
      <button class="btn btn-maroon" onclick="createAdminBooking()"><i class="fas fa-calendar-check"></i> Confirm Booking</button>
    </div>
  </div>
</div>

<!-- ADD PAYMENT -->
<div class="modal-overlay" id="paymentModal">
  <div class="modal">
    <div class="modal-header"><h3>Add Payment</h3><button class="modal-close" onclick="closeModal('paymentModal')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <div class="modal-grid">
        <div class="full"><label class="modal-label">Student</label>
          <select class="modal-input" id="payStudent">
            <option value="">-- Select student --</option>
          </select>
        </div>
        <div><label class="modal-label">Amount (UGX)</label>
          <input class="modal-input" type="number" id="payAmount" placeholder="e.g. 600000"/>
        </div>
        <div><label class="modal-label">Payment Method</label>
          <select class="modal-input" id="payMethod">
            <option>Mobile Money</option>
            <option>Bank Transfer</option>
            <option>Cash</option>
          </select>
        </div>
        <div><label class="modal-label">Reference / Transaction ID</label>
          <input class="modal-input" id="payRef" placeholder="e.g. MTN-TXN-0099"/>
        </div>
        <div><label class="modal-label">Payment Date</label>
          <input class="modal-input" type="date" id="payDate"/>
        </div>
        <div><label class="modal-label">Status</label>
          <select class="modal-input" id="payStatus">
            <option>Confirmed</option>
            <option>Pending</option>
          </select>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('paymentModal')">Cancel</button>
      <button class="btn btn-maroon" onclick="addPayment()"><i class="fas fa-money-bill-wave"></i> Save Payment</button>
    </div>
  </div>
</div>

<!-- MAINTENANCE -->
<div class="modal-overlay" id="maintModal">
  <div class="modal">
    <div class="modal-header"><h3>Log Maintenance Issue</h3><button class="modal-close" onclick="closeModal('maintModal')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <div class="modal-grid">
        <div><label class="modal-label">Room</label><select class="modal-input" id="mRoom"></select></div>
        <div><label class="modal-label">Issue Type</label><input class="modal-input" id="mType" placeholder="e.g. Plumbing"/></div>
        <div><label class="modal-label">Priority</label><select class="modal-input" id="mPriority"><option>Low</option><option selected>Medium</option><option>High</option><option>Urgent</option></select></div>
        <div><label class="modal-label">Assign To</label><input class="modal-input" id="mAssign" placeholder="e.g. David Kato"/></div>
        <div class="full"><label class="modal-label">Description</label><input class="modal-input" id="mDesc" placeholder="Describe the issue…"/></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('maintModal')">Cancel</button>
      <button class="btn btn-maroon" onclick="addMaintenance()"><i class="fas fa-tools"></i> Log Issue</button>
    </div>
  </div>
</div>

<!-- CONFIRM DELETE -->
<div class="modal-overlay" id="confirmModal">
  <div class="confirm-dialog">
    <div style="width:56px;height:56px;background:#FEE2E2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
      <i class="fas fa-trash" style="color:#DC2626;font-size:1.4rem"></i>
    </div>
    <h4 id="confirmTitle">Delete Record?</h4>
    <p id="confirmMsg">This action cannot be undone.</p>
    <div class="btns">
      <button class="btn btn-outline" onclick="closeModal('confirmModal')">Cancel</button>
      <button class="btn btn-danger" id="confirmBtn">Delete</button>
    </div>
  </div>
</div>

<!-- IMAGE UPLOAD (hidden file input) -->
<input type="file" id="sharedImageInput" accept="image/*" style="display:none" onchange="handleImageFileSelected(this)"/>

<div class="toast" id="toast"><i class="fas fa-check-circle" id="toastIcon"></i><span id="toastMsg">Done</span></div>

<!-- ══════════════════════ JAVASCRIPT ══════════════════════ -->
<script>
let currentAdmin = null;
let allBookings  = [];
let allPayments  = [];
let allRooms     = [];
let allStudents  = [];
let allHostels   = [];
let selectedRoomForBooking = null;
let imageUploadModule   = null;
let imageUploadRecordId = null;

/* ═══ API HELPERS ═══════════════════════════════════════ */
async function api(url, options = {}) {
  try {
    const res  = await fetch(url, { headers:{'Content-Type':'application/json'}, ...options });
    const data = await res.json();
    if (!res.ok) { showToast(data.error || 'Request failed', 'warning'); return null; }
    return data;
  } catch(e) { showToast('Network error', 'warning'); return null; }
}
const GET   = (m)      => api(`api/data.php?module=${m}&action=list`);
const POST  = (m,body) => api(`api/data.php?module=${m}&action=create`,{method:'POST',body:JSON.stringify(body)});
const PATCH = (m,id,b) => api(`api/data.php?module=${m}&action=update&id=${id}`,{method:'POST',body:JSON.stringify(b)});
const DEL   = (m,id)   => api(`api/data.php?module=${m}&action=delete&id=${id}`,{method:'POST'});

/* ═══ AUTH ═══════════════════════════════════════════════ */
function switchAuthTab(tab, btn) {
  document.querySelectorAll('.tab-bar button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('loginForm').style.display  = tab==='login'  ? 'block' : 'none';
  document.getElementById('signupForm').style.display = tab==='signup' ? 'block' : 'none';
}
async function doLogin() {
  const email = document.getElementById('loginEmail').value.trim();
  const pass  = document.getElementById('loginPassword').value;
  const data  = await api('api/auth.php?action=login',{method:'POST',body:JSON.stringify({email,password:pass})});
  if (!data) return;
  if (data.error) {
    const el = document.getElementById('loginError');
    document.getElementById('loginErrMsg').textContent = data.error;
    el.style.display = 'flex'; return;
  }
  document.getElementById('loginError').style.display = 'none';
  mountAdmin(data.admin);
}
async function doSignup() {
  const name  = document.getElementById('signupName').value.trim();
  const email = document.getElementById('signupEmail').value.trim();
  const pass  = document.getElementById('signupPassword').value;
  const role  = document.getElementById('signupRole').value;
  const data  = await api('api/auth.php?action=signup',{method:'POST',body:JSON.stringify({name,email,password:pass,role})});
  if (!data || data.error) return;
  document.getElementById('signupSuccess').style.display = 'flex';
  setTimeout(() => {
    document.getElementById('signupSuccess').style.display = 'none';
    switchAuthTab('login', document.querySelector('.tab-bar button'));
    document.getElementById('loginEmail').value = email;
  }, 1800);
}
async function doLogout() {
  await api('api/auth.php?action=logout',{method:'POST'});
  currentAdmin = null;
  document.getElementById('app').style.display = 'none';
  document.getElementById('loginPage').style.display = 'flex';
}
function mountAdmin(admin) {
  currentAdmin = admin;
  document.getElementById('adminName').textContent   = admin.name;
  document.getElementById('adminAvatar').textContent = admin.initials;
  document.getElementById('wbName').textContent      = admin.name.split(' ')[0];
  document.getElementById('todayDate').textContent   = new Date().toLocaleDateString('en-UG',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
  document.getElementById('settName').value  = admin.name;
  document.getElementById('settEmail').value = admin.email;
  document.getElementById('settRole').value  = admin.role;
  document.getElementById('loginPage').style.display = 'none';
  document.getElementById('app').style.display = 'flex';
  initApp();
}
window.addEventListener('DOMContentLoaded', async () => {
  const data = await api('api/auth.php?action=session');
  if (data && data.loggedIn) mountAdmin(data.admin);
});

/* ═══ NAV ════════════════════════════════════════════════ */
function navTo(page, btn) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.sidebar-item').forEach(b => b.classList.remove('active'));
  document.getElementById('page-' + page).classList.add('active');
  if (btn) btn.classList.add('active');
  if (page === 'demand') populateDemandStudents();
}

/* ═══ INIT ═══════════════════════════════════════════════ */
async function initApp() {
  await Promise.all([
    loadBookings(), loadPayments(), loadHostels(),
    loadRooms(), loadStudents(), loadMaintenance(),
    loadDemandNotes(), loadStats()
  ]);
  renderChart();
  renderActivityFeed();
  setDefaultDemandDue();
}

/* ═══ STATS ══════════════════════════════════════════════ */
async function loadStats() {
  const s = await api('api/stats.php');
  if (!s) return;
  document.getElementById('statHostels').textContent  = s.total_hostels;
  document.getElementById('statRooms').textContent    = s.total_rooms;
  document.getElementById('statAvailable').innerHTML  = `<i class="fas fa-arrow-up"></i> ${s.available_rooms} available`;
  document.getElementById('statStudents').textContent = s.booked_students;
  const rev = parseInt(s.revenue_collected)||0;
  document.getElementById('statRevenue').textContent  = 'UGX ' + (rev >= 1000000 ? (rev/1000000).toFixed(1)+'M' : rev.toLocaleString());
  document.getElementById('statRevenue').style.fontSize = '1.4rem';
  document.getElementById('pendingBadge').textContent = s.pending_bookings;
  document.getElementById('unpaidBadge').textContent  = s.unpaid_payments;
  document.getElementById('qsPending').textContent    = s.pending_bookings;
  document.getElementById('qsRevenue').textContent    = 'UGX '+(rev >= 1000000 ? (rev/1000000).toFixed(1)+'M' : rev.toLocaleString());
  const occ = s.total_rooms > 0 ? Math.round(((s.total_rooms - s.available_rooms)/s.total_rooms)*100) : 0;
  document.getElementById('qsOccupancy').textContent  = occ + '%';
}

/* ═══ BOOKINGS ═══════════════════════════════════════════ */
async function loadBookings() {
  allBookings = await GET('bookings') || [];
  renderBookings(allBookings);
  renderPendingDashboard(allBookings);
}
function renderBookings(data) {
  document.getElementById('bookingsTable').innerHTML = data.map(b => `
    <tr>
      <td>${b.id}</td>
      <td><strong>${b.student}</strong></td>
      <td><span style="font-family:'JetBrains Mono',monospace;font-size:.82rem;color:var(--blue-mid)">${b.room}</span></td>
      <td>${b.hostel}</td><td>${b.sem}</td><td>${b.checkin||'—'}</td><td>${b.checkout||'—'}</td>
      <td><span class="badge-pill ${b.status.toLowerCase()}">${b.status}</span></td>
      <td>${b.status==='Pending' ? `
        <button class="action-btn approve" onclick="approveBooking(${b.id})">✓ Approve</button>
        <button class="action-btn reject"  onclick="rejectBooking(${b.id})">✗ Reject</button>
      ` : `<button class="action-btn delete" onclick="confirmDelete('bookings',${b.id},'Delete booking for ${b.student}?')">Delete</button>`}</td>
    </tr>`).join('') || '<tr><td colspan="9" style="text-align:center;padding:32px;color:var(--gray-400)">No bookings found</td></tr>';
}
function renderPendingDashboard(data) {
  const pending = (data||allBookings).filter(b => b.status === 'Pending');
  document.getElementById('pendingTable').innerHTML = pending.map(b => `
    <tr>
      <td><strong>${b.student}</strong></td><td>${b.room}</td><td>${b.hostel}</td><td>${b.sem}</td><td>${b.checkin||'—'}</td>
      <td>
        <button class="action-btn approve" onclick="approveBooking(${b.id})">✓ Approve</button>
        <button class="action-btn reject"  onclick="rejectBooking(${b.id})">✗ Reject</button>
      </td>
    </tr>`).join('') || '<tr><td colspan="6" style="text-align:center;color:var(--gray-400);padding:24px">No pending bookings</td></tr>';
}
function filterBookings(q) {
  const l = q.toLowerCase();
  renderBookings(allBookings.filter(b => b.student.toLowerCase().includes(l) || b.room.toLowerCase().includes(l)));
}
function filterBookingStatus(s) { renderBookings(s ? allBookings.filter(b=>b.status===s) : allBookings); }
async function approveBooking(id) {
  const ok = await PATCH('bookings', id, {status:'Confirmed'});
  if (ok) { showToast('Booking approved!','success'); await loadBookings(); loadStudents(); loadRooms(); loadStats(); }
}
async function rejectBooking(id) {
  const ok = await PATCH('bookings', id, {status:'Cancelled'});
  if (ok) { showToast('Booking rejected.','warning'); await loadBookings(); loadStudents(); loadRooms(); loadStats(); }
}

/* ═══ ADMIN BOOKING ══════════════════════════════════════ */
function openBookingModal(studentId) {
  openModal('bookingModal');
  populateBookingStudents();
  if (studentId) {
    setTimeout(() => {
      document.getElementById('bStudent').value = studentId;
      filterRoomsForBooking();
    }, 100);
  }
  // Set default dates
  const today = new Date().toISOString().split('T')[0];
  const end   = new Date(); end.setMonth(end.getMonth()+5);
  document.getElementById('bCheckin').value  = today;
  document.getElementById('bCheckout').value = end.toISOString().split('T')[0];
}
function populateBookingStudents() {
  const sel = document.getElementById('bStudent');
  sel.innerHTML = '<option value="">-- Select student --</option>' +
    allStudents.map(s => `<option value="${s.id}" data-name="${s.name}" data-gender="${s.gender}">${s.name} (${s.reg})</option>`).join('');
}
function filterRoomsForBooking() {
  selectedRoomForBooking = null;
  const sel    = document.getElementById('bStudent');
  const sOpt   = sel.selectedOptions[0];
  const gender = sOpt?.dataset.gender || '';
  const gFilter= document.getElementById('bGenderFilter').value || gender;
  // Find available rooms matching gender
  const available = allRooms.filter(r => {
    if (r.status !== 'Available') return false;
    if (!gFilter) return true;
    const h = allHostels.find(h => h.name === r.hostel);
    if (!h) return true;
    if (gFilter === 'Male'   && h.gender === 'Male')   return true;
    if (gFilter === 'Female' && h.gender === 'Female') return true;
    if (h.gender === 'Mixed') return true;
    return false;
  });
  const list = document.getElementById('roomPickerList');
  if (!available.length) {
    list.innerHTML = '<p style="color:var(--gray-400);font-size:.88rem;padding:16px 0">No available rooms match the criteria.</p>';
    return;
  }
  list.innerHTML = available.map(r => {
    const h = allHostels.find(x => x.name === r.hostel);
    return `<div class="room-option" id="rpick-${r.id}" onclick="selectRoomForBooking(${r.id}, '${r.number}', '${r.hostel}', this)">
      <div class="r-info">
        <h5>${r.number} — ${r.type}</h5>
        <p>${r.hostel} · Floor ${r.floor}${h?' · '+h.gender:''}</p>
      </div>
      <div class="r-price">UGX ${parseInt(r.price).toLocaleString()}</div>
    </div>`;
  }).join('');
}
function selectRoomForBooking(id, number, hostel, el) {
  document.querySelectorAll('.room-option').forEach(e => e.classList.remove('selected'));
  el.classList.add('selected');
  selectedRoomForBooking = {id, number, hostel};
}
async function createAdminBooking() {
  const sel    = document.getElementById('bStudent');
  const sOpt   = sel.selectedOptions[0];
  const sem    = document.getElementById('bSem').value;
  const cin    = document.getElementById('bCheckin').value;
  const cout   = document.getElementById('bCheckout').value;
  const status = document.getElementById('bStatus').value;
  if (!sOpt?.value)             { showToast('Please select a student','warning'); return; }
  if (!selectedRoomForBooking)  { showToast('Please select a room','warning'); return; }
  if (!cin || !cout)            { showToast('Please set check-in and check-out dates','warning'); return; }
  const student = sOpt.dataset.name;
  const { number, hostel } = selectedRoomForBooking;
  const ok = await POST('bookings',{student,room:number,hostel,sem,checkin:cin,checkout:cout,status});
  if (ok) {
    showToast(`Booking created for ${student}!`,'success');
    closeModal('bookingModal');
    selectedRoomForBooking = null;
    await loadBookings(); loadStudents(); loadRooms(); loadStats();
  }
}

/* ═══ PAYMENTS ═══════════════════════════════════════════ */
async function loadPayments() {
  allPayments = await GET('payments') || [];
  renderPayments(allPayments);
}
function renderPayments(data) {
  document.getElementById('paymentsTable').innerHTML = data.map(p => {
    const statusClass = p.status==='Confirmed'?'paid':p.status==='Failed'?'cancelled':'pending';
    let actions = '';
    if (p.status === 'Pending') {
      actions = `<button class="action-btn approve" onclick="approvePayment(${p.id})"><i class="fas fa-check"></i> Approve</button>
                 <button class="action-btn reject"  onclick="rejectPayment(${p.id})"><i class="fas fa-times"></i> Reject</button>`;
    } else if (p.status === 'Failed') {
      actions = `<button class="action-btn approve" onclick="approvePayment(${p.id})"><i class="fas fa-redo"></i> Re-approve</button>
                 <button class="action-btn delete"  onclick="confirmDelete('payments',${p.id},'Delete this payment?')"><i class="fas fa-trash"></i></button>`;
    } else {
      actions = `<button class="action-btn view" onclick="showReceipt(${p.id})"><i class="fas fa-receipt"></i> Receipt</button>
                 <button class="action-btn delete" onclick="confirmDelete('payments',${p.id},'Delete this payment?')"><i class="fas fa-trash"></i></button>`;
    }
    return `<tr>
      <td>${p.id}</td><td><strong>${p.student}</strong></td>
      <td><span style="font-family:'JetBrains Mono',monospace;font-weight:600">${parseInt(p.amount).toLocaleString()}</span></td>
      <td><span class="badge-pill available">${p.method}</span></td>
      <td><span style="font-family:'JetBrains Mono',monospace;font-size:.8rem;color:var(--gray-500)">${p.ref||'—'}</span></td>
      <td>${p.date||'—'}</td>
      <td><span class="badge-pill ${statusClass}">${p.status}</span></td>
      <td style="white-space:nowrap">${actions}</td>
    </tr>`;
  }).join('') || '<tr><td colspan="8" style="text-align:center;padding:32px;color:var(--gray-400)">No payments found</td></tr>';
}
function filterPayments(q) {
  const l = q.toLowerCase();
  renderPayments(allPayments.filter(p => p.student.toLowerCase().includes(l)||(p.ref||'').toLowerCase().includes(l)));
}
function filterPaymentStatus(s) { renderPayments(s ? allPayments.filter(p=>p.status===s) : allPayments); }
function showReceipt(id) {
  const p = allPayments.find(x=>x.id==id);
  if (!p) return;
  const win = window.open('','_blank','width=480,height=600');
  win.document.write(`<!DOCTYPE html><html><head><title>Receipt</title>
  <style>body{font-family:'Segoe UI',sans-serif;padding:32px;color:#111}h2{color:#7B1F2E}table{width:100%;border-collapse:collapse;margin-top:16px}td{padding:10px 8px;border-bottom:1px solid #eee}.label{color:#888;font-size:.85rem}.val{font-weight:600}.amt{font-size:1.4rem;color:#7B1F2E;font-weight:700}.stamp{text-align:center;margin-top:24px;color:#16A34A;font-size:1.1rem;font-weight:700;border:2px solid #16A34A;padding:8px;border-radius:8px}.footer{margin-top:24px;font-size:.78rem;color:#888;text-align:center}</style>
  </head><body>
  <h2>University of Kisubi (UNiK)</h2><p style="color:#888;margin-top:4px">Official Payment Receipt</p>
  <table>
    <tr><td class="label">Student</td><td class="val">${p.student}</td></tr>
    <tr><td class="label">Amount (UGX)</td><td class="val amt">${parseInt(p.amount).toLocaleString()}</td></tr>
    <tr><td class="label">Method</td><td class="val">${p.method}</td></tr>
    <tr><td class="label">Reference</td><td class="val">${p.ref||'—'}</td></tr>
    <tr><td class="label">Date</td><td class="val">${p.date||'—'}</td></tr>
    <tr><td class="label">Status</td><td class="val">${p.status}</td></tr>
  </table>
  <div class="stamp">✓ PAYMENT ${p.status==='Confirmed'?'VERIFIED':'PENDING'}</div>
  <div class="footer">Generated by UniK Hostel Admin Portal &nbsp;|&nbsp; ${new Date().toLocaleDateString()}</div>
  <script>window.print();<\/script></body></html>`);
}
async function approvePayment(id) {
  const ok = await PATCH('payments', id, {status:'Confirmed'});
  if (ok) { showToast('Payment verified!','success'); await loadPayments(); loadStudents(); loadStats(); }
}
async function rejectPayment(id) {
  const ok = await PATCH('payments', id, {status:'Failed'});
  if (ok) { showToast('Payment rejected.','warning'); loadPayments(); }
}
async function addPayment() {
  const sel     = document.getElementById('payStudent');
  const student = sel.options[sel.selectedIndex]?.text || '';
  const amount  = document.getElementById('payAmount').value;
  const method  = document.getElementById('payMethod').value;
  const ref     = document.getElementById('payRef').value.trim();
  const date    = document.getElementById('payDate').value;
  const status  = document.getElementById('payStatus').value;
  if (!sel.value)  { showToast('Please select a student','warning'); return; }
  if (!amount)     { showToast('Please enter an amount','warning'); return; }
  if (!date)       { showToast('Please select a payment date','warning'); return; }
  // Strip the "(reg)" part from the option text — we stored name in data-name
  const sName = sel.options[sel.selectedIndex]?.dataset.name || student;
  const ok = await POST('payments', {student:sName, amount, method, ref, date, status});
  if (ok) {
    showToast('Payment recorded!','success');
    closeModal('paymentModal');
    await loadPayments();
    if (status === 'Confirmed') loadStudents();
    loadStats();
  }
}

/* ═══ HOSTELS ════════════════════════════════════════════ */
async function loadHostels() {
  allHostels = await GET('hostels') || [];
  renderHostels(allHostels);
  const sel = document.getElementById('rHostel');
  sel.innerHTML = '<option value="">-- Select hostel --</option>' +
    allHostels.map(h=>`<option value="${h.id}" data-name="${h.name}">${h.name}</option>`).join('');
  const hf = document.getElementById('roomHostelFilter');
  hf.innerHTML = '<option value="">All Hostels</option>' + allHostels.map(h=>`<option>${h.name}</option>`).join('');
}
function renderHostels(data) {
  document.getElementById('hostelsGrid').innerHTML = data.map(h => {
    const hasImg = h.image && h.image !== '';
    return `<div class="hostel-card">
      <div class="hostel-card-img">
        ${hasImg ? `<img src="${h.image}" alt="${h.name}"/>` : ''}
        <div class="img-overlay">
          ${!hasImg ? `<i class="fas fa-building placeholder-icon"></i>` : ''}
        </div>
        <div class="hostel-img-upload">
          <button class="hostel-img-btn" onclick="triggerImageUpload('hostels',${h.id})">
            <i class="fas fa-camera"></i> ${hasImg?'Change':'Add'} Photo
          </button>
        </div>
      </div>
      <div class="hostel-card-body">
        <h3>${h.name}</h3>
        <div class="hostel-card-meta">
          <span class="badge-pill ${h.gender.toLowerCase()}">${h.gender}</span>
          <span class="badge-pill available">${h.floors} Floor${h.floors>1?'s':''}</span>
        </div>
        <p><i class="fas fa-map-marker-alt" style="color:var(--maroon);margin-right:5px"></i>${h.location||'—'}</p>
        <p style="color:var(--gray-700)"><i class="fas fa-user-tie" style="color:var(--blue-mid);margin-right:5px"></i>Warden: <strong>${h.warden||'—'}</strong></p>
        ${h.description ? `<p style="margin-top:6px;font-style:italic">${h.description}</p>` : ''}
      </div>
      <div class="hostel-card-footer">
        <div class="room-count"><strong>${h.rooms}</strong> rooms</div>
        <div style="display:flex;gap:8px">
          <button class="action-btn edit" onclick="editHostel(${h.id})"><i class="fas fa-edit"></i> Edit</button>
          <button class="action-btn delete" onclick="confirmDelete('hostels',${h.id},'Delete hostel: ${h.name}?')">Delete</button>
        </div>
      </div>
    </div>`;
  }).join('') || '<p style="padding:32px;color:var(--gray-400)">No hostels yet. Click "+ Add Hostel" to get started.</p>';
}
function editHostel(id) {
  const h = allHostels.find(x=>x.id==id);
  if (!h) return;
  document.getElementById('hostelModalTitle').textContent = 'Edit Hostel';
  document.getElementById('hEditId').value    = h.id;
  document.getElementById('hName').value      = h.name;
  document.getElementById('hGender').value    = h.gender;
  document.getElementById('hFloors').value    = h.floors;
  document.getElementById('hLocation').value  = h.location||'';
  document.getElementById('hWarden').value    = h.warden||'';
  document.getElementById('hDesc').value      = h.description||'';
  openModal('hostelModal');
}
async function saveHostel() {
  const editId = document.getElementById('hEditId').value;
  const name   = document.getElementById('hName').value.trim();
  const gender = document.getElementById('hGender').value;
  const floors = document.getElementById('hFloors').value;
  const loc    = document.getElementById('hLocation').value.trim();
  const warden = document.getElementById('hWarden').value.trim();
  const desc   = document.getElementById('hDesc').value.trim();
  if (!name) { showToast('Please enter a hostel name','warning'); return; }
  if (editId) {
    const ok = await PATCH('hostels', editId, {name,gender,warden,floors,location:loc,description:desc});
    if (ok) { showToast(`${name} updated!`,'success'); closeModal('hostelModal'); loadHostels(); }
  } else {
    const ok = await POST('hostels',{name,gender,warden,floors,rooms:0,location:loc,description:desc});
    if (ok) { showToast(`${name} added!`,'success'); closeModal('hostelModal'); loadHostels(); loadStats(); }
  }
  document.getElementById('hEditId').value = '';
  document.getElementById('hostelModalTitle').textContent = 'Add New Hostel';
}
function triggerImageUpload(module, recordId) {
  imageUploadModule   = module;
  imageUploadRecordId = recordId;
  document.getElementById('sharedImageInput').click();
}
async function handleImageFileSelected(input) {
  const file = input.files[0];
  if (!file || !imageUploadRecordId) return;
  const form = new FormData();
  form.append('image', file);
  showToast('Uploading image…', 'info');
  try {
    const res  = await fetch(`api/data.php?module=${imageUploadModule}&action=upload_image&id=${imageUploadRecordId}`, {method:'POST',body:form});
    const text = await res.text();
    let data;
    try { data = JSON.parse(text); } catch(e) { showToast('Server error: ' + text.substring(0,120), 'warning'); input.value=''; return; }
    if (data.success) {
      showToast('Photo uploaded successfully!', 'success');
      if (imageUploadModule === 'hostels') loadHostels();
      else if (imageUploadModule === 'rooms') loadRooms();
      else if (imageUploadModule === 'students') loadStudents();
    } else {
      showToast(data.error || 'Upload failed', 'warning');
    }
  } catch(e) { showToast('Network error: ' + e.message, 'warning'); }
  input.value = '';
  imageUploadModule   = null;
  imageUploadRecordId = null;
}

/* ═══ ROOMS ══════════════════════════════════════════════ */
async function loadRooms() {
  allRooms = await GET('rooms') || [];
  renderRooms(allRooms);
  const mRoom = document.getElementById('mRoom');
  mRoom.innerHTML = allRooms.map(r=>`<option>${r.number}</option>`).join('');
}
function renderRooms(data) {
  document.getElementById('roomsGrid').innerHTML = data.map(r => {
    const hasImg = r.image && r.image !== '';
    const isMale = (r.hostel||'').includes('Male') || (r.hostel||'').includes('Block A');
    return `<div class="room-card">
      <div class="room-card-header ${isMale?'maroon-bg':'blue-bg'}" style="position:relative;height:160px;overflow:hidden;">
        ${hasImg
          ? `<img src="${r.image}" alt="Room ${r.number}" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;"/><div style="position:absolute;inset:0;background:rgba(0,0,0,.18)"></div>`
          : `<i class="fas fa-door-open" style="color:var(--gray-300);font-size:2.5rem;z-index:1"></i>`}
        <div class="room-status" style="position:absolute;top:10px;right:10px;z-index:2">
          <span class="badge-pill ${r.status==='Available'?'available':'occupied'}">${r.status}</span>
        </div>
        <div style="position:absolute;bottom:8px;left:8px;z-index:2">
          <button class="hostel-img-btn" style="font-size:.75rem;padding:4px 10px" onclick="triggerImageUpload('rooms',${r.id})">
            <i class="fas fa-camera"></i> ${hasImg?'Change':'Add'} Photo
          </button>
        </div>
      </div>
      <div class="room-card-body">
        <h4>${r.number}</h4>
        <p>${r.hostel} &middot; Floor ${r.floor} &middot; ${r.type}</p>
        <div style="display:flex;align-items:center;justify-content:space-between">
          <div class="room-price">UGX ${parseInt(r.price).toLocaleString()}</div>
          <button class="action-btn delete" style="font-size:.75rem" onclick="confirmDelete('rooms',${r.id},'Remove room ${r.number}?')">Remove</button>
        </div>
      </div>
    </div>`;
  }).join('');
}
function applyRoomFilters() {
  const hostel = document.getElementById('roomHostelFilter').value;
  const status = document.getElementById('roomStatusFilter').value;
  let data = allRooms;
  if (hostel) data = data.filter(r=>r.hostel===hostel);
  if (status) data = data.filter(r=>r.status===status);
  renderRooms(data);
}
async function addRoom() {
  const sel      = document.getElementById('rHostel');
  const hostelId = sel.value;
  const hostelName = sel.selectedOptions[0]?.dataset.name || '';
  const number   = document.getElementById('rNumber').value.trim();
  const type     = document.getElementById('rType').value;
  const floor    = document.getElementById('rFloor').value;
  const price    = document.getElementById('rPrice').value;
  const status   = document.getElementById('rStatus').value;
  if (!number || !hostelId) { showToast('Select a hostel and enter room number','warning'); return; }
  const ok = await POST('rooms',{hostel_id:hostelId,hostel:hostelName,number,type,floor,price,status});
  if (ok) { showToast(`Room ${number} added!`,'success'); closeModal('roomModal'); loadRooms(); loadHostels(); loadStats(); }
}

/* ═══ STUDENTS ═══════════════════════════════════════════ */
async function loadStudents() {
  allStudents = await GET('students') || [];
  renderStudents(allStudents);
  // Populate room selector in student modal
  const rSel = document.getElementById('sRoom');
  rSel.innerHTML = '<option value="—">— No room yet —</option>' +
    allRooms.filter(r=>r.status==='Available').map(r=>`<option value="${r.number}">${r.number} (${r.hostel})</option>`).join('');
}
function renderStudents(data) {
  document.getElementById('studentsTable').innerHTML = data.map(s => {
    const hasPhoto = s.photo && s.photo !== '';
    const photoHtml = hasPhoto
      ? `<img src="${s.photo}" alt="${s.name}" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--gray-200);"/>`
      : `<div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--maroon),var(--blue-mid));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;color:#fff;">${s.name.split(' ').map(w=>w[0]).join('').substring(0,2).toUpperCase()}</div>`;
    return `<tr>
      <td>
        <div style="display:flex;align-items:center;gap:6px;flex-direction:column">
          ${photoHtml}
          <button onclick="triggerImageUpload('students',${s.id})" style="background:none;border:none;cursor:pointer;color:var(--gray-400);font-size:.65rem;padding:0" title="Upload photo"><i class="fas fa-camera"></i></button>
        </div>
      </td>
      <td><span style="font-family:'JetBrains Mono',monospace;font-size:.8rem">${s.reg}</span></td>
      <td><strong>${s.name}</strong></td>
      <td><span class="badge-pill ${s.gender.toLowerCase()}">${s.gender}</span></td>
      <td>${s.dept}</td><td>Year ${s.year}</td>
      <td><span style="font-family:'JetBrains Mono',monospace;font-size:.82rem;color:var(--blue-mid)">${s.room}</span></td>
      <td><span class="badge-pill ${s.payment==='Paid'?'paid':'unpaid'}">${s.payment}</span></td>
      <td>
        <button class="action-btn edit"   onclick="editStudent(${s.id})"><i class="fas fa-edit"></i> Edit</button>
        <button class="action-btn book"   onclick="openBookingModal(${s.id})"><i class="fas fa-door-open"></i> Book Room</button>
        <button class="action-btn demand" onclick="quickDemand('${s.name}')">Note</button>
        <button class="action-btn delete" onclick="confirmDelete('students',${s.id},'Delete student: ${s.name}?')">Delete</button>
      </td>
    </tr>`;
  }).join('') || '<tr><td colspan="9" style="text-align:center;padding:32px;color:var(--gray-400)">No students found</td></tr>';
}
function filterStudents(q) {
  const l = q.toLowerCase();
  renderStudents(allStudents.filter(s=>s.name.toLowerCase().includes(l)||s.reg.toLowerCase().includes(l)));
}
function filterStudentPayment(p) { renderStudents(p?allStudents.filter(s=>s.payment===p):allStudents); }
function editStudent(id) {
  const s = allStudents.find(x=>x.id==id);
  if (!s) return;
  document.getElementById('studentModalTitle').textContent = 'Edit Student';
  document.getElementById('sEditId').value   = s.id;
  document.getElementById('sReg').value      = s.reg;
  document.getElementById('sName').value     = s.name;
  document.getElementById('sGender').value   = s.gender;
  document.getElementById('sYear').value     = s.year;
  document.getElementById('sDept').value     = s.dept;
  document.getElementById('sPayment').value  = s.payment;
  // Populate room list including current room
  const rSel = document.getElementById('sRoom');
  const availableRooms = allRooms.filter(r=>r.status==='Available'||r.number===s.room);
  rSel.innerHTML = '<option value="—">— No room yet —</option>' +
    availableRooms.map(r=>`<option value="${r.number}">${r.number} (${r.hostel})</option>`).join('');
  rSel.value = s.room || '—';
  openModal('studentModal');
}
async function saveStudent() {
  const editId  = document.getElementById('sEditId').value;
  const reg     = document.getElementById('sReg').value.trim();
  const name    = document.getElementById('sName').value.trim();
  const gender  = document.getElementById('sGender').value;
  const year    = document.getElementById('sYear').value;
  const dept    = document.getElementById('sDept').value.trim();
  const payment = document.getElementById('sPayment').value;
  const room    = document.getElementById('sRoom').value || '—';
  if (!reg || !name || !dept) { showToast('Please fill in all required fields','warning'); return; }
  if (editId) {
    const ok = await PATCH('students', editId, {reg,name,gender,year,dept,payment,room});
    if (ok) { showToast(`${name} updated!`,'success'); closeModal('studentModal'); loadStudents(); loadStats(); }
  } else {
    const ok = await POST('students',{reg,name,gender,year,dept,payment,room});
    if (ok) { showToast(`${name} added!`,'success'); closeModal('studentModal'); loadStudents(); loadStats(); }
  }
  document.getElementById('sEditId').value = '';
  document.getElementById('studentModalTitle').textContent = 'Add New Student';
}

/* ═══ MAINTENANCE ════════════════════════════════════════ */
async function loadMaintenance() {
  const data = await GET('maintenance') || [];
  renderMaintenance(data);
}
function renderMaintenance(data) {
  const colors = {Low:'available',Medium:'pending',High:'unpaid',Urgent:'cancelled'};
  document.getElementById('maintTable').innerHTML = data.map(m => `
    <tr>
      <td><span style="font-family:'JetBrains Mono',monospace">${m.room}</span></td>
      <td>${m.issue}</td>
      <td><span class="badge-pill ${colors[m.priority]||'pending'}">${m.priority}</span></td>
      <td>${m.reporter}</td><td>${m.assignee}</td>
      <td><span class="badge-pill ${m.status==='Resolved'?'paid':m.status==='In Progress'?'pending':'unpaid'}">${m.status}</span></td>
      <td>${m.date}</td>
      <td>
        <button class="action-btn approve" onclick="resolveMaint(${m.id})">Resolve</button>
        <button class="action-btn delete" onclick="confirmDelete('maintenance',${m.id},'Delete this issue?')">Delete</button>
      </td>
    </tr>`).join('');
}
async function addMaintenance() {
  const room     = document.getElementById('mRoom').value;
  const issue    = document.getElementById('mType').value.trim();
  const priority = document.getElementById('mPriority').value;
  const assignee = document.getElementById('mAssign').value.trim();
  const desc     = document.getElementById('mDesc').value;
  if (!issue) { showToast('Please enter issue type','warning'); return; }
  const today = new Date().toISOString().split('T')[0];
  const ok = await POST('maintenance',{room,issue,priority,reporter:currentAdmin.name,assignee,status:'Open',description:desc,date:today});
  if (ok) { showToast(`Issue logged for ${room}`,'success'); closeModal('maintModal'); loadMaintenance(); document.getElementById('mType').value=''; document.getElementById('mDesc').value=''; }
}
async function resolveMaint(id) {
  const ok = await PATCH('maintenance', id, {status:'Resolved'});
  if (ok) { showToast('Issue marked resolved!','success'); loadMaintenance(); }
}

/* ═══ DEMAND NOTES ═══════════════════════════════════════ */
async function loadDemandNotes() {
  const data = await GET('demand_notes') || [];
  renderDemandTable(data);
}
function populateDemandStudents() {
  const sel = document.getElementById('demandStudent');
  sel.innerHTML = '<option value="">-- Choose student --</option>' +
    allStudents.map(s=>`<option value="${s.id}" data-name="${s.name}">${s.name} (${s.reg})</option>`).join('');
}
function setDefaultDemandDue() {
  const d = new Date(); d.setDate(d.getDate()+14);
  document.getElementById('demandDue').value = d.toISOString().split('T')[0];
}
function updateDemandPreview() {
  const sel  = document.getElementById('demandStudent');
  const sid  = sel.value;
  const year = document.getElementById('demandYear').value;
  const sem  = document.getElementById('demandSem').value;
  const due  = document.getElementById('demandDue').value;
  if (!sid) return;
  const s = allStudents.find(x=>x.id==sid);
  if (!s) return;
  const room   = allRooms.find(r=>r.number===s.room);
  const amount = room ? room.price : 600000;
  const today  = new Date().toLocaleDateString('en-UG');
  document.getElementById('demandPreview').innerHTML = `
    <div class="demand-preview">
      <div class="header">
        <div class="uni-name">University of Kisubi (UNiK)<small>P.O. Box 193, Entebbe — Uganda</small></div>
        <div class="stamp">Ref: DN-PREVIEW<br/>Date: ${today}<br/><span style="color:var(--maroon);font-weight:700">DEMAND NOTE</span></div>
      </div>
      <h4>Hostel Accommodation Fee Demand Note</h4>
      <table>
        <thead><tr><th>Description</th><th>Details</th></tr></thead>
        <tbody>
          <tr><td>Student Name</td><td><strong>${s.name}</strong></td></tr>
          <tr><td>Registration No.</td><td>${s.reg}</td></tr>
          <tr><td>Academic Year</td><td>${year}</td></tr>
          <tr><td>Period</td><td>${sem}</td></tr>
          <tr><td>Allocated Room</td><td>${s.room}</td></tr>
          <tr><td style="color:var(--maroon);font-weight:600">Amount Due (UGX)</td>
              <td style="font-family:'JetBrains Mono',monospace;font-weight:700;color:var(--maroon)">${parseInt(amount).toLocaleString()}</td></tr>
          <tr><td>Payment Due Date</td><td><strong style="color:#DC2626">${due||'TBD'}</strong></td></tr>
        </tbody>
      </table>
      <div class="footer-note">Payment should be made to <strong>UniK Hostel Account</strong> via Mobile Money or Bank Transfer. Quote your registration number as reference.</div>
    </div>`;
}
async function sendDemandNote() {
  const sel  = document.getElementById('demandStudent');
  const sid  = sel.value;
  const year = document.getElementById('demandYear').value;
  const sem  = document.getElementById('demandSem').value;
  const due  = document.getElementById('demandDue').value;
  if (!sid) { showToast('Please select a student','warning'); return; }
  const s      = allStudents.find(x=>x.id==sid);
  const room   = allRooms.find(r=>r.number===s.room);
  const amount = room ? room.price : 600000;
  const notes  = await GET('demand_notes') || [];
  const ref    = 'DN-' + String(notes.length + 1).padStart(3,'0');
  const today  = new Date().toISOString().split('T')[0];
  const ok = await POST('demand_notes',{ref,student:s.name,amount,sem,due_date:due,sent_on:today,status:'Sent'});
  if (ok) { showToast(`Demand note ${ref} sent to ${s.name}!`,'success'); loadDemandNotes(); }
}
function quickDemand(name) {
  navTo('demand', null);
  populateDemandStudents();
  setTimeout(() => {
    const s = allStudents.find(x=>x.name===name);
    if (s) { document.getElementById('demandStudent').value = s.id; updateDemandPreview(); }
  }, 100);
}
function renderDemandTable(data) {
  document.getElementById('demandTable').innerHTML = (data||[]).map(d => `
    <tr>
      <td><span style="font-family:'JetBrains Mono',monospace;color:var(--blue-mid)">${d.ref}</span></td>
      <td><strong>${d.student}</strong></td>
      <td><span style="font-family:'JetBrains Mono',monospace;font-weight:600">${parseInt(d.amount).toLocaleString()}</span></td>
      <td>${d.sem}</td>
      <td><strong style="color:#DC2626">${d.due_date}</strong></td>
      <td>${d.sent_on}</td>
      <td><span class="badge-pill ${d.status==='Paid'?'paid':'sent'}">${d.status}</span></td>
    </tr>`).join('');
}

/* ═══ CONFIRM DELETE ═════════════════════════════════════ */
function confirmDelete(module, id, msg) {
  document.getElementById('confirmMsg').textContent = msg || 'This action cannot be undone.';
  document.getElementById('confirmBtn').onclick = async () => {
    closeModal('confirmModal');
    const ok = await DEL(module, id);
    if (ok) {
      showToast('Deleted successfully.','warning');
      if (module==='bookings')    { loadBookings();    loadRooms();    loadStudents(); loadStats(); }
      if (module==='payments')      loadPayments();
      if (module==='hostels')     { loadHostels();     loadStats(); }
      if (module==='rooms')       { loadRooms();       loadHostels(); loadStats(); }
      if (module==='students')    { loadStudents();    loadRooms();   loadStats(); }
      if (module==='maintenance')   loadMaintenance();
    }
  };
  openModal('confirmModal');
}

/* ═══ CHART ══════════════════════════════════════════════ */
function renderChart() {
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  const values = [2,1,3,2,4,2,1,8,6,3,2,1];
  const max    = Math.max(...values);
  const colors = ['var(--maroon)','var(--blue-mid)','var(--yellow-dark)','var(--maroon-light)','var(--blue-light)','var(--maroon)','var(--blue-mid)','var(--yellow-dark)','var(--maroon-light)','var(--blue-light)','var(--maroon)','var(--blue-mid)'];
  document.getElementById('monthlyChart').innerHTML = values.map((v,i)=>`
    <div class="chart-bar" style="height:${(v/max)*100}%;background:${colors[i]}">
      <div class="bar-tip">${months[i]}: ${v} booking${v!==1?'s':''}</div>
    </div>`).join('');
  document.getElementById('chartLabels').innerHTML = months.map(m=>`<span>${m}</span>`).join('');
}

/* ═══ ACTIVITY FEED ══════════════════════════════════════ */
function renderActivityFeed() {
  const feed = [
    {icon:'fa-check-circle',color:'#16A34A',text:'System connected to database',time:'Just now'},
    {icon:'fa-camera',color:'var(--blue-mid)',text:'Hostel photo upload enabled',time:'System'},
    {icon:'fa-user-plus',color:'var(--maroon)',text:'Student CRUD management active',time:'System'},
    {icon:'fa-calendar-check',color:'var(--yellow-dark)',text:'Admin booking tool ready',time:'System'},
  ];
  document.getElementById('activityFeed').innerHTML = feed.map(f=>`
    <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 20px;border-bottom:1px solid var(--gray-100)">
      <div style="width:30px;height:30px;border-radius:50%;background:rgba(0,0,0,.06);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px">
        <i class="fas ${f.icon}" style="font-size:.75rem;color:${f.color}"></i>
      </div>
      <div>
        <div style="font-size:.85rem;color:var(--gray-700)">${f.text}</div>
        <div style="font-size:.75rem;color:var(--gray-400);margin-top:2px">${f.time}</div>
      </div>
    </div>`).join('');
}

/* ═══ MODAL HELPERS ══════════════════════════════════════ */
function openModal(id) {
  document.getElementById(id).classList.add('open');
  // Reset student modal on open if new
  if (id==='studentModal' && !document.getElementById('sEditId').value) {
    document.getElementById('studentModalTitle').textContent='Add New Student';
    ['sReg','sName','sDept'].forEach(f=>document.getElementById(f).value='');
    document.getElementById('sYear').value='1';
    document.getElementById('sGender').value='Male';
    document.getElementById('sPayment').value='Unpaid';
    document.getElementById('sRoom').value='—';
  }
  if (id==='hostelModal' && !document.getElementById('hEditId').value) {
    document.getElementById('hostelModalTitle').textContent='Add New Hostel';
    ['hName','hLocation','hDesc'].forEach(f=>document.getElementById(f).value='');
    document.getElementById('hWarden').value='';
    document.getElementById('hFloors').value='2';
    document.getElementById('hGender').value='Male';
  }
  if (id==='paymentModal') {
    const pSel = document.getElementById('payStudent');
    pSel.innerHTML = '<option value="">-- Select student --</option>' +
      allStudents.map(s=>`<option value="${s.id}" data-name="${s.name}">${s.name} (${s.reg})</option>`).join('');
    document.getElementById('payDate').value = new Date().toISOString().split('T')[0];
    document.getElementById('payAmount').value = '';
    document.getElementById('payRef').value = '';
    document.getElementById('payStatus').value = 'Confirmed';
  }
  if (id==='bookingModal') {
    populateBookingStudents();
    filterRoomsForBooking();
    selectedRoomForBooking = null;
    const today = new Date().toISOString().split('T')[0];
    const end   = new Date(); end.setMonth(end.getMonth()+5);
    document.getElementById('bCheckin').value  = today;
    document.getElementById('bCheckout').value = end.toISOString().split('T')[0];
  }
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}
document.addEventListener('click', e => { if(e.target.classList.contains('modal-overlay')) closeModal(e.target.id); });

/* ═══ TOAST ══════════════════════════════════════════════ */
let toastTimer;
function showToast(msg, type='success') {
  const t = document.getElementById('toast');
  const icons = {success:'fa-check-circle',warning:'fa-exclamation-triangle',info:'fa-info-circle'};
  document.getElementById('toastIcon').className = 'fas ' + (icons[type]||icons.success);
  document.getElementById('toastMsg').textContent = msg;
  t.className = `toast ${type} show`;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(()=>t.classList.remove('show'), 3500);
}
</script>
</body>
</html>
