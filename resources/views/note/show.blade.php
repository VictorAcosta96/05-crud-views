@extends('layouts.app')

@section('content')
<div>
    <h2>Note detail</h2>
    <a href="{{route('note.index')}}">Back</a>
    <h2>{{$note->title}}</h2>
    <p>{{ $note->description }}</p>
</div>
@endsection
