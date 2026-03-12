@extends('website.layouts.app')
@section('content')
<div class="breadcrum">
        <div class="container-fluid">
            <ul>
                <li><a href="{{route('index')}}">Home</a></li>
                <li>Refund & Cancellation Policy </li>
            </ul>
    </div>
</div>
<section class="section section-terms pb-0">
    <div class="container-fluid">
        <div class="row">
            <h2>{{ $terms->title }}</h2>
            <div class="col-12 mt-4">
            {!! $terms->cancellation_policy !!}
            </div>
        </div>
    </div>
</section>
@endsection