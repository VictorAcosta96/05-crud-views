@extends('layouts.app')

@section('content')
    <div >
        <h1>Edit Note</h1>
        <a href="{{route('note.index')}}">Back</a>
        <form action="{{ route('note.update', $note->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label for="title">Title</label>
                <input type="text" name="title" id="title" value="{{ $note->title }}" >
                @error('title')
                <p style="color:red">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <input name="description" id="description" value="{{ $note->description }}" />
                @error('description')
                 <p style="color:red">{{ $message }}</p>
                @enderror
            </div>
            <button>Update Note</button>
        </form>
    </div>
@endsection
