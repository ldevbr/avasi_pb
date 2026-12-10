@extends('delivery.layout', ['title' => $siteName, 'noindex' => $noindex])

@section('content')
    <h1>{{ $siteName }}</h1>
    <p>{{ __('delivery.under_construction') }}</p>
@endsection
