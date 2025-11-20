@extends('layouts.admin')
@section('conteudo')

    <h4>Bem-vinda, {{Auth::user()->name}}, hoje é {{ date('d/m/Y')}}</h4>
    


@endsection