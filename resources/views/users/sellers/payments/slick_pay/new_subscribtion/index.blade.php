@extends('layouts.users.dashboard.app')

@section('title')
    {{ __('dashboard.pay_via_slick_pay_title') }}
@endsection

@section('sidbar')
    @include('users.sellers.components.sidbar.sidbar')
@endsection

@section('navbar')
    @include('users.sellers.components.navbar.navbar')
@endsection

@section('content')
    @include('users.sellers.components.content.payments.slick_pay.new_subscribtion.index')
@endsection
