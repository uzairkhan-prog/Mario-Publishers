@extends('layouts.master')

@section('content')
<style>
    .error-page h1,
    .error-page a {
        margin: 0;
        padding: 0;
        text-decoration: none;
    }

    .error-page.section {
        margin: 0;
        padding: 0;
        text-align: center;
        background-color: #e2d6d3;
        padding: 0 0 3rem;
    }

    .error-page.section .error {
        font-size: 150px;
        font-weight: bold;
        color: #e52e26;
        text-shadow:
            1px 1px 1px #f6bf2f,
            2px 2px 1px #f6bf2f,
            3px 3px 1px #f6bf2f,
            4px 4px 1px #f6bf2f,
            5px 5px 1px #f6bf2f,
            6px 6px 1px #f6bf2f,
            7px 7px 1px #f6bf2f,
            8px 8px 1px #f6bf2f,
            25px 25px 8px rgba(0, 0, 0, 0.2);
    }

    .error-page .page {
        margin: 0 0 2rem 0;
        font-size: 20px;
        font-weight: 600;
        color: #444;
    }

    .error-page .back-home:hover {
        background: #f6bf2f !important;
        color: #000000 !important;
        border: 1px solid #f6bf2f !important;
    }
</style>
<div class="section error-page">
    <h1 class="error">404</h1>
    <div class="page">Ooops!!! The page you are looking for is not found</div>
    <a href="{{ url('/') }}" class="btn btn-primary py-3 px-4 btn-custom back-home">
        <i class="fa fa-arrow-left"></i>
        Back to Home
    </a>
</div>
@endsection