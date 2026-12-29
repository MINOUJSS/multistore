@extends('layouts.admins.app')

@section('title')
    إدارة الزبائن المحظورين
@endsection

@section('sidebar')
    @include('admins.admin.components.sidbar.sidbar')
@endsection

@section('navbar')
    @include('admins.admin.components.navbar.navbar')
@endsection

@section('content')
    @include('admins.admin.components.content.blocked_customers.index')
@endsection
