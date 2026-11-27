
<!doctype html>
<html class="fixed js flexbox flexboxlegacy no-touch csstransforms csstransforms3d no-overflowscrolling webkit chrome win js no-mobile-device custom-scroll sidebar-left-collapsed">

<head>

    <!-- Basic -->
    <meta charset="UTF-8">

    <title>MFI | Tax - Memon Fabrication & Installation</title>

    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.png">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <!-- Web Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="/assets/vendor/bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="/assets/vendor/animate/animate.compat.css">
    <link rel="stylesheet" href="/assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" href="/assets/vendor/boxicons/css/boxicons.min.css">
    <link rel="stylesheet" href="/assets/vendor/magnific-popup/magnific-popup.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

    <link rel="stylesheet" href="/assets/vendor/datatables/media/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="/assets/vendor/select2/css/select2.css">
    <link rel="stylesheet" href="/assets/vendor/select2-bootstrap-theme/select2-bootstrap.min.css">
    <link rel="stylesheet" href="/assets/vendor/bootstrap-multiselect/css/bootstrap-multiselect.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="/assets/css/theme.css">

    <!-- Skin CSS -->
    <link rel="stylesheet" href="/assets/css/skins/default.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/custom.css">


    <!-- MFI CUSTOM DESIGN -->
    <style>

        :root {
            --mfi-primary: #17365D;
            --mfi-primary-light: #244F7D;
            --mfi-secondary: #bfe3d0;
            --mfi-background: #f4f7fb;
            --mfi-text: #26364a;
            --mfi-border: #e5eaf1;
        }

        /* General */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--mfi-background);
            color: var(--mfi-text);
        }

        /* Sidebar Logo */
        .sidebar-logo {
            width: 45%;
            max-width: 160px;
            height: auto;
            object-fit: contain;
        }

        /* Content Spacing */
        .cust-pad,
        .home-cust-pad {
            padding-top: 0;
        }

        @media (min-width: 768px) {

            .cust-pad {
                padding: 85px 24px 20px;
            }

            .home-cust-pad {
                padding: 65px 20px 20px;
            }

            .sidebar-logo {
                width: 55%;
            }
        }

        /* Headings */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            color: var(--mfi-primary);
        }

        /* Buttons */
        .btn {
            border-radius: 7px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            transition: all .25s ease;
        }

        .btn-primary {
            background-color: var(--mfi-primary);
            border-color: var(--mfi-primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--mfi-primary-light);
            border-color: var(--mfi-primary-light);
            transform: translateY(-1px);
        }

        /* Form Controls */
        .form-control,
        .form-select {
            border-radius: 7px;
            border: 1px solid var(--mfi-border);
            box-shadow: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--mfi-primary-light);
            box-shadow: 0 0 0 3px rgba(23, 54, 93, .09);
        }

        /* Cards */
        .card {
            border: 1px solid var(--mfi-border);
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(25, 45, 75, .045);
        }

        /* Tables */
        table thead th {
            background-color: #f1f5fa;
            color: var(--mfi-primary);
            font-weight: 600;
        }

        /* Loader */
        #loader {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, .92);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            backdrop-filter: blur(3px);
        }

        #loader.hidden {
            display: none;
        }

        /* Session Timeout Modal */
        #timeoutModal {
            display: none;
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 25, 45, .65);
            backdrop-filter: blur(5px);
            z-index: 100000;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        #timeoutModal .timeout-box {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 35px 30px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 20px 70px rgba(0, 0, 0, .2);
            animation: timeoutFade .3s ease;
        }

        #timeoutModal .timeout-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            background: #edf3fa;
            color: var(--mfi-primary);
            border-radius: 50%;
            font-size: 28px;
        }

        #timeoutModal h4 {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        #timeoutModal p {
            color: #778397;
            font-size: 13px;
            margin-bottom: 25px;
        }

        #timeoutModal .btn {
            padding: 10px 18px;
            margin: 4px;
        }

        @keyframes timeoutFade {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mobile Responsive */
        @media (max-width: 767px) {

            .cust-pad,
            .home-cust-pad {
                padding: 10px;
            }

            #timeoutModal .timeout-box {
                padding: 28px 20px;
            }

        }

    </style>

</head>


<body>


    <!-- SESSION TIMEOUT MODAL -->
    <div id="timeoutModal">

        <div class="timeout-box">

            <div class="timeout-icon">
                <i class="fas fa-clock"></i>
            </div>

            <h4>Session About to Expire</h4>

            <p>
                Your session is inactive.
                Would you like to continue working in MFI Tax?
            </p>

            <button class="btn btn-primary modal-dismiss" id="continueSession">
                <i class="fas fa-check-circle me-1"></i>
                Yes, Continue
            </button>

            <button class="btn btn-outline-danger" id="logoutSession">
                <i class="fas fa-sign-out-alt me-1"></i>
                Logout
            </button>

        </div>

    </div>


    <!-- YOUR EXISTING BODY CONTENT STARTS HERE -->


</body>
</html>
