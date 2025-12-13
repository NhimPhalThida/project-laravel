@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Delete Teacher</h1>

    <div class="alert alert-warning">
        Are you sure you want to delete teacher:
        <strong>{{ $teacher->full_name }}</strong> ({{ $teacher->tel }})?
    </div>

    <form action="{{ route('teachers.destroy', $teacher->tid) }}" method="POST">
        @csrf
        @method('DELETE')

        <button class="btn btn-danger">Yes, Delete</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
