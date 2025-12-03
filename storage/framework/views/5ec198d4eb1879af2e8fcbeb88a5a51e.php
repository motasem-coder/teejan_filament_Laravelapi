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
            /* Make sidebar work as mobile slide-out menu from right */
            .fi-sidebar {
                position: fixed !important;
                top: 0 !important;
                right: 0 !important;
                height: 100vh !important;
                width: 280px !important;
                background: #1a1a1a !important;
                z-index: 9999 !important;
                transform: translateX(100%) !important;
                transition: transform 0.3s ease-in-out !important;
                overflow-y: auto !important;
                box-shadow: -2px 0 8px rgba(0, 0, 0, 0.3) !important;
                display: block !important;
            }
            
            /* Close button for sidebar */
            .fi-sidebar::before {
                content: '×' !important;
                position: sticky !important;
                top: 0 !important;
                right: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                width: 40px !important;
                height: 40px !important;
                margin: 10px 10px 0 auto !important;
                background: rgba(255, 255, 255, 0.1) !important;
                color: white !important;
                font-size: 32px !important;
                line-height: 1 !important;
                border-radius: 6px !important;
                cursor: pointer !important;
                z-index: 10000 !important;
                transition: background 0.2s ease !important;
            }
            
            .fi-sidebar::before:hover {
                background: rgba(255, 255, 255, 0.2) !important;
            }
            
            /* Show sidebar when opened */
            .fi-sidebar[style*="translateX(0px)"],
            .fi-sidebar[data-open="true"] {
                transform: translateX(0) !important;
            }
            
            /* Dark theme for sidebar items */
            .fi-sidebar * {
                color: white !important;
            }
            
            .fi-sidebar-nav,
            .fi-sidebar-item,
            .fi-sidebar-item-label,
            .fi-sidebar-group,
            .fi-sidebar-group-items {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            
            /* Sidebar items styling */
            .fi-sidebar-item-button,
            .fi-sidebar-group-button {
                display: flex !important;
                align-items: center !important;
                gap: 0.75rem !important;
                color: white !important;
            }
            
            .fi-sidebar-item-button:hover,
            .fi-sidebar-group-button:hover {
                background: rgba(255, 255, 255, 0.1) !important;
            }
            
            .fi-sidebar-item-label {
                display: inline-block !important;
                white-space: nowrap !important;
                color: white !important;
            }
            
            /* Icons in sidebar */
            .fi-sidebar svg {
                color: white !important;
            }
            
            /* Backdrop overlay - only when sidebar is open */
            body:has(.fi-sidebar[data-open="true"])::before {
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
                    // Initially hide sidebar
                    sidebar.setAttribute('data-open', 'false');
                    
                    // Watch for style changes (when Alpine.js opens sidebar)
                    const observer = new MutationObserver(function(mutations) {
                        mutations.forEach(function(mutation) {
                            if (mutation.attributeName === 'style') {
                                const transform = sidebar.style.transform;
                                if (transform && transform.includes('translateX(0px)')) {
                                    sidebar.setAttribute('data-open', 'true');
                                } else if (transform && transform.includes('translateX(100%)')) {
                                    sidebar.setAttribute('data-open', 'false');
                                }
                            }
                        });
                    });
                    
                    observer.observe(sidebar, {
                        attributes: true,
                        attributeFilter: ['style']
                    });
                    
                    // Function to close sidebar
                    const closeSidebar = function() {
                        const toggleBtn = document.querySelector('[x-on\\:click*="isOpen"]') || 
                                         document.querySelector('button[aria-label*="sidebar"]') ||
                                         document.querySelector('[aria-label*="قائمة"]');
                        if (toggleBtn) {
                            toggleBtn.click();
                        }
                    };
                    
                    // Close sidebar when clicking the X button (::before pseudo-element)
                    sidebar.addEventListener('click', function(e) {
                        const rect = sidebar.getBoundingClientRect();
                        const clickX = e.clientX - rect.left;
                        const clickY = e.clientY - rect.top;
                        
                        // Check if click is in the top-right area (close button area)
                        if (clickX > rect.width - 60 && clickY < 60) {
                            closeSidebar();
                        }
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
                                closeSidebar();
                            }
                        }
                    });
                }
            }
        });
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"><?php /**PATH C:\Users\hsakl\OneDrive\Desktop\TeejanAlilemWEB\TeejanResultsDashboard\TeejanResultDashboard\storage\framework\views/a087ffc04d748297cbffa8c1b29074d3.blade.php ENDPATH**/ ?>