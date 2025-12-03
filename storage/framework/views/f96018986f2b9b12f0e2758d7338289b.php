    <style>
        * {
            direction: rtl !important;
        }
        html, body {
            direction: rtl !important;
            text-align: right !important;
        }
        .fi-topbar {
            direction: rtl !important;
        }
        .fi-sidebar-nav {
            direction: rtl !important;
        }
        input, textarea, select {
            text-align: right !important;
        }
        
        /* Mobile navigation menu fix */
        @media (max-width: 1024px) {
            /* Make sidebar work as mobile slide-out menu */
            .fi-sidebar {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                height: 100vh !important;
                width: 280px !important;
                background: white !important;
                z-index: 9999 !important;
                transform: translateX(-100%) !important;
                transition: transform 0.3s ease-in-out !important;
                overflow-y: auto !important;
                box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1) !important;
                display: block !important;
            }
            
            /* Show sidebar when opened */
            .fi-sidebar-open .fi-sidebar,
            .fi-sidebar[data-open="true"],
            [x-data] .fi-sidebar[style*="translateX(0"] {
                transform: translateX(0) !important;
            }
            
            /* Ensure sidebar items are visible */
            .fi-sidebar-nav,
            .fi-sidebar-item,
            .fi-sidebar-item-label,
            .fi-sidebar-group,
            .fi-sidebar-group-items {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            
            /* Show text labels on mobile */
            .fi-sidebar-item-button,
            .fi-sidebar-group-button {
                display: flex !important;
                align-items: center !important;
                gap: 0.75rem !important;
            }
            
            .fi-sidebar-item-label {
                display: inline-block !important;
                white-space: nowrap !important;
            }
            
            /* Backdrop overlay */
            body:has(.fi-sidebar[data-open="true"])::before,
            .fi-sidebar-open::before {
                content: '' !important;
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                bottom: 0 !important;
                background: rgba(0, 0, 0, 0.5) !important;
                z-index: 9998 !important;
                display: block !important;
            }
            
            .fi-layout {
                grid-template-columns: 1fr !important;
            }
            
            .fi-main {
                margin: 0 !important;
                width: 100% !important;
            }
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Tajawal', sans-serif !important;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle mobile sidebar
            if (window.innerWidth <= 1024) {
                const sidebar = document.querySelector('.fi-sidebar');
                const body = document.body;
                
                if (sidebar) {
                    // Monitor Alpine.js state changes
                    const checkSidebarState = () => {
                        const alpineData = sidebar._x_dataStack;
                        if (alpineData && alpineData[0]) {
                            const isOpen = alpineData[0].isOpen;
                            if (isOpen) {
                                sidebar.setAttribute('data-open', 'true');
                                body.classList.add('fi-sidebar-open');
                            } else {
                                sidebar.setAttribute('data-open', 'false');
                                body.classList.remove('fi-sidebar-open');
                            }
                        }
                    };
                    
                    // Watch for changes
                    const observer = new MutationObserver(checkSidebarState);
                    observer.observe(sidebar, {
                        attributes: true,
                        attributeFilter: ['style', 'class', 'x-bind:style']
                    });
                    
                    // Close sidebar when clicking backdrop
                    document.addEventListener('click', function(e) {
                        if (sidebar.getAttribute('data-open') === 'true') {
                            const sidebarRect = sidebar.getBoundingClientRect();
                            const clickX = e.clientX;
                            const clickY = e.clientY;
                            
                            // Check if click is outside sidebar
                            if (clickX < sidebarRect.left || clickX > sidebarRect.right ||
                                clickY < sidebarRect.top || clickY > sidebarRect.bottom) {
                                // Find and click the toggle button to close
                                const toggleBtn = document.querySelector('[x-on\\:click*="isOpen"]');
                                if (toggleBtn) {
                                    toggleBtn.click();
                                }
                            }
                        }
                    });
                    
                    // Initial check
                    setTimeout(checkSidebarState, 100);
                }
            }
        });
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"><?php /**PATH C:\Users\hsakl\OneDrive\Desktop\TeejanAlilemWEB\TeejanResultsDashboard\TeejanResultDashboard\storage\framework\views/80384191302800331a1241ce038062cc.blade.php ENDPATH**/ ?>