@extends('tenant_tallermoto.landing.layouts.app')

@section('titulo', 'App móvil - ' . ($empresa->nombre_comercial ?: ($empresa->razon_social ?? 'Taller')))

@section('content')

    @include('tenant_tallermoto.landing.sections.navbar')

    @include('tenant_tallermoto.landing.sections.app_page')

    @include('tenant_tallermoto.landing.sections.footer')

@endsection
