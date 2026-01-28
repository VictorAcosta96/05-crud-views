@extends('layouts.app')

@section('content')
<h2>Create note</h2>
<a href="{{route('note.index')}}">Back</a>
<form action="{{route('note.store')}}" method="POST">
    @csrf
    <div>
        <label for="title">Title</label>
        <input type="text" id="title" name="title">
        <br>
        @error('title')
            <p style="color:red">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="description">Description</label>
        <input id="description" name="description"></input>
          @error('description')
            <p style="color:red">{{ $message }}</p>
          @enderror
    </div>
    <div>
        <input type="submit" value="Save">
    </div>
</form>
@endsection
