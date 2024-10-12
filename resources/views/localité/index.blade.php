@extends('app')

@section('title', 'Nos localités')

@section('content')
    <list :localités='@json($localités)'></list>
@endsection
