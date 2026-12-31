@extends('auth.layouts.desk', ['audience' => 'admin'])
@section('title', 'Signed out')
@section('preview') @include('auth.includes.preview_companies') @endsection

@section('content')
    <h1>You are signed out</h1>
    <p class="auth-lead">Close the browser if you are on a shared computer.</p>
    <a class="auth-submit is-link" href="{{ route('admin.login') }}">Sign in again</a>
@endsection
