<style>
/* GLOBAL RESPONSIVE CSS - Applied to ALL Pages */

/* ===== INDEX/LISTING PAGES RESPONSIVE ===== */
@media (max-width: 768px) {
    /* Page Actions */
    .page-actions {
        margin-bottom: 15px;
    }
    
    .page-actions .btn {
        display: block;
        width: 100%;
        margin-bottom: 5px;
    }
    
    /* Search and Filter Forms */
    .filter-form .form-group {
        margin-bottom: 10px;
    }
    
    .filter-form .col-sm-3,
    .filter-form .col-sm-4,
    .filter-form .col-sm-6 {
        margin-bottom: 10px;
    }
}

/* ===== DASHBOARD RESPONSIVE ENHANCEMENTS ===== */
@media (max-width: 768px) {
    /* Dashboard widgets */
    .dashboard-widget {
        margin-bottom: 15px;
    }
    
    /* Charts container */
    .chart-container {
        height: 300px !important;
        margin-bottom: 20px;
    }
    
    /* Statistics cards */
    .stats-card .card-body {
        padding: 15px 10px;
    }
    
    .stats-card .card-title {
        font-size: 14px;
    }
    
    .stats-card .card-value {
        font-size: 20px !important;
    }
}

/* ===== REPORT PAGES RESPONSIVE ===== */
@media (max-width: 768px) {
    /* Report filters */
    .report-filters {
        background: #f9f9f9;
        padding: 15px 10px;
        margin-bottom: 20px;
        border-radius: 4px;
    }
    
    .report-filters .form-group {
        margin-bottom: 15px;
    }
    
    .report-filters .btn-group {
        display: block;
        width: 100%;
    }
    
    .report-filters .btn {
        display: block;
        width: 100%;
        margin-bottom: 5px;
    }
    
    /* Report tables */
    .report-table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .report-table {
        min-width: 600px;
    }
}

/* ===== POS SPECIFIC RESPONSIVE ===== */
@media (max-width: 768px) {
    /* POS layout adjustments */
    .pos-tab-container {
        overflow-x: auto;
    }
    
    .pos-product-list {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .pos-cart-container {
        margin-top: 20px;
    }
    
    /* POS buttons */
    .pos-action-btn {
        width: 100%;
        margin-bottom: 10px;
        min-height: 50px;
    }
}

/* ===== SETTINGS PAGES RESPONSIVE ===== */
@media (max-width: 768px) {
    /* Settings navigation */
    .settings-nav {
        margin-bottom: 20px;
    }
    
    .settings-nav .nav-tabs {
        border: none;
    }
    
    .settings-nav .nav-tabs > li {
        margin-bottom: 5px;
    }
    
    .settings-nav .nav-tabs > li > a {
        border-radius: 4px;
        margin-right: 0;
    }
    
    /* Settings forms */
    .settings-section {
        margin-bottom: 30px;
    }
    
    .settings-section .section-title {
        font-size: 16px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
}

/* ===== CONTACT/CUSTOMER PAGES ===== */
@media (max-width: 768px) {
    /* Contact cards */
    .contact-card {
        margin-bottom: 15px;
        padding: 15px;
    }
    
    .contact-card .contact-name {
        font-size: 16px;
        font-weight: bold;
    }
    
    .contact-card .contact-details {
        font-size: 12px;
        color: #666;
    }
    
    /* Contact action buttons */
    .contact-actions {
        margin-top: 10px;
    }
    
    .contact-actions .btn {
        margin: 2px;
        padding: 5px 10px;
        font-size: 11px;
    }
}

/* ===== TRANSACTION PAGES (Sales, Purchases) ===== */
@media (max-width: 768px) {
    /* Transaction header */
    .transaction-header {
        margin-bottom: 15px;
        padding: 10px;
        background: #f9f9f9;
        border-radius: 4px;
    }
    
    .transaction-number {
        font-size: 14px;
        font-weight: bold;
    }
    
    .transaction-date {
        font-size: 12px;
        color: #666;
    }
    
    /* Transaction details */
    .transaction-details .detail-row {
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .detail-label {
        font-weight: bold;
        font-size: 12px;
    }
    
    .detail-value {
        font-size: 14px;
    }
}

/* ===== INVENTORY PAGES ===== */
@media (max-width: 768px) {
    /* Stock cards */
    .stock-card {
        margin-bottom: 10px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    
    .stock-item-name {
        font-weight: bold;
        font-size: 14px;
    }
    
    .stock-quantity {
        font-size: 16px;
        color: #007bff;
    }
    
    .stock-location {
        font-size: 11px;
        color: #666;
    }
}

/* ===== BARCODE AND LABELS ===== */
@media (max-width: 768px) {
    .barcode-preview {
        text-align: center;
        margin: 20px 0;
    }
    
    .label-settings {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
    }
}

/* ===== UTILITY CLASSES ===== */
@media (max-width: 768px) {
    /* Spacing utilities */
    .mobile-mb-10 { margin-bottom: 10px !important; }
    .mobile-mb-15 { margin-bottom: 15px !important; }
    .mobile-mb-20 { margin-bottom: 20px !important; }
    
    .mobile-mt-10 { margin-top: 10px !important; }
    .mobile-mt-15 { margin-top: 15px !important; }
    .mobile-mt-20 { margin-top: 20px !important; }
    
    /* Text utilities */
    .mobile-text-center { text-align: center !important; }
    .mobile-text-left { text-align: left !important; }
    .mobile-text-small { font-size: 12px !important; }
    
    /* Display utilities */
    .mobile-hide { display: none !important; }
    .mobile-show { display: block !important; }
    
    /* Width utilities */
    .mobile-full-width { width: 100% !important; }
    .mobile-half-width { width: 50% !important; }
}

/* ===== ACCESSIBILITY IMPROVEMENTS ===== */
@media (max-width: 768px) {
    /* Focus indicators */
    .btn:focus,
    .form-control:focus,
    .select2-container--default .select2-selection--single:focus {
        outline: 2px solid #007bff;
        outline-offset: 2px;
    }
    
    /* Skip links */
    .skip-link {
        position: absolute;
        top: -40px;
        left: 6px;
        background: #007bff;
        color: white;
        padding: 8px;
        text-decoration: none;
        border-radius: 0 0 4px 4px;
        z-index: 1000;
    }
    
    .skip-link:focus {
        top: 0;
    }
}

/* ===== LOADING AND PROGRESS INDICATORS ===== */
@media (max-width: 768px) {
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    
    .loading-spinner {
        border: 3px solid #f3f3f3;
        border-top: 3px solid #007bff;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
}
</style>