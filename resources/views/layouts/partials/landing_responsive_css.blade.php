<style>
/* Landing Page Responsive Enhancements */

/* Ensure proper viewport behavior */
@media (max-width: 640px) {
    /* Mobile optimizations */
    .tw-text-4xl.md\:tw-text-6xl {
        font-size: 2.5rem !important;
        line-height: 1.1 !important;
    }
    
    .tw-text-xl.md\:tw-text-2xl {
        font-size: 1.125rem !important;
    }
    
    /* Adjust padding for mobile */
    .tw-py-20 {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
    }
    
    .tw-py-16 {
        padding-top: 2.5rem !important;
        padding-bottom: 2.5rem !important;
    }
    
    /* Feature cards on mobile */
    .tw-grid.tw-grid-cols-1.md\:tw-grid-cols-2.lg\:tw-grid-cols-3 {
        gap: 1.5rem !important;
    }
    
    /* Trust indicators better spacing on mobile */
    .tw-grid.tw-grid-cols-2.md\:tw-grid-cols-4 {
        gap: 1.5rem !important;
    }
    
    /* Button sizing for mobile touch targets */
    .tw-px-8.tw-py-4 {
        padding: 1rem 2rem !important;
        min-height: 48px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
}

@media (min-width: 641px) and (max-width: 768px) {
    /* Tablet portrait optimizations */
    .tw-text-4xl.md\:tw-text-6xl {
        font-size: 3rem !important;
    }
    
    .tw-text-xl.md\:tw-text-2xl {
        font-size: 1.5rem !important;
    }
}

@media (min-width: 769px) and (max-width: 1024px) {
    /* Tablet landscape optimizations */
    .tw-text-4xl.md\:tw-text-6xl {
        font-size: 3.5rem !important;
    }
    
    .tw-max-w-4xl {
        max-width: 90% !important;
    }
    
    .tw-max-w-6xl {
        max-width: 95% !important;
    }
}

/* Ensure backdrop blur works across browsers */
.tw-backdrop-blur-sm {
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}

/* Enhanced hover effects for better interaction feedback */
.hover\:tw-scale-105:hover {
    transform: scale(1.05);
    transition: transform 0.2s ease-in-out;
}

/* Better focus states for accessibility */
a:focus {
    outline: 2px solid rgba(255, 255, 255, 0.5) !important;
    outline-offset: 2px !important;
}

/* Smooth scrolling for better UX */
html {
    scroll-behavior: smooth;
}

/* Ensure proper text contrast ratios */
.tw-opacity-80 {
    opacity: 0.9 !important;
}

.tw-opacity-75 {
    opacity: 0.85 !important;
}

/* Loading states for better perceived performance */
.tw-transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}

/* Better star rating display */
.tw-flex.tw-text-yellow-400 svg {
    margin-right: 2px;
}

/* Ensure feature icons are properly sized */
.tw-w-16.tw-h-16 svg {
    width: 2rem !important;
    height: 2rem !important;
}

/* Fix feature card display issues */
.tw-bg-white.tw-bg-opacity-15 {
    display: block !important;
    min-height: 200px !important;
}

.tw-bg-white.tw-bg-opacity-15 * {
    display: block !important;
}

.tw-bg-white.tw-bg-opacity-15 svg {
    display: inline-block !important;
}

/* Responsive typography improvements */
@media (max-width: 480px) {
    /* Very small screens */
    .tw-text-3xl {
        font-size: 1.875rem !important;
    }
    
    .tw-text-2xl {
        font-size: 1.5rem !important;
    }
    
    .tw-text-xl {
        font-size: 1.125rem !important;
    }
    
    .tw-text-lg {
        font-size: 1rem !important;
    }
    
    /* Adjust containers for very small screens */
    .tw-px-4 {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
    
    /* Stack trust indicators on very small screens */
    .tw-grid-cols-2 {
        grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
    }
}

/* Print styles */
@media print {
    .tw-bg-opacity-10,
    .tw-bg-opacity-15,
    .tw-backdrop-blur-sm {
        background-color: rgba(255, 255, 255, 0.1) !important;
        backdrop-filter: none !important;
    }
    
    .tw-text-white {
        color: #000 !important;
    }
}

/* Reduce motion for accessibility */
@media (prefers-reduced-motion: reduce) {
    .tw-transition-all,
    .hover\:tw-scale-105:hover {
        transition: none !important;
        transform: none !important;
    }
    
    html {
        scroll-behavior: auto !important;
    }
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .tw-border-opacity-20 {
        border-color: rgba(255, 255, 255, 0.8) !important;
    }
    
    .tw-bg-opacity-10,
    .tw-bg-opacity-15 {
        background-color: rgba(255, 255, 255, 0.2) !important;
    }
}

/* Dark mode support (if needed) */
@media (prefers-color-scheme: dark) {
    /* Already optimized for dark gradient background */
}
</style>