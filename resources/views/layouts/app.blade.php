<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ !empty($metaTitle ?? "") ? "$metaTitle |" : "" }} Chefruntown Panel</title>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description"
        content="Chefruntown" />
    <meta name="keywords"
        content="Chefruntown" />
    <meta name="author" content="COnfidence Ugolo & Tope Olotu" />
    <!-- Favicon icon -->
    <link rel="icon" href="{{ $favicon_img }}" type="image/x-icon">
    @include("layouts.includes.style")
</head>

<body>

    {{-- @include("layouts.includes.preloader") --}}
    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
            @include("layouts.includes.headers.index")

            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                    @include("layouts.includes.sidebars.index" , ["activePage" => $activePage ?? "" , "activeGroup" => $activeGroup ?? ""])
                    <div class="pcoded-content">
                        @include("layouts.includes.headers.page_header")
                        @include("layouts.includes.flash_message");
                        @yield('content')
                    </div>

                </div>
            </div>
        </div>
    </div>

    @include("layouts.includes.script")
</body>

</html>
