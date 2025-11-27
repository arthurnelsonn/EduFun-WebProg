@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-5 fw-bold text-center text-dark">Our Writers:</h2>

    <div class="row justify-content-center"> 
        
        @foreach($writers as $writer)
        <div class="col-md-4 mb-5 text-center"> 
            
            <a href="{{ route('writer.detail', $writer->id) }}" class="text-decoration-none text-dark">
                <div class="mx-auto mb-3 position-relative" style="width: 150px; height: 150px;">
                    <img src="{{ asset('images/' . $writer->image) }}" 
                         class="rounded-circle shadow w-100 h-100 object-fit-cover" 
                         alt="{{ $writer->name }}">
                </div>
                
                <h5 class="fw-bold mt-3">{{ $writer->name }}</h5>
                <p class="text-muted">{{ $writer->specialty }}</p>
            </a>

        </div>
        @endforeach

    </div> </div>
@endsection