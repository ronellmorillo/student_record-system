@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h3 mb-3">Edit Student</h1>
            <p class="text-muted">Update the details for {{ $student->full_name }}.</p>

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')
                @include('students._form', ['submitLabel' => 'Update Student'])
            </form>
        </div>
    </div>
@endsection
