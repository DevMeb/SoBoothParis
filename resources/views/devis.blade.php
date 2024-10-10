@extends('app')

@section('title', 'SoBoothParis - Devis')

@section('content')
    <home-devis jwt-token="{{ $jwt }}"></home-devis>
@endsection
