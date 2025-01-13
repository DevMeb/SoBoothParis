@extends('app')

@section('title', 'SoBoothParis - Devis')

@section('content')
<blog :posts='@json($articles)'></blog>
@endsection