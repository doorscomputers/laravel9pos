<style>
/* COMPREHENSIVE RESPONSIVE CSS - All Page Types */

/* ===== GLOBAL RESPONSIVE FIXES ===== */
@media (max-width: 768px) {
    /* Page Headers */
    .content-header h1, .content-header h2, .content-header h3 {
        font-size: 1.5rem !important;
        margin-bottom: 15px !important;
    }
    
    /* Buttons and Button Groups */
    .btn-group .btn,
    .btn-group .tw-dw-btn {
        display: block;
        width: 100%;
        margin-bottom: 5px;
    }
    
    .text-center .btn-group {
        display: block;
    }
    
    /* Action Buttons */
    .btn-group-sm > .btn, .btn-sm {
        padding: 8px 12px;
        font-size: 12px;
    }
    
    /* Form Elements */
    .box {
        margin-bottom: 15px;
    }
    
    .form-group label {
        margin-bottom: 3px;
    }
    
    /* Select2 Dropdowns - Touch Friendly */
    .select2-container .select2-selection--single {
        height: 40px;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px;
    }
}

/* ===== TABLE RESPONSIVE FIXES ===== */
@media (max-width: 768px) {
    /* DataTables */
    .table-responsive {
        font-size: 12px;
        overflow-x: auto;
    }
    
    .table th,
    .table td {
        padding: 5px 3px !important;
        font-size: 11px;
        white-space: nowrap;
    }
    
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0,0,0,.02);
    }
    
    /* Hide less important columns on mobile */
    .table th:nth-child(n+6),
    .table td:nth-child(n+6) {
        display: none;
    }
    
    /* DataTables pagination */
    .dataTables_wrapper .dataTables_paginate {
        text-align: center;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 6px 10px;
        margin: 2px;
    }
    
    /* DataTables info and search */
    .dataTables_wrapper .dataTables_filter input {
        width: 100% !important;
        margin-bottom: 10px;
    }
    
    .dataTables_wrapper .dataTables_length select {
        width: auto;
    }
}

/* ===== DASHBOARD RESPONSIVE FIXES ===== */
@media (max-width: 768px) {
    /* Dashboard Cards/Boxes */
    .small-box {
        margin-bottom: 15px;
    }
    
    .small-box .inner h3 {
        font-size: 24px !important;
    }
    
    .small-box .inner p {
        font-size: 12px;
    }
    
    /* Info Boxes */
    .info-box {
        margin-bottom: 10px;
    }
    
    .info-box-content {
        padding: 5px 10px;
    }
    
    .info-box-number {
        font-size: 18px !important;
    }
    
    .info-box-text {
        font-size: 11px !important;
    }
}

/* ===== MODAL RESPONSIVE FIXES ===== */
@media (max-width: 768px) {
    .modal-dialog {
        margin: 10px;
        width: auto;
        max-width: calc(100% - 20px);
    }
    
    .modal-header {
        padding: 10px 15px;
    }
    
    .modal-body {
        padding: 10px 15px;
    }
    
    .modal-footer {
        padding: 10px 15px;
    }
    
    .modal-title {
        font-size: 16px;
    }
}

/* ===== SIDEBAR RESPONSIVE ===== */
@media (max-width: 768px) {
    .main-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .sidebar-open .main-sidebar {
        transform: translateX(0);
    }
    
    /* Sidebar Menu */
    .sidebar-menu > li > a {
        padding: 12px 15px;
    }
    
    .sidebar-menu .treeview-menu {
        background: rgba(255,255,255,0.1);
    }
}

/* ===== FORM SPECIFIC FIXES ===== */
/* Ensure form sections don't overflow */
form .row,
.product_form .row {
    overflow: visible;
}

form .col-sm-4,
form .col-sm-3,
form .col-sm-6,
form .col-sm-8,
form .col-sm-12,
.product_form .col-sm-4,
.product_form .col-sm-3,
.product_form .col-sm-6,
.product_form .col-sm-8,
.product_form .col-sm-12 {
    overflow: visible;
}

/* ===== MOBILE SPECIFIC (576px and below) ===== */
@media (max-width: 576px) {
    .content {
        padding: 5px !important;
    }
    
    /* Buttons */
    .text-center .btn-group .btn,
    .text-center .btn-group .tw-dw-btn {
        font-size: 14px;
        padding: 8px 12px;
        margin-bottom: 8px;
    }
    
    /* Input Groups */
    .input-group {
        margin-bottom: 10px;
    }
    
    /* Column Spacing */
    .col-xs-12,
    .col-sm-12,
    .col-md-12 {
        padding-left: 5px;
        padding-right: 5px;
    }
    
    /* Form Controls */
    .form-control {
        font-size: 16px; /* Prevents zoom on iOS */
    }
    
    .box-header .box-title {
        font-size: 16px;
    }
    
    /* Tables - Stack columns vertically */
    .table thead {
        display: none;
    }
    
    .table, .table tbody, .table tr, .table td {
        display: block;
        width: 100%;
    }
    
    .table tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
    }
    
    .table td {
        border: none;
        position: relative;
        padding-left: 50%;
    }
    
    .table td:before {
        content: attr(data-label) ": ";
        position: absolute;
        left: 6px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        font-weight: bold;
    }
}

/* ===== VERY SMALL SCREENS (480px and below) ===== */
@media (max-width: 480px) {
    /* Navigation */
    .navbar-nav {
        margin: 0;
    }
    
    .navbar-nav > li > a {
        padding: 10px 15px;
    }
    
    /* Content spacing */
    .content-wrapper {
        padding: 10px 5px;
    }
    
    /* Box padding */
    .box-body {
        padding: 10px;
    }
    
    /* Button spacing */
    .btn {
        margin-bottom: 5px;
    }
}

/* ===== TOUCH DEVICE OPTIMIZATIONS ===== */
@media (max-width: 768px) and (pointer: coarse) {
    /* Touch targets should be at least 44px */
    .btn {
        min-height: 44px;
    }
    
    .form-control,
    .select2-container .select2-selection {
        min-height: 44px;
    }
    
    .checkbox label,
    .radio label {
        padding-left: 25px;
        min-height: 44px;
        display: flex;
        align-items: center;
    }
    
    /* Touch-friendly links */
    a {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
    }
    
    /* Touch-friendly table action buttons */
    .table .btn {
        min-width: 44px;
        min-height: 44px;
    }
}

/* ===== PRINT OPTIMIZATIONS ===== */
@media print {
    .btn, .btn-group, .sidebar, .main-header {
        display: none !important;
    }
    
    .content-wrapper, .content {
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .table {
        font-size: 12px;
    }
}
</style>