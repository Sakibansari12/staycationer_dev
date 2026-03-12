<?php
    $appVersion = "1.0.0";
    $pagename = strtolower(basename($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staycationer : Exclusive homes</title>
     <link rel="shortcut icon" type="image/png" href="{{ asset('assets/pms/images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/website/css/app.css') }}?v=<?php echo $appVersion; ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
   <div class="wrapper clearfix">
        <main class="main clearfix">
            <div class="header-wrapper">
                @include('website.layouts.landing.header') 
                   @yield('content')  
                @include('website.layouts.landing.footer') 
                <footer class="landing-footer">
                    <div class="container-fluid">
                        <div class="row justify-content-between align-items-center">
                            <div class="col">
                                <span>© 2025 Staycationer | Designed by <a href="https://iws.in/">IWS</a></span>
                            </div>

                            <div class="col-auto">
                            <a href="javascript:void(0);" class="back-to-top"><span class="icon-arrow-thin-up"></span> <b>Back to top</b></a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </main>
        
    </div>
    
    
    
    <script src="{{ asset('assets/website/js/app.js') }}?v=1.0.0"></script>
    <script src="{{ asset('assets/website/js/hamburger.js') }}?v=1.0.0"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
        })
    </script>
    
    </body>
    </html>