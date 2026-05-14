<!--title-bar start-->
<section class="title-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="left-title-text">
                <h3>{{ $title ?? '' }}</h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="right-title-text">  
                    <ul>
                        <li class="breadcrumb-item"><a href="{{ route('homepage') }}">Home</a></li>
                        <li class="breadcrumb-item {{ isset($thirdTitle) ? '' : 'actve' }}" aria-current="page">{{ $seccondTitle ?? '' }}</li>
                        @if(isset($thirdTitle))
                        <li class="breadcrumb-item active" aria-current="page">{{ $thirdTitle ?? '' }}</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--title-bar end-->	