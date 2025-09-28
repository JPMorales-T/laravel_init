@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')

@section('content')
<h4>Home Page</h4>

<p>este contendio es publico</p>
@role('admin')
<p>rol admin</p>
@endrole
@role('escritor')
<p>rol escritor</p>
@endrole
@endsection
