@extends("layouts.app" , ["activeGroup" => "orders" , "activePage" => $query["status"] ?? "" , "page_header" => [
    "title" => "Orders",
    "subtitle" => $pageTitle,
]])
@section('content')
    <div class="pcoded-inner-content">
        <!-- Main-body start -->
        <div class="main-body">
            <div class="page-wrapper">
                <!-- Page-body start -->
                <div class="page-body">
                    <!--  project and team member start -->
                    <div class="">
                        <div class="card table-card">
                            <div class="card-header">
                                <h5>{{ $pageTitle ?? "Orders" }}</h5>
                                <div class="card-header-right">
                                    <ul class="list-unstyled card-option">
                                        <li><i class="fa fa fa-wrench open-card-option"></i></li>
                                        <li><i class="fa fa-window-maximize full-card"></i></li>
                                        <li><i class="fa fa-minus minimize-card"></i></li>
                                        <li><i class="fa fa-refresh reload-card"></i></li>
                                        <li><i class="fa fa-trash close-card"></i></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-block">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Dish Name</th>
                                                <th>Status</th>
                                                <th>As At</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($orderItems as $orderItem)
                                                @php
                                                $dish = $orderItem->dish;
                                                $chef = $dish->chef;
                                                $stages = $orderItem->getStages($role);
                                                $currentStage = $orderItem->currentStage($role);
                                                @endphp
                                                <tr>
                                                    <td>
                                                        
                                                        <div class="d-inline-block align-middle">
                                                            <img src="{{ $dish->defaultImage() }}" alt="user image"
                                                                class="img-40 align-top m-r-15">
                                                            <div class="d-inline-block">
                                                                <h6>{{ $dish->name }}</h6>
                                                                <p class="text-muted m-b-0">{{ $chef->getFullName() }}</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $currentStage['label'] ?? 'N/A' }}</td>
                                                    <td>{{ $currentStage['timestamp'] ?? 'N/A' }}</td>
                                                    <td class="text-center">
                                                        @if ($pickupStatus == $orderItem->status)
                                                            <a href="{{ route('delivery_agent.orders.mark.picked_up', $orderItem->id) }}"
                                                                class="btn btn-warning text-dark btn-sm">
                                                                Pick Up
                                                            </a>
                                                        @elseif($deliverStatus == $orderItem->status)
                                                            <a href="#"  data-toggle="modal" data-target="#mark_delivered_{{ $orderItem->id }}"
                                                                class="btn btn-success btn-sm">
                                                                Mark As Delivered
                                                            </a>
                                                            @include("delivery_agent.fragments.modals.order_mark_delivered" , ["id" =>
                                                            "mark_delivered_$orderItem->id" , "orderItem" => $orderItem ])
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <!-- Button trigger modal -->
                                                        <button type="button" class="btn btn-info btn-sm"
                                                            data-toggle="modal"
                                                            data-target="#view_progress_{{ $orderItem->id }}">
                                                            <i class="fa fa-eye"></i>
                                                        </button>
                                                        @include("delivery_agent.fragments.modals.order_progress" , ["id" =>
                                                        "view_progress_$orderItem->id" , "orderItem" => $orderItem ,
                                                        "stages" => $stages])
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <div class="d-flex justify-content-center">
                                        {!! $orderItems->links() !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Page-body end -->
            </div>
            <div id="styleSelector"> </div>
        </div>
    </div>
@stop
