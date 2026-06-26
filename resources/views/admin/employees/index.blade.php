@extends('layouts.admin')

@section('title', 'Nhân viên | Apple Admin')
@section('page-title', 'Nhân viên')

@section('content')
<style>
    .employee-page {
        max-width: 1240px;
        margin: 0 auto;
        font-size: 13px;
        color: #172b4d;
    }

    .employee-title {
        font-size: 22px;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
    }

    .employee-subtitle {
        margin-top: 4px;
        color: #64748b;
        font-size: 13px;
    }

    .employee-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }

    .employee-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .kiot-btn {
        height: 32px;
        padding: 0 13px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #0f172a;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
        line-height: 1;
        transition: .15s;
    }

    .kiot-btn:hover {
        background: #f8fafc;
    }

    .kiot-btn-primary {
        background: #0078ff;
        border-color: #0078ff;
        color: #fff;
    }

    .kiot-btn-primary:hover {
        background: #0067dc;
        color: #fff;
    }

    .kiot-btn-danger {
        background: #fff;
        border-color: #fecaca;
        color: #dc2626;
    }

    .kiot-btn-danger:hover {
        background: #fef2f2;
    }

    .kiot-icon-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        background: #fff;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #334155;
    }

    .employee-layout {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        gap: 12px;
        align-items: start;
    }

    .employee-filter {
        background: #fff;
        border: 1px solid #dbe3ef;
        border-radius: 8px;
        padding: 12px;
        min-height: 520px;
    }

    .filter-group {
        margin-bottom: 16px;
    }

    .filter-title {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .filter-input,
    .filter-select {
        width: 100%;
        height: 32px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 0 10px;
        font-size: 13px;
        outline: none;
        background: #fff;
    }

    .filter-input:focus,
    .filter-select:focus,
    .kiot-input:focus {
        border-color: #0078ff;
        box-shadow: 0 0 0 2px rgba(0, 120, 255, .12);
    }

    .filter-chip-row {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .filter-chip {
        height: 28px;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 0 10px;
        background: #fff;
        color: #334155;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
    }

    .filter-chip.active {
        background: #0078ff;
        border-color: #0078ff;
        color: #fff;
    }

    .employee-main {
        min-width: 0;
    }

    .employee-search-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .employee-search {
        flex: 1;
        height: 32px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        display: flex;
        align-items: center;
        padding: 0 10px;
        gap: 8px;
    }

    .employee-search input {
        border: 0;
        outline: 0;
        width: 100%;
        font-size: 13px;
    }

    .employee-total {
        color: #64748b;
        white-space: nowrap;
        font-size: 13px;
    }

    .employee-table-wrap {
        background: #fff;
        border: 1px solid #cfe0f5;
        border-radius: 8px;
        overflow: hidden;
        min-height: 520px;
    }

    .employee-table-scroll {
        overflow-x: auto;
    }

    .employee-table {
        width: 100%;
        min-width: 980px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .employee-table th {
        height: 38px;
        padding: 0 10px;
        background: var(--app-primary-soft);
        border-bottom: 1px solid #bdd7f5;
        color: #0f172a;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .employee-table td {
        height: 42px;
        padding: 0 10px;
        border-bottom: 1px solid #e5eaf0;
        color: #0f172a;
        vertical-align: middle;
        white-space: nowrap;
    }

    .employee-row {
        cursor: pointer;
    }

    .employee-row:hover {
        background: #f8fbff;
    }

    .employee-row.active {
        background: #eef7ff;
        outline: 2px solid #0078ff;
        outline-offset: -2px;
    }

    .avatar-dot {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #e8f1ff;
        color: #0078ff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-right: 8px;
        flex-shrink: 0;
    }

    .avatar-dot img,
    .detail-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-dot,
    .detail-avatar {
        overflow: hidden;
    }

    .employee-name-cell {
        display: flex;
        align-items: center;
        min-width: 220px;
    }

    .employee-name-main {
        font-weight: 700;
    }

    .employee-name-sub {
        color: #64748b;
        font-size: 12px;
        margin-top: 2px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        height: 22px;
        border-radius: 999px;
        padding: 0 9px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-active {
        color: #15803d;
        background: #dcfce7;
    }

    .status-inactive {
        color: #b91c1c;
        background: #fee2e2;
    }

    .employee-detail-row td {
        padding: 0;
        height: auto;
        white-space: normal;
        background: #fff;
        border-bottom: 2px solid #0078ff;
    }

    .employee-detail {
        border: 2px solid #0078ff;
        border-top: 0;
        padding: 12px 16px;
    }

    .detail-tabs {
        display: flex;
        gap: 28px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 14px;
    }

    .detail-tab {
        padding: 8px 0;
        font-weight: 700;
        color: #334155;
        border: 0;
        background: transparent;
        cursor: pointer;
        font-size: 13px;
    }

    .detail-tab.active {
        color: #0078ff;
        border-bottom: 2px solid #0078ff;
    }

    .employee-detail-pane {
        display: none;
    }

    .employee-detail-pane.active {
        display: block;
    }

    .kiot-detail-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin-top: 12px;
    }

    .kiot-detail-table th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
        padding: 9px 10px;
        border-bottom: 1px solid #dbe3ef;
        text-align: left;
    }

    .kiot-detail-table td {
        padding: 10px;
        border-bottom: 1px solid #e5eaf0;
        color: #475569;
        height: auto;
        white-space: normal;
    }

    .kiot-empty-line {
        text-align: center;
        color: #64748b;
        padding: 16px 0;
    }

    .kiot-info-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 13px 14px;
        margin-bottom: 12px;
        background: #fff;
    }

    .kiot-info-card-title {
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .kiot-info-card-sub {
        color: #64748b;
        font-size: 12px;
        line-height: 1.5;
    }

    .detail-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
    }

    .detail-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: #e8f1ff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0078ff;
        font-size: 28px;
        font-weight: 800;
    }

    .detail-name {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }

    .detail-code {
        color: #475569;
        margin-left: 6px;
        font-size: 13px;
        font-weight: 600;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px 24px;
        margin-bottom: 18px;
    }

    .detail-label {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .detail-value {
        color: #0f172a;
        font-weight: 700;
        word-break: break-word;
    }

    .detail-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }

    .detail-actions-left,
    .detail-actions-right {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pagination-row {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 0;
        color: #64748b;
    }

    .empty-box {
        padding: 46px 20px;
        text-align: center;
        color: #64748b;
    }

    .empty-icon {
        font-size: 34px;
        margin-bottom: 8px;
    }

    .kiot-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(15, 23, 42, .58);
        padding: 24px;
    }

    .kiot-modal-backdrop.show {
        display: flex;
    }

    .employee-modal {
        width: min(1180px, 96vw);
        height: min(92vh, 860px);
        max-height: 92vh;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .25);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .employee-modal > form {
        height: 100%;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    .employee-modal-small {
        width: min(460px, 94vw);
    }

    .modal-header {
        height: 72px;
        padding: 0 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-title {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
    }

    .modal-subtitle {
        margin-top: 3px;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .modal-close {
        border: 0;
        background: transparent;
        font-size: 26px;
        color: #334155;
        cursor: pointer;
        line-height: 1;
    }

    .modal-tabs {
        display: flex;
        gap: 34px;
        padding: 0 24px;
        height: 44px;
        align-items: end;
        border-bottom: 1px solid #e2e8f0;
    }

    .modal-tab {
        padding-bottom: 11px;
        color: #64748b;
        font-weight: 700;
        font-size: 15px;
    }

    .modal-tab.active {
        color: #0078ff;
        border-bottom: 2px solid #0078ff;
    }

    .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        background: #f1f5f9;
        overflow-y: auto;
        padding: 20px 24px 24px;
    }

    .modal-card {
        background: #fff;
        border-radius: 10px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .modal-card-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 20px;
    }

    .form-grid-main {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 230px;
        gap: 28px;
        align-items: start;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 24px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 14px 24px;
    }

    .form-full {
        grid-column: 1 / -1;
    }

    .kiot-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 7px;
    }

    .kiot-input {
        width: 100%;
        height: 34px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        padding: 0 11px;
        font-size: 13px;
        background: #fff;
        outline: none;
        color: #0f172a;
    }

    textarea.kiot-input {
        height: auto;
        min-height: 70px;
        padding-top: 9px;
        resize: vertical;
    }

    .gender-row {
        display: flex;
        align-items: center;
        gap: 22px;
        height: 34px;
    }

    .gender-row label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 14px;
        cursor: pointer;
    }

    .image-circle {
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 10px;
        color: #64748b;
        margin: 0 auto;
    }

    .image-circle button {
        height: 34px;
        padding: 0 18px;
        border-radius: 7px;
        border: 1px solid #cbd5e1;
        background: #fff;
        font-weight: 700;
        cursor: pointer;
    }

    .modal-footer {
        flex-shrink: 0;
        background: #fff;
        border-top: 1px solid #e2e8f0;
        min-height: 64px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 12px 24px;
    }

    .modal-footer .kiot-btn {
        min-width: 84px;
        height: 38px;
    }

    .delete-body {
        padding: 26px;
    }

    .delete-title {
        font-size: 18px;
        font-weight: 800;
        color: #dc2626;
        margin-bottom: 12px;
    }

    .delete-text {
        color: #475569;
        line-height: 1.6;
    }

    .toast-message {
        position: fixed;
        right: 18px;
        bottom: 20px;
        z-index: 10000;
        padding: 12px 16px;
        border-radius: 8px;
        color: #fff;
        font-weight: 700;
        display: none;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .18);
    }

    .toast-message.show {
        display: block;
    }

    .toast-success {
        background: #16a34a;
    }

    .toast-error {
        background: #dc2626;
    }


    .employee-stop-dialog {
        width: min(460px, 94vw);
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 18px 55px rgba(15, 23, 42, .32);
        overflow: hidden;
    }

    .employee-stop-header {
        padding: 18px 22px 10px;
        display: flex;
        justify-content: space-between;
        gap: 14px;
        align-items: flex-start;
    }

    .employee-stop-title {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .employee-stop-close {
        border: 0;
        background: transparent;
        color: #64748b;
        font-size: 20px;
        cursor: pointer;
        line-height: 1;
    }

    .employee-stop-body {
        padding: 0 22px 18px;
        color: #334155;
        font-size: 13px;
        line-height: 1.65;
    }

    .employee-stop-body p {
        margin: 0 0 10px;
    }

    .employee-stop-body strong {
        color: #0f172a;
    }

    .employee-stop-footer {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 13px 22px;
        border-top: 1px solid #e2e8f0;
        background: #fff;
    }

    .employee-stop-cancel,
    .employee-stop-confirm {
        height: 32px;
        padding: 0 15px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .employee-stop-cancel {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
    }

    .employee-stop-confirm {
        border: 1px solid #0078ff;
        background: #0078ff;
        color: #fff;
    }

    .employee-stop-confirm:disabled {
        opacity: .7;
        cursor: not-allowed;
    }

    @media (max-width: 900px) {
        .employee-layout {
            grid-template-columns: 1fr;
        }

        .employee-filter {
            min-height: auto;
        }

        .form-grid-main,
        .form-grid,
        .form-grid-3,
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .image-circle {
            width: 150px;
            height: 150px;
        }
    }

/* ===== KHỞI FIX: FONT VIỆT + FORM CHỮ NHÂN VIÊN ===== */
.employee-page,
.employee-page * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.employee-page {
    width: 100%;
    max-width: none;
    font-size: 14px;
}

.employee-title {
    font-size: 24px;
    line-height: 1.25;
    font-weight: 800;
}

.employee-subtitle {
    font-size: 14px;
}

.employee-filter .filter-title {
    font-size: 14px;
    font-weight: 800;
}

.employee-page input,
.employee-page select,
.employee-page textarea,
.employee-page button,
.employee-page .kiot-btn {
    font-size: 14px;
}

.employee-page .filter-input,
.employee-page .filter-select,
.employee-page .employee-search,
.employee-page .kiot-btn,
.employee-page .kiot-icon-btn {
    min-height: 36px;
}

.employee-table {
    min-width: 1120px;
    font-size: 14px;
}

.employee-table th {
    height: 42px;
    padding: 8px 12px;
    font-size: 14px;
    font-weight: 800;
    white-space: nowrap;
}

.employee-table td {
    height: 46px;
    padding: 8px 12px;
    font-size: 14px;
    white-space: nowrap;
}

.employee-table th:nth-child(1),
.employee-table td:nth-child(1) {
    width: 46px;
    text-align: center;
}

.employee-table th:nth-child(2),
.employee-table td:nth-child(2) {
    width: 46px;
    text-align: center;
}

.employee-table th:nth-child(3),
.employee-table td:nth-child(3) {
    width: 160px;
}

.employee-table th:nth-child(4),
.employee-table td:nth-child(4) {
    width: 280px;
}

.employee-table th:nth-child(5),
.employee-table td:nth-child(5) {
    width: 145px;
}

.employee-table th:nth-child(6),
.employee-table td:nth-child(6) {
    width: 220px;
}

.employee-table th:nth-child(7),
.employee-table td:nth-child(7),
.employee-table th:nth-child(8),
.employee-table td:nth-child(8),
.employee-table th:nth-child(9),
.employee-table td:nth-child(9) {
    width: 145px;
}

.employee-name-main {
    font-size: 15px;
    font-weight: 800;
}

.employee-name-sub {
    font-size: 13px;
}

.employee-detail,
.employee-detail * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.detail-tab {
    font-size: 14px;
    font-weight: 800;
}

.detail-name {
    font-size: 20px;
    line-height: 1.25;
}

.detail-label {
    font-size: 13px;
    font-weight: 700;
}

.detail-value {
    font-size: 14px;
}

.employee-modal,
.employee-modal * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.modal-title {
    font-size: 20px;
    font-weight: 800;
}

.modal-card-title {
    font-size: 18px;
    font-weight: 800;
}

.kiot-label {
    font-size: 14px;
    font-weight: 800;
}

.employee-modal input,
.employee-modal select,
.employee-modal textarea,
.employee-modal .kiot-input {
    min-height: 36px;
    font-size: 14px;
}

.employee-modal .modal-footer .kiot-btn {
    min-height: 36px;
    font-size: 14px;
    font-weight: 800;
}



/* ===== KHỞI FINAL FIX: GIẢM CHỮ NHÂN VIÊN GIỐNG KIOT ===== */
.employee-page,
.employee-page * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
}

.employee-page {
    max-width: none !important;
    font-size: 13px !important;
}

.employee-title {
    font-size: 20px !important;
    line-height: 1.25 !important;
    font-weight: 800 !important;
}

.employee-subtitle,
.employee-total,
.employee-search input {
    font-size: 13px !important;
}

.employee-filter {
    width: 220px !important;
    padding: 10px !important;
}

.employee-filter .filter-title,
.employee-page .filter-title {
    font-size: 13px !important;
    font-weight: 700 !important;
}

.employee-page input,
.employee-page select,
.employee-page textarea,
.employee-page button,
.employee-page .kiot-btn,
.employee-page .filter-input,
.employee-page .filter-select {
    font-size: 13px !important;
}

.employee-page .filter-input,
.employee-page .filter-select,
.employee-page .employee-search,
.employee-page .kiot-input {
    height: 32px !important;
}

.employee-table {
    font-size: 13px !important;
    min-width: 980px !important;
}

.employee-table th {
    height: 36px !important;
    padding: 0 9px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
}

.employee-table td {
    height: 40px !important;
    padding: 0 9px !important;
    font-size: 13px !important;
}

.employee-name-main,
.detail-value,
.code-col {
    font-size: 13px !important;
    font-weight: 700 !important;
}

.employee-name-sub,
.detail-label,
.employee-stop-body,
.kiot-info-card-sub {
    font-size: 12px !important;
}

.detail-name {
    font-size: 15px !important;
    font-weight: 800 !important;
}

.detail-avatar {
    width: 62px !important;
    height: 62px !important;
    font-size: 24px !important;
}

.detail-grid {
    gap: 10px 20px !important;
}

.status-badge,
.filter-chip {
    font-size: 12px !important;
    height: 22px !important;
}

.modal-title {
    font-size: 18px !important;
}

.modal-tab {
    font-size: 13px !important;
}

.modal-card-title {
    font-size: 16px !important;
}

.kiot-label,
.gender-row label {
    font-size: 13px !important;
}

.image-circle {
    width: 170px !important;
    height: 170px !important;
}

</style>

<div class="employee-page">
    <div class="employee-toolbar">
        <div>
            <h1 class="employee-title">Nhân viên</h1>
            <div class="employee-subtitle">
                Quản lý danh sách nhân viên, chức vụ, phòng ban, tài khoản đăng nhập và trạng thái làm việc.
            </div>
        </div>

        <div class="employee-actions">
            <button type="button" class="kiot-btn kiot-btn-primary" onclick="openEmployeeCreateModal()">
                + Nhân viên
            </button>
            <form id="employeeImportForm" action="{{ route('admin.employees.import') }}"
      method="POST" enctype="multipart/form-data" style="display:inline;">
    @csrf
    <input id="employeeImportInput" type="file" name="import_file"
           accept=".csv,.txt" style="display:none;">
    <button type="button" class="kiot-btn"
            onclick="document.getElementById('employeeImportInput').click()">
        📥 Import file
    </button>
</form>

<a href="{{ route('admin.employees.export') }}" class="kiot-btn">
    📤 Xuất file
</a>
           
        </div>
    </div>

    @if (session('success'))
        <div style="background:#ecfdf5;border:1px solid #bbf7d0;color:#15803d;padding:10px 12px;border-radius:8px;margin-bottom:10px;font-weight:700;">
            {{ session('success') }}
        </div>
    @endif

    <div class="employee-layout">
        <aside class="employee-filter">
            <div class="filter-group">
               <div class="filter-title">
    Nhóm nhân viên
    <a href="javascript:void(0)"
       style="float:right;color:#0078ff;text-decoration:none;font-weight:600;"
       onclick="openEmployeeGroupModal()">
        Tạo mới
    </a>
</div>
                <select class="filter-select">
                    <option>Tất cả các nhóm</option>
                </select>
            </div>

            <div class="filter-group">
                <div class="filter-title">Trạng thái</div>
                <div class="filter-chip-row">
                    <button class="filter-chip active" type="button">Tất cả</button>
                    <button class="filter-chip" type="button">Đang làm</button>
                    <button class="filter-chip" type="button">Đã nghỉ</button>
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-title">Chức vụ</div>
               <select class="filter-select">
    <option value="">Chọn chức vụ</option>
    <option value="Quản lý">Quản lý</option>
    <option value="Nhân viên bán hàng">Nhân viên bán hàng</option>
    <option value="Nhân viên kho">Nhân viên kho</option>
    <option value="Kế toán">Kế toán</option>
    <option value="CSKH">CSKH</option>
    <option value="Marketing">Marketing</option>
    <option value="Kỹ thuật">Kỹ thuật</option>
</select>
            </div>

            <div class="filter-group">
                <div class="filter-title">Phòng ban</div>
               <select class="filter-select">
    <option value="">Chọn phòng ban</option>
    <option value="Bán hàng">Bán hàng</option>
    <option value="Kho">Kho</option>
    <option value="Kế toán">Kế toán</option>
    <option value="CSKH">CSKH</option>
    <option value="Marketing">Marketing</option>
    <option value="IT">IT</option>
    <option value="Vận hành">Vận hành</option>
</select>
            </div>

            <div class="filter-group">
                <div class="filter-title">Giới tính</div>
                <div class="filter-chip-row">
                    <button class="filter-chip active" type="button">Tất cả</button>
                    <button class="filter-chip" type="button">Nam</button>
                    <button class="filter-chip" type="button">Nữ</button>
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-title">Lương</div>
                <div style="display:grid;grid-template-columns:40px 1fr;gap:6px;margin-bottom:8px;">
                    <button class="kiot-btn" type="button" style="height:32px;padding:0;">Từ</button>
                   <input class="filter-input" id="salaryFromInput" placeholder="Nhập giá trị">
                </div>
                <div style="display:grid;grid-template-columns:40px 1fr;gap:6px;">
                    <button class="kiot-btn" type="button" style="height:32px;padding:0;">Tới</button>
                  <input class="filter-input" id="salaryToInput" placeholder="Nhập giá trị">
                </div>
            </div>
        </aside>

        <main class="employee-main">
            <div class="employee-search-row">
                <div class="employee-search">
                    🔍
                    <input type="text" placeholder="Theo mã, tên, số điện thoại, email">
                    ⚙
                </div>
                <div class="employee-total">Tổng: <strong>{{ $employees->total() }}</strong> nhân viên</div>
            </div>

      <div id="employeeBulkBar" style="display:none;align-items:center;gap:12px;margin-bottom:10px;padding:8px 14px;background:var(--app-soft,#f1f5f9);border:1px solid var(--app-border,#cbd5e1);border-radius:8px;">
                <span>Đã chọn <strong id="employeeSelectedCount">0</strong> nhân viên</span>
                <button type="button" onclick="employeeBulkDelete()" style="margin-left:auto;height:34px;padding:0 14px;border:1px solid #ef4444;background:#ef4444;color:#fff;border-radius:7px;font-weight:700;cursor:pointer;">🗑 Xóa</button>
            </div>
            <div class="employee-table-wrap">
                <div class="employee-table-scroll">
                    <table class="employee-table">
                        <thead>
                            <tr>
                              <th style="width:36px;"><input type="checkbox" id="employeeCheckAll"></th>
                                <th style="width:34px;">★</th>
                                <th>Mã nhân viên</th>
                                <th>Tên nhân viên</th>
                                <th>Điện thoại</th>
                                <th>Email</th>
                                <th>Chức vụ</th>
                                <th>Phòng ban</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($employees as $employee)
                                @php
                                    $employeePayload = [
                                        'id' => $employee->id,
                                        'code' => $employee->code,
                                        'name' => $employee->name,
                                        'fullname' => $employee->fullname,
                                        'phone' => $employee->phone,
                                        'email' => $employee->email,
                                        'gender' => $employee->gender,
                                        'birthday' => optional($employee->birthday)->format('Y-m-d'),
                                        'address' => $employee->address,
                                        'province' => $employee->province ?? null,
                                        'ward' => $employee->ward ?? null,
                                        'identity_number' => $employee->identity_number ?? null,
                                        'facebook' => $employee->facebook ?? null,
                                        'note' => $employee->note ?? null,
                                        'start_date' => $employee->start_date ?? null,
                                        'position' => $employee->position,
                                        'department' => $employee->department,
                                        'salary' => $employee->salary,
                                        'status' => (bool) $employee->status,
                                        'user_id' => $employee->user_id,
                                        'update_url' => route('admin.employees.update', $employee),
                                        'delete_url' => route('admin.employees.destroy', $employee),
                                        'avatar_url' => !empty($employee->avatar) ? asset('storage/' . $employee->avatar) : null,
                                    ];
                                @endphp

                                <tr class="employee-row" data-employee-id="{{ $employee->id }}" onclick="toggleEmployeeDetail({{ $employee->id }})">
                                   <td><input type="checkbox" class="employee-row-check" onclick="event.stopPropagation()"></td>
                                    <td style="color:#94a3b8;">☆</td>
                                    <td><strong>{{ $employee->code }}</strong></td>
                                    <td>
                                        <div class="employee-name-cell">
                                            <span class="avatar-dot">
                                                @if (!empty($employee->avatar))
                                                    <img src="{{ asset('storage/' . $employee->avatar) }}" alt="{{ $employee->name }}">
                                                @else
                                                    {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
                                                @endif
                                            </span>
                                            <div>
                                                <div class="employee-name-main">{{ $employee->name }}</div>
                                                <div class="employee-name-sub">{{ $employee->fullname ?: 'Chưa có họ tên đầy đủ' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $employee->phone ?: '---' }}</td>
                                    <td>{{ $employee->email ?: '---' }}</td>
                                    <td>{{ $employee->position ?: '---' }}</td>
                                    <td>{{ $employee->department ?: '---' }}</td>
                                    <td>
                                        @if ($employee->status)
                                            <span class="status-badge status-active">Đang làm</span>
                                        @else
                                            <span class="status-badge status-inactive">Đã nghỉ</span>
                                        @endif
                                    </td>

                                </tr>

                                <tr id="employee-detail-{{ $employee->id }}" class="employee-detail-row" style="display:none;">
                                    <td colspan="9">
                                        <div class="employee-detail">
                                            <div class="detail-tabs">
                                                <button type="button" class="detail-tab active" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'info')">Thông tin</button>
                                                <button type="button" class="detail-tab" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'schedule')">Lịch làm việc</button>
                                                <button type="button" class="detail-tab" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'salary')">Thiết lập lương</button>
                                                <button type="button" class="detail-tab" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'payroll')">Phiếu lương</button>
                                                <button type="button" class="detail-tab" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'debt')">Nợ và tạm ứng</button>
                                            </div>

                                            <div class="employee-detail-pane active" data-employee-pane="{{ $employee->id }}-info">
                                                <div class="detail-head">
                                                    <div class="detail-avatar">
                                                        @if (!empty($employee->avatar))
                                                            <img src="{{ asset('storage/' . $employee->avatar) }}" alt="{{ $employee->name }}">
                                                        @else
                                                            {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div>
                                                            <span class="detail-name">{{ $employee->name }}</span>
                                                            <span class="detail-code">{{ $employee->code }}</span>
                                                        </div>
                                                        <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;">
                                                            <span class="status-badge status-active">{{ $employee->position ?: 'Nhân viên' }}</span>
                                                            @if ($employee->status)
                                                                <span class="status-badge status-active">Đang làm</span>
                                                            @else
                                                                <span class="status-badge status-inactive">Đã nghỉ</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="detail-grid">
                                                    <div><div class="detail-label">Điện thoại</div><div class="detail-value">{{ $employee->phone ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Chi nhánh trả lương</div><div class="detail-value">Chi nhánh trung tâm</div></div>
                                                    <div><div class="detail-label">Chi nhánh làm việc</div><div class="detail-value">Chi nhánh trung tâm</div></div>
                                                    <div><div class="detail-label">Phòng ban</div><div class="detail-value">{{ $employee->department ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Chức danh</div><div class="detail-value">{{ $employee->position ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Tài khoản KiotViet</div><div class="detail-value">{{ optional($employee->user)->email ?: 'Chưa liên kết' }}</div></div>
                                                    <div><div class="detail-label">Số CMND/CCCD</div><div class="detail-value">{{ $employee->identity_number ?? 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Ngày sinh</div><div class="detail-value">{{ $employee->birthday ? \Illuminate\Support\Carbon::parse($employee->birthday)->format('d/m/Y') : 'Chưa có' }}</div></div>
                                                    <div>
                                                        <div class="detail-label">Giới tính</div>
                                                        <div class="detail-value">
                                                            @if (in_array($employee->gender, ['male', 'Nam'])) Nam
                                                            @elseif (in_array($employee->gender, ['female', 'Nữ'])) Nữ
                                                            @else Chưa có @endif
                                                        </div>
                                                    </div>
                                                    <div><div class="detail-label">Địa chỉ</div><div class="detail-value">{{ $employee->address ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Email</div><div class="detail-value">{{ $employee->email ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Facebook</div><div class="detail-value">{{ $employee->facebook ?? 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Ngày bắt đầu làm việc</div><div class="detail-value">{{ $employee->start_date ? \Illuminate\Support\Carbon::parse($employee->start_date)->format('d/m/Y') : 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Mã chấm công</div><div class="detail-value">{{ $employee->code ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Thiết bị di động</div><div class="detail-value">Chưa có</div></div>
                                                    <div class="form-full"><div class="detail-label">✎ Ghi chú:</div><div class="detail-value">{{ $employee->note ?? 'Chưa có ghi chú' }}</div></div>
                                                </div>
                                            </div>

                                            <div class="employee-detail-pane" data-employee-pane="{{ $employee->id }}-schedule">
                                                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                                                    <button type="button" class="kiot-btn" onclick="event.stopPropagation()">‹</button>
                                                    <button type="button" class="kiot-btn" onclick="event.stopPropagation()">Tuần này</button>
                                                    <button type="button" class="kiot-btn" onclick="event.stopPropagation()">›</button>
                                                </div>
                                                <table class="kiot-detail-table">
                                                    <thead><tr><th>Ca</th><th>Thứ hai</th><th>Thứ ba</th><th>Thứ tư</th><th>Thứ năm</th><th>Thứ sáu</th><th>Thứ bảy</th><th>Chủ nhật</th></tr></thead>
                                                    <tbody><tr><td colspan="8" class="kiot-empty-line">Nhân viên chưa có lịch làm việc</td></tr></tbody>
                                                </table>
                                            </div>

                                            <div class="employee-detail-pane" data-employee-pane="{{ $employee->id }}-salary">
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Loại lương: Theo ca làm việc</div><div class="kiot-info-card-sub">Mức lương: {{ number_format((float) $employee->salary, 0, ',', '.') }}/ca</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Lương làm thêm giờ:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Mẫu áp dụng:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Thưởng:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Hoa hồng:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Phụ cấp:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Giảm trừ:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                            </div>

                                            <div class="employee-detail-pane" data-employee-pane="{{ $employee->id }}-payroll">
                                                <select class="filter-select" style="width:150px;margin-bottom:10px;"><option>Tất cả trạng thái</option></select>
                                                <table class="kiot-detail-table">
                                                    <thead><tr><th>Mã phiếu</th><th>Kỳ làm việc</th><th>Tổng lương</th><th>Đã trả</th><th>Còn cần trả</th><th>Trạng thái</th></tr></thead>
                                                    <tbody><tr><td colspan="6" class="kiot-empty-line">Không tìm thấy kết quả phù hợp</td></tr></tbody>
                                                </table>
                                            </div>

                                            <div class="employee-detail-pane" data-employee-pane="{{ $employee->id }}-debt">
                                                <table class="kiot-detail-table">
                                                    <thead><tr><th>Mã phiếu</th><th>Thời gian</th><th>Loại phiếu</th><th>Giá trị</th><th>Nợ và tạm ứng</th></tr></thead>
                                                    <tbody><tr><td colspan="5" class="kiot-empty-line">Không tìm thấy kết quả phù hợp</td></tr></tbody>
                                                </table>
                                                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                                                    <button type="button" class="kiot-btn kiot-btn-primary" onclick="event.stopPropagation()">Thanh toán lương</button>
                                                    <button type="button" class="kiot-btn" onclick="event.stopPropagation()">Xuất file nợ lương</button>
                                                </div>
                                            </div>

                                            <div class="detail-actions">
                                                <div class="detail-actions-left">
                                                    <button
                                                        type="button"
                                                        class="kiot-btn js-employee-stop-work"
                                                        onclick='event.preventDefault(); event.stopPropagation(); openEmployeeStopWorkModal(@json($employeePayload), event);'
                                                        data-employee='@json($employeePayload)'>
                                                        ⚭ Ngừng làm việc
                                                    </button>
                                                </div>
                                                <div class="detail-actions-right">
                                                    <button
                                                        type="button"
                                                        class="kiot-btn kiot-btn-primary js-employee-update"
                                                        onclick='event.preventDefault(); event.stopPropagation(); openEmployeeEditModal(@json($employeePayload), event);'
                                                        data-employee='@json($employeePayload)'>
                                                        ✎ Cập nhật
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-box">
                                            <div class="empty-icon">🧑‍💼</div>
                                            <div style="font-weight:800;color:#0f172a;">Chưa có nhân viên nào</div>
                                            <div style="margin-top:4px;">Thêm nhân viên đầu tiên vào hệ thống.</div>
                                            <button type="button" class="kiot-btn kiot-btn-primary" style="margin-top:14px;" onclick="openEmployeeCreateModal()">+ Thêm nhân viên</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pagination-row">
                <span>Hiển thị</span>
                <button type="button" class="kiot-btn">15 dòng</button>
                @if ($employees->hasPages())
                    <div style="margin-left:auto;">{{ $employees->links() }}</div>
                @endif
            </div>
        </main>
    </div>
</div>

<div id="employeeCreateModal" class="kiot-modal-backdrop">
    <div class="employee-modal">
        <form id="employeeCreateForm" action="{{ route('admin.employees.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <div class="modal-title">Thêm mới nhân viên</div>
                <button type="button" class="modal-close" onclick="closeEmployeeCreateModal()">×</button>
            </div>

            <div class="modal-tabs">
                <div class="modal-tab active">Thông tin</div>
                <div class="modal-tab">Thiết lập lương</div>
            </div>

            <div class="modal-body">
                @include('admin.employees._form-fields', ['mode' => 'create'])
            </div>

            <div class="modal-footer">
                <button type="button" class="kiot-btn" onclick="closeEmployeeCreateModal()">Bỏ qua</button>
                <button type="submit" class="kiot-btn kiot-btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="employeeEditModal" class="kiot-modal-backdrop">
    <div class="employee-modal">
      <form id="employeeEditForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <div>
                    <div class="modal-title">Cập nhật nhân viên</div>
                    <div class="modal-subtitle" id="employeeEditSubtitle"></div>
                </div>
                <button type="button" class="modal-close" onclick="closeEmployeeEditModal()">×</button>
            </div>

            <div class="modal-tabs">
                <div class="modal-tab active">Thông tin</div>
                <div class="modal-tab">Thiết lập lương</div>
            </div>

            <div class="modal-body">
                @include('admin.employees._form-fields', ['mode' => 'edit'])
            </div>

            <div class="modal-footer">
                <button type="button" class="kiot-btn" onclick="closeEmployeeEditModal()">Bỏ qua</button>
                <button type="submit" class="kiot-btn kiot-btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="employeeStopWorkModal" class="kiot-modal-backdrop" onclick="closeEmployeeStopWorkModal()">
    <div class="employee-stop-dialog" onclick="event.stopPropagation()">
        <div class="employee-stop-header">
            <div class="employee-stop-title">Xác nhận nhân viên ngừng làm việc?</div>
            <button type="button" class="employee-stop-close" onclick="closeEmployeeStopWorkModal()">×</button>
        </div>
        <div class="employee-stop-body">
            <p>
                Hệ thống sẽ ghi nhận nhân viên <strong id="stopEmployeeName"></strong> đã hiệu ngừng làm việc.
                Lịch làm việc, dữ liệu ca đã chấm công, phiếu lương nếu có của nhân viên này sẽ vẫn được giữ lại.
                Đồng thời, lịch làm việc và dữ liệu ca chưa chấm công sẽ bị hủy.
            </p>
            <p>Bạn có chắc chắn ngừng làm việc nhân viên này?</p>
        </div>
        <div class="employee-stop-footer">
            <button type="button" class="employee-stop-cancel" onclick="closeEmployeeStopWorkModal()">Bỏ qua</button>
            <button type="button" class="employee-stop-confirm" id="confirmStopWorkEmployeeBtn">Đồng ý</button>
        </div>
    </div>
</div>

<div id="employeeToast" class="toast-message"></div>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    let currentStopEmployee = null;

    function showEmployeeToast(message, type = 'success') {
        const toast = document.getElementById('employeeToast');
        toast.textContent = message;
        toast.className = `toast-message show ${type === 'success' ? 'toast-success' : 'toast-error'}`;
        setTimeout(() => {
            toast.className = 'toast-message';
        }, 2200);
    }

    function resetModalScroll(modalId) {
        setTimeout(() => {
            const body = document.querySelector(`#${modalId} .modal-body`);
            if (body) body.scrollTop = 0;
        }, 40);
    }

    function toggleEmployeeDetail(id) {
        document.querySelectorAll('.employee-row').forEach(row => row.classList.remove('active'));
        document.querySelectorAll('.employee-detail-row').forEach(row => {
            if (row.id !== `employee-detail-${id}`) {
                row.style.display = 'none';
            }
        });

        const detail = document.getElementById(`employee-detail-${id}`);
        const row = document.querySelector(`[data-employee-id="${id}"]`);

        if (!detail) return;

        const isOpen = detail.style.display === 'table-row';
        detail.style.display = isOpen ? 'none' : 'table-row';

        if (!isOpen && row) {
            row.classList.add('active');
        }
    }

    function openEmployeeCreateModal() {
        const modal = document.getElementById('employeeCreateModal');
        const form = document.getElementById('employeeCreateForm');
        form.reset();
        if (typeof resetEmployeeAvatarPreview === 'function') {
            resetEmployeeAvatarPreview(form);
        }
        const status = form.querySelector('[name="status"]');
        if (status) status.checked = true;
        modal.classList.add('show');
        resetModalScroll('employeeCreateModal');
        setTimeout(() => form.querySelector('[name="name"]')?.focus(), 80);
    }

    function closeEmployeeCreateModal() {
        document.getElementById('employeeCreateModal').classList.remove('show');
    }

    function openEmployeeEditModal(employee, evt = null) {
        evt?.stopPropagation?.();

        const modal = document.getElementById('employeeEditModal');
        const form = document.getElementById('employeeEditForm');

        if (!modal || !form || !employee) {
            showEmployeeToast('Không tìm thấy dữ liệu nhân viên để sửa.', 'error');
            return;
        }

        form.action = employee.update_url || '';

        const subtitle = document.getElementById('employeeEditSubtitle');
        if (subtitle) {
            subtitle.textContent = employee.name || '';
        }

        modal.classList.add('show');

        setTimeout(() => {
            fillForm(form, employee);
            resetModalScroll('employeeEditModal');
            form.querySelector('[name="name"]')?.focus();
        }, 40);
    }

    function closeEmployeeEditModal() {
        document.getElementById('employeeEditModal')?.classList.remove('show');
    }

    function fillForm(form, employee) {
        setField(form, 'code', employee.code || '');
        setField(form, 'user_id', employee.user_id || '');
        setField(form, 'name', employee.name || '');
        setField(form, 'fullname', employee.fullname || '');
        setField(form, 'phone', employee.phone || '');
        setField(form, 'email', employee.email || '');
        setField(form, 'birthday', employee.birthday || '');
        setField(form, 'address', employee.address || '');
        setField(form, 'position', employee.position || '');
        setField(form, 'department', employee.department || '');
        setField(form, 'province', employee.province || '');
        setField(form, 'ward', employee.ward || '');
        setField(form, 'identity_number', employee.identity_number || '');
        setField(form, 'facebook', employee.facebook || '');
        setField(form, 'note', employee.note || '');
        setField(form, 'start_date', employee.start_date || '');
        setField(form, 'salary', employee.salary || 0);

        const gender = employee.gender || '';
        form.querySelectorAll('[name="gender"]').forEach(input => {
            input.checked = input.value === gender;
        });

        const status = form.querySelector('[name="status"]');
        if (status) {
            status.checked = !!employee.status;
        }

        if (typeof resetEmployeeAvatarPreview === 'function') {
            resetEmployeeAvatarPreview(form);
        }

        const avatarPreview = form.querySelector('.employee-avatar-preview');
        const avatarPlaceholder = form.querySelector('.employee-avatar-placeholder');

        if (avatarPreview && avatarPlaceholder && employee.avatar_url) {
            avatarPreview.src = employee.avatar_url;
            avatarPreview.style.display = 'block';
            avatarPlaceholder.style.display = 'none';
        }
    }

    function setField(form, name, value) {
        const field = form.querySelector(`[name="${name}"]`);
        if (field) field.value = value;
    }

    async function submitEmployeeForm(form, closeCallback) {
        const submitButton = form.querySelector('[type="submit"]');
        const originalText = submitButton.textContent;
        submitButton.disabled = true;
        submitButton.textContent = 'Đang lưu...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new FormData(form),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.success) {
                const message = data.message || 'Không thể lưu nhân viên. Kiểm tra lại dữ liệu.';
                showEmployeeToast(message, 'error');
                return;
            }

            showEmployeeToast(data.message || 'Lưu nhân viên thành công.');
            closeCallback();
            // Ajax đã lưu thành công, không reload trang để giữ trải nghiệm modal mượt hơn.
        } catch (error) {
            showEmployeeToast('Có lỗi kết nối khi lưu nhân viên.', 'error');
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = originalText;
        }
    }

    document.getElementById('employeeCreateForm')?.addEventListener('submit', function (event) {
        event.preventDefault();
        submitEmployeeForm(this, closeEmployeeCreateModal);
    });

    document.getElementById('employeeEditForm')?.addEventListener('submit', function (event) {
        event.preventDefault();
        submitEmployeeForm(this, closeEmployeeEditModal);
    });

    function switchEmployeeTab(employeeId, tabName) {
        const detailRow = document.getElementById(`employee-detail-${employeeId}`);
        if (!detailRow) return;

        detailRow.querySelectorAll('.detail-tab').forEach(tab => tab.classList.remove('active'));
        const tabs = Array.from(detailRow.querySelectorAll('.detail-tab'));
        const tabIndexMap = { info: 0, schedule: 1, salary: 2, payroll: 3, debt: 4 };
        const currentTab = tabs[tabIndexMap[tabName] ?? 0];
        if (currentTab) currentTab.classList.add('active');

        detailRow.querySelectorAll('.employee-detail-pane').forEach(pane => pane.classList.remove('active'));
        const pane = detailRow.querySelector(`[data-employee-pane="${employeeId}-${tabName}"]`);
        if (pane) pane.classList.add('active');
    }

    function openEmployeeStopWorkModal(employee, evt = null) {
        evt?.stopPropagation?.();

        currentStopEmployee = employee || null;

        const nameBox = document.getElementById('stopEmployeeName');
        const modal = document.getElementById('employeeStopWorkModal');
        const confirmButton = document.getElementById('confirmStopWorkEmployeeBtn');

        if (nameBox) {
            nameBox.textContent = employee?.name || '';
        }

        if (confirmButton) {
            confirmButton.disabled = false;
            confirmButton.textContent = 'Đồng ý';
        }

        if (modal) {
            modal.classList.add('show');
        }
    }

    function closeEmployeeStopWorkModal() {
        currentStopEmployee = null;
        document.getElementById('employeeStopWorkModal')?.classList.remove('show');
    }

    document.getElementById('confirmStopWorkEmployeeBtn')?.addEventListener('click', async function (event) {
        event.preventDefault();
        event.stopPropagation();

        if (!currentStopEmployee?.update_url) {
            showEmployeeToast('Không tìm thấy đường dẫn cập nhật nhân viên.', 'error');
            return;
        }

        const button = this;
        const originalText = button.textContent;

        button.disabled = true;
        button.textContent = 'Đang xử lý...';

        try {
            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('_token', csrfToken);
            formData.append('code', currentStopEmployee.code || '');
            formData.append('user_id', currentStopEmployee.user_id || '');
            formData.append('name', currentStopEmployee.name || '');
            formData.append('fullname', currentStopEmployee.fullname || '');
            formData.append('phone', currentStopEmployee.phone || '');
            formData.append('email', currentStopEmployee.email || '');
            formData.append('gender', currentStopEmployee.gender || '');
            formData.append('birthday', currentStopEmployee.birthday || '');
            formData.append('address', currentStopEmployee.address || '');
            formData.append('province', currentStopEmployee.province || '');
            formData.append('ward', currentStopEmployee.ward || '');
            formData.append('identity_number', currentStopEmployee.identity_number || '');
            formData.append('facebook', currentStopEmployee.facebook || '');
            formData.append('note', currentStopEmployee.note || '');
            formData.append('start_date', currentStopEmployee.start_date || '');
            formData.append('position', currentStopEmployee.position || '');
            formData.append('department', currentStopEmployee.department || '');
            formData.append('salary', currentStopEmployee.salary || 0);
            // Không gửi status để controller hiểu là đã nghỉ/ngừng làm việc.

            const response = await fetch(currentStopEmployee.update_url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || data.success === false) {
                showEmployeeToast(data.message || 'Không thể cập nhật trạng thái nhân viên.', 'error');
                return;
            }

            showEmployeeToast('Đã chuyển nhân viên sang trạng thái ngừng làm việc.');
            closeEmployeeStopWorkModal();
            // Ajax đã cập nhật trạng thái, không reload trang.
        } catch (error) {
            showEmployeeToast('Có lỗi kết nối khi cập nhật trạng thái nhân viên.', 'error');
        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    });


    function parseEmployeePayload(button) {
        try {
            return JSON.parse(button.dataset.employee || '{}');
        } catch (error) {
            showEmployeeToast('Dữ liệu nhân viên không hợp lệ.', 'error');
            return null;
        }
    }

    document.addEventListener('click', function (event) {
        if (event.defaultPrevented) return;
        const updateButton = event.target.closest('.js-employee-update');
        if (updateButton) {
            event.preventDefault();
            event.stopPropagation();
            const employee = parseEmployeePayload(updateButton);
            if (employee) openEmployeeEditModal(employee, event);
            return;
        }

        const stopButton = event.target.closest('.js-employee-stop-work');
        if (stopButton) {
            event.preventDefault();
            event.stopPropagation();
            const employee = parseEmployeePayload(stopButton);
            if (employee) openEmployeeStopWorkModal(employee, event);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeEmployeeCreateModal();
            closeEmployeeEditModal();
            closeEmployeeStopWorkModal();
        }
    });

    // ===== AJAX Search + Filter Nhân viên =====
(function () {
    const searchInput = document.querySelector('.employee-search input');
    const importInput = document.getElementById('employeeImportInput');

    // Auto submit import
    importInput?.addEventListener('change', function () {
        if (this.files.length > 0) {
            document.getElementById('employeeImportForm').submit();
        }
    });

    const filterState = {
    search: '',
    status: '',
    position: '',
    department: '',
    gender: '',
    salary_from: '',  
    salary_to: '',    
    page: 1,
};

    let searchTimer = null;

    // Search input
    searchInput?.addEventListener('input', function () {
        clearTimeout(searchTimer);
        filterState.search = this.value;
        filterState.page = 1;
        searchTimer = setTimeout(() => loadEmployees(), 400);
    });
    const salaryFromInput = document.getElementById('salaryFromInput');
const salaryToInput = document.getElementById('salaryToInput');

salaryFromInput?.addEventListener('input', function () {
    filterState.salary_from = this.value;
    filterState.page = 1;
    loadEmployees();
});

salaryToInput?.addEventListener('input', function () {
    filterState.salary_to = this.value;
    filterState.page = 1;
    loadEmployees();
});

    // Filter chips (Trạng thái, Giới tính)
    document.querySelectorAll('.filter-chip').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const group = this.closest('.filter-group');
            group.querySelectorAll('.filter-chip').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const label = group.querySelector('.filter-title')?.textContent?.trim() || '';
            const value = this.textContent.trim();

            if (label.includes('Trạng thái')) {
                filterState.status = value === 'Tất cả' ? '' : (value === 'Đang làm' ? '1' : '0');
            } else if (label.includes('Giới tính')) {

    if (value === 'Nam') {
        filterState.gender = 'male';
    } else if (value === 'Nữ') {
        filterState.gender = 'female';
    } else {
        filterState.gender = '';
    }

}

            filterState.page = 1;
            loadEmployees();
        });
    });

    // Select chức vụ
    document.querySelectorAll('.filter-select').forEach(function (sel) {
        sel.addEventListener('change', function () {
            const label = this.closest('.filter-group')?.querySelector('.filter-title')?.textContent?.trim() || '';
            if (label.includes('Chức vụ')) {
                filterState.position = this.value;
            } else if (label.includes('Phòng ban')) {
                filterState.department = this.value;
            }
            filterState.page = 1;
            loadEmployees();
        });
    });

    async function loadEmployees() {
        const params = new URLSearchParams();
        if (filterState.search)     params.set('search', filterState.search);
        if (filterState.status)     params.set('status', filterState.status);
        if (filterState.position)   params.set('position', filterState.position);
        if (filterState.department) params.set('department', filterState.department);
        if (filterState.gender)     params.set('gender', filterState.gender);
        if (filterState.page > 1)   params.set('page', filterState.page);
        if (filterState.salary_from)
    params.set('salary_from', filterState.salary_from);

if (filterState.salary_to)
    params.set('salary_to', filterState.salary_to);
        

        const tbody = document.querySelector('.employee-table tbody');
        if (tbody) tbody.style.opacity = '0.5';

        try {

    console.log('Gender = ', filterState.gender);

    const res = await fetch('{{ route("admin.employees.index") }}?' + params.toString(), {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        }
    });

            const data = await res.json();
            if (!data.success) return;

            // Cập nhật total
            const totalEl = document.querySelector('.employee-total strong');
            if (totalEl) totalEl.textContent = data.total;

            if (!tbody) return;

            if (!data.employees.length) {
                tbody.innerHTML = `<tr><td colspan="9">
                    <div class="empty-box">
                        <div class="empty-icon">🧑‍💼</div>
                        <div style="font-weight:800;color:#0f172a;">Không tìm thấy nhân viên</div>
                        <div style="margin-top:4px;">Thử thay đổi bộ lọc hoặc từ khóa.</div>
                    </div>
                </td></tr>`;
                return;
            }

            tbody.innerHTML = data.employees.map(e => `
                <tr class="employee-row" data-employee-id="${e.id}" onclick="toggleEmployeeDetail(${e.id})">
                   <td><input type="checkbox" class="employee-row-check" onclick="event.stopPropagation()"></td>
                    <td style="color:#94a3b8;">☆</td>
                    <td><strong>${e.code || '---'}</strong></td>
                    <td>
                        <div class="employee-name-cell">
                            <span class="avatar-dot">
                                ${e.avatar_url
                                    ? `<img src="${e.avatar_url}" alt="${e.name}">`
                                    : (e.name || 'N').charAt(0).toUpperCase()
                                }
                            </span>
                            <div>
                                <div class="employee-name-main">${e.name || ''}</div>
                                <div class="employee-name-sub">${e.fullname || 'Chưa có họ tên đầy đủ'}</div>
                            </div>
                        </div>
                    </td>
                    <td>${e.phone || '---'}</td>
                    <td>${e.email || '---'}</td>
                    <td>${e.position || '---'}</td>
                    <td>${e.department || '---'}</td>
                    <td>
                        ${e.status
                            ? '<span class="status-badge status-active">Đang làm</span>'
                            : '<span class="status-badge status-inactive">Đã nghỉ</span>'
                        }
                    </td>
                </tr>
            `).join('');

        } catch (err) {
            console.error('Lỗi load nhân viên:', err);
        } finally {
            if (tbody) tbody.style.opacity = '1';
        }
    }
})();

// ===== Tạo nhóm nhân viên =====
function openEmployeeGroupModal() {
    const modal = document.getElementById('employeeGroupModal');
    const input = document.getElementById('employeeGroupNameInput');
    const error = document.getElementById('employeeGroupError');
    if (input) input.value = '';
    if (error) error.style.display = 'none';
    modal?.classList.add('show');
    setTimeout(() => input?.focus(), 50);
}

function closeEmployeeGroupModal() {
    document.getElementById('employeeGroupModal')?.classList.remove('show');
}

async function saveEmployeeGroup() {
    const input  = document.getElementById('employeeGroupNameInput');
    const error  = document.getElementById('employeeGroupError');
    const btn    = document.getElementById('saveEmployeeGroupBtn');
    const name   = input?.value.trim();

    if (!name) {
        input?.focus();
        return;
    }

    btn.disabled    = true;
    btn.textContent = 'Đang lưu...';
    error.style.display = 'none';

    try {
        const res = await fetch('{{ route("admin.employee-groups.quick-store") }}', {
            method: 'POST',
            headers: {
                'Content-Type'    : 'application/json',
                'Accept'          : 'application/json',
                'X-CSRF-TOKEN'    : csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ name }),
        });

        const data = await res.json();

        if (!res.ok || !data.success) {
            error.textContent   = data.errors?.name?.[0] || data.message || 'Không tạo được nhóm.';
            error.style.display = 'block';
            return;
        }

        // Append vào select nhóm nhân viên
        const select = document.querySelector('.employee-filter select.filter-select');
        if (select) {
            const option = document.createElement('option');
            option.value       = data.group.name;
            option.textContent = data.group.name;
            select.appendChild(option);
            select.value = data.group.name;
        }

        closeEmployeeGroupModal();
        showEmployeeToast('Đã tạo nhóm: ' + data.group.name);

    } catch (err) {
        error.textContent   = 'Lỗi kết nối. Vui lòng thử lại.';
        error.style.display = 'block';
    } finally {
        btn.disabled    = false;
        btn.textContent = 'Lưu';
    }
}

// Filter lương
let salaryTimer = null;

document.getElementById('salaryFromInput')?.addEventListener('input', function () {
    clearTimeout(salaryTimer);
    filterState.salary_from = this.value;
    salaryTimer = setTimeout(() => loadEmployees(), 600);
});

document.getElementById('salaryToInput')?.addEventListener('input', function () {
    clearTimeout(salaryTimer);
    filterState.salary_to = this.value;
    salaryTimer = setTimeout(() => loadEmployees(), 600);
});
</script>


{{-- Modal tạo nhóm nhân viên --}}
<div id="employeeGroupModal" class="kiot-modal-backdrop" onclick="closeEmployeeGroupModal()">
    <div class="employee-stop-dialog" onclick="event.stopPropagation()">
        <div class="employee-stop-header">
            <div class="employee-stop-title">Tạo nhóm nhân viên</div>
            <button type="button" class="employee-stop-close" onclick="closeEmployeeGroupModal()">×</button>
        </div>
        <div class="employee-stop-body">
            <label style="display:block;margin-bottom:6px;font-weight:700;color:#334155;font-size:13px;">
                Tên nhóm nhân viên <span style="color:red;">*</span>
            </label>
            <input type="text" id="employeeGroupNameInput"
                   class="filter-input"
                   placeholder="VD: Bộ phận kinh doanh, Nhân viên kho..."
                   style="width:100%;margin-bottom:8px;">
            <div id="employeeGroupError" style="color:#dc2626;font-size:12px;display:none;"></div>
        </div>
        <div class="employee-stop-footer">
            <button type="button" class="employee-stop-cancel" onclick="closeEmployeeGroupModal()">Bỏ qua</button>
            <button type="button" class="employee-stop-confirm" id="saveEmployeeGroupBtn" onclick="saveEmployeeGroup()">Lưu</button>
        </div>
    </div>
</div>
<script>
        function employeeBulkToast(msg, isError) {
            const t = document.createElement('div');
            t.textContent = msg;
            t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;color:#fff;padding:12px 18px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);font-size:14px;background:' + (isError ? '#dc2626' : '#16a34a') + ';';
            document.body.appendChild(t);
            setTimeout(function () { t.remove(); }, 2500);
        }
        function employeeGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.employee-row-check'));
        }
        function employeeUpdateBulkBar() {
            const checks = employeeGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('employeeBulkBar');
            const count = document.getElementById('employeeSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = document.getElementById('employeeCheckAll');
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('employee-row-check')) {
                employeeUpdateBulkBar();
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            const all = document.getElementById('employeeCheckAll');
            if (all) {
                all.style.cursor = 'pointer';
                all.addEventListener('change', function () {
                    employeeGetChecks().forEach(function (c) { c.checked = all.checked; });
                    employeeUpdateBulkBar();
                });
            }
        });
        async function employeeBulkDelete() {
            const ids = employeeGetChecks().filter(function (c) { return c.checked; })
                .map(function (c) { const tr = c.closest('tr'); return tr ? tr.getAttribute('data-employee-id') : null; })
                .filter(function (v) { return v; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' nhân viên đã chọn? Hành động này không thể hoàn tác.', { title: 'Xóa nhân viên', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('{{ route("admin.employees.bulk-destroy") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: ids })
                });
                const result = await res.json().catch(function () { return {}; });
                if (!res.ok || !result.success) {
                    employeeBulkToast(result.message || 'Không thể xóa nhân viên.', true);
                    return;
                }
                employeeBulkToast(result.message || 'Đã xóa nhân viên.');
                const all = document.getElementById('employeeCheckAll');
                if (all) all.checked = false;
                if (typeof loadEmployees === 'function') { await loadEmployees(); }
                employeeUpdateBulkBar();
            } catch (e) {
                employeeBulkToast('Có lỗi khi xóa.', true);
            }
        }
    </script>
@endsection
