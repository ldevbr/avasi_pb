@extends('delivery.layout', ['title' => __("delivery.errors.{$reason}.title")])

@section('content')
    <p class="code">{{ $status }}</p>
    <h1>{{ __("delivery.errors.{$reason}.title") }}</h1>
    <p>{{ __("delivery.errors.{$reason}.message") }}</p>
@endsection
