<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem POS Caffe Lantai Bumi - Kelola inventaris dan transaksi dengan mudah">
    <meta name="author" content="Caffe Lantai Bumi">

    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?>POS Caffe Lantai Bumi</title>

    <!-- Coffee Shop Theme Colors -->
    <style>
        :root {
            --primary-brown: #8B4513;
            --light-brown: #A0522D;
            --cream-bg: #FFF8E7;
            --warm-white: #FAF3E0;
            --gold: #D4AF37;
            --dark-gold: #B8860B;
        }

        body {
            background-color: var(--cream-bg) !important;
            color: #5D4037;
        }

        /* Customize SB Admin 2 untuk tema coffee shop */
        .bg-gradient-primary {
            background: linear-gradient(180deg, var(--primary-brown) 0%, var(--light-brown) 100%) !important;
        }

        .sidebar {
            background: linear-gradient(180deg, var(--primary-brown) 0%, #5D2906 100%) !important;
        }

        .sidebar .nav-item .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }

        .sidebar .nav-item .nav-link:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border-left: 3px solid var(--gold);
        }

        .sidebar .nav-item .nav-link.active {
            background: rgba(255, 255, 255, 0.15) !important;
            color: white !important;
            border-left: 3px solid var(--gold);
        }

        .sidebar .nav-item .nav-link i {
            color: var(--gold) !important;
        }

        .sidebar-brand {
            background: rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }

        .sidebar-brand-icon {
            background: linear-gradient(135deg, var(--gold) 0%, var(--dark-gold) 100%);
            color: var(--primary-brown);
        }

        .sidebar-brand-text {
            color: var(--gold) !important;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .topbar {
            border-bottom: 2px solid var(--gold);
            background: linear-gradient(90deg, var(--warm-white) 0%, #FFFFFF 100%) !important;
        }

        .btn-primary {
            background-color: var(--primary-brown) !important;
            border-color: var(--primary-brown) !important;
        }

        .btn-primary:hover {
            background-color: var(--light-brown) !important;
            border-color: var(--light-brown) !important;
        }

        .card {
            border: 1px solid rgba(139, 69, 19, 0.1);
            box-shadow: 0 0.15rem 1.75rem 0 rgba(139, 69, 19, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--light-brown) 100%) !important;
            color: white !important;
            border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        }

        .alert-warning {
            background-color: #FFF3E0;
            border-color: #FFB74D;
            color: #5D4037;
        }

        .table thead th {
            background-color: var(--warm-white);
            color: var(--primary-brown);
            border-bottom: 2px solid var(--gold);
        }

        /* Custom scrollbar untuk tema coffee shop */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--warm-white);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gold);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--dark-gold);
        }
    </style>

    <!-- Custom fonts for this template -->
    <link href="sb-admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="sb-admin/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- DATATABLES BS 4 -->
    <link rel="stylesheet" href="sb-admin/vendor/datatables/dataTables.bootstrap4.css" />

    <!-- Bootstrap core JavaScript -->
    <script src="sb-admin/vendor/jquery/jquery.min.js"></script>
    <script src="sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript -->
    <script src="sb-admin/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages -->
    <script src="sb-admin/js/sb-admin-2.min.js"></script>

    <?php if (function_exists('csrf_get_token')): ?>
        <script>
            window.csrfToken = '<?php echo htmlspecialchars(csrf_get_token(), ENT_QUOTES, 'UTF-8'); ?>';

            // CSRF token untuk AJAX requests
            $(document).ajaxSend(function (event, xhr, settings) {
                if (window.csrfToken && !/^(GET|HEAD|OPTIONS|TRACE)$/i.test(settings.type)) {
                    xhr.setRequestHeader("X-CSRF-Token", window.csrfToken);
                }
            });
        </script>
    <?php endif; ?>

    <!-- Coffee Shop Custom JavaScript -->
    <script>
        // Theme initialization
        $(document).ready(function () {
            // Set favicon dinamis
            if (!$('link[rel="icon"]').length) {
                $('head').append('<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>☕</text></svg>">');
            }

            // Add coffee shop theme class to body
            $('body').addClass('coffee-shop-theme');

            // Update page title jika ada data toko
            <?php if (isset($toko) && !empty($toko['nama_toko'])): ?>
                document.title = document.title.replace('POS Caffe Lantai Bumi', '<?php echo $toko["nama_toko"]; ?>');
            <?php endif; ?>

            // Smooth transitions
            $('.nav-link, .btn, .dropdown-item').on('click', function () {
                $(this).addClass('active-transition');
                setTimeout(() => {
                    $(this).removeClass('active-transition');
                }, 300);
            });
        });

        // Coffee shop notification style
        function showCoffeeNotification(message, type = 'info') {
            const colors = {
                'success': '#2E7D32',
                'error': '#C62828',
                'warning': '#F57C00',
                'info': '#8B4513'
            };

            const icon = {
                'success': 'check-circle',
                'error': 'exclamation-circle',
                'warning': 'exclamation-triangle',
                'info': 'info-circle'
            };

            // Buat notifikasi custom
            const notification = $('<div class="coffee-notification"></div>')
                .html(`<i class="fas fa-${icon[type]}"></i> ${message}`)
                .css({
                    'position': 'fixed',
                    'top': '20px',
                    'right': '20px',
                    'background': colors[type],
                    'color': 'white',
                    'padding': '15px 20px',
                    'border-radius': '5px',
                    'box-shadow': '0 4px 12px rgba(0,0,0,0.15)',
                    'z-index': '9999',
                    'display': 'flex',
                    'align-items': 'center',
                    'gap': '10px',
                    'animation': 'slideInRight 0.3s ease-out'
                })
                .appendTo('body');

            setTimeout(() => {
                notification.animate({ right: '-100%' }, 300, function () {
                    $(this).remove();
                });
            }, 3000);
        }

        // Animation CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from { right: -100%; }
                to { right: 20px; }
            }
            
            .active-transition {
                transition: all 0.3s ease !important;
            }
            
            .coffee-shop-theme .form-control:focus {
                border-color: #8B4513 !important;
                box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25) !important;
            }
            
            .coffee-shop-theme .page-item.active .page-link {
                background-color: #8B4513 !important;
                border-color: #8B4513 !important;
            }
            
            .coffee-shop-theme .dropdown-menu {
                border: 1px solid rgba(139, 69, 19, 0.1) !important;
                box-shadow: 0 0.5rem 1rem rgba(139, 69, 19, 0.15) !important;
            }
        `;
        document.head.appendChild(style);
    </script>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">