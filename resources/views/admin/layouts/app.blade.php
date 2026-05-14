<!DOCTYPE html>
<html lang="en">

<head>
    <title>Chefruntown Admin Dashboard </title>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description"
        content="Mega Able Bootstrap admin template made using Bootstrap 4 and it has huge amount of ready made feature, UI components, pages which completely fulfills any dashboard needs." />
    <meta name="keywords"
        content="bootstrap, bootstrap admin template, admin theme, admin dashboard, dashboard template, admin template, responsive" />
    <meta name="author" content="codedthemes" />
    <!-- Favicon icon -->
    <link rel="icon" href="{{ $dashboard_source }}/images/favicon.ico" type="image/x-icon">
    @include("admin.layouts.includes.style")
</head>

<body>

    {{-- @include("admin.layouts.includes.preloader") --}}
    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
            @include("admin.layouts.includes.headers.index")

            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                    @include("admin.layouts.includes.sidebars.index" , ["activePage" => $activePage ?? "" , "activeGroup" => $activeGroup ?? ""])
                    <div class="pcoded-content">
                        @include("admin.layouts.includes.headers.page_header")
                        @yield('content')
                    </div>

                </div>
            </div>
        </div>
    </div>

    @include("admin.layouts.includes.script")
</body>

</html>
