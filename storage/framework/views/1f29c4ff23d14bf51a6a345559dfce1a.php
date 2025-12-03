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
                right: 0 !important;
                height: 100vh !important;
                width: 280px !important;
                background: white !important;
                z-index: 9999 !important;
                transform: translateX(100%) !important;
                transition: transform 0.3s ease-in-out !important;
                overflow-y: auto !important;
                box-shadow: -2px 0 8px rgba(0, 0, 0, 0.1) !important;
            }
            
            /* Show sidebar when opened */
            .fi-sidebar-open .fi-sidebar,
            .fi-sidebar[data-open="true"] {
                transform: translateX(0) !important;
            }
            
            /* Backdrop overlay */
            .fi-sidebar-open::before {
                content: '' !important;
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                bottom: 0 !important;
                background: rgba(0, 0, 0, 0.5) !important;
                z-index: 9998 !important;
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
                const layout = document.querySelector('.fi-layout');
                
                if (sidebar && layout) {
                    // Add click listener to close sidebar when clicking backdrop
                    layout.addEventListener('click', function(e) {
                        if (e.target === layout && sidebar.getAttribute('data-open') === 'true') {
                            sidebar.setAttribute('data-open', 'false');
                            layout.classList.remove('fi-sidebar-open');
                        }
                    });
                    
                    // Watch for sidebar toggle button clicks
                    const observer = new MutationObserver(function(mutations) {
                        const isOpen = sidebar.style.transform === 'translateX(0px)' || 
                                      sidebar.classList.contains('fi-sidebar-open') ||
                                      !sidebar.hasAttribute('style');
                        
                        if (isOpen) {
                            sidebar.setAttribute('data-open', 'true');
                            layout.classList.add('fi-sidebar-open');
                        }
                    });
                    
                    observer.observe(sidebar, {
                        attributes: true,
                        attributeFilter: ['style', 'class']
                    });
                }
            }
        });
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"><?php /**PATH C:\Users\hsakl\OneDrive\Desktop\TeejanAlilemWEB\TeejanResultsDashboard\TeejanResultDashboard\storage\framework\views/4d9702611a9574dda40a4c1bd89b02c4.blade.php ENDPATH**/ ?>