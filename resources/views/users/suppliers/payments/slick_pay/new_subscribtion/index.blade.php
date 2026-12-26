@extends('layouts.users.dashboard.app')

@section('title')
    {{ __('dashboard.pay_via_slick_pay_title') }}
@endsection

@section('sidbar')
    @include('users.suppliers.components.sidbar.sidbar')
@endsection

@section('navbar')
    @include('users.suppliers.components.navbar.navbar')
@endsection

@section('content')
    @include('users.suppliers.components.content.payments.slick_pay.new_subscribtion.index')
@endsection
