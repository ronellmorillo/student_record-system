@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h3 mb-3">Add Student</h1>
            <p class="text-muted">Fill out the form below to create a new student record.</p>

            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                @include('students._form', ['submitLabel' => 'Save Student'])
            </form>
        </div>
    </div>
@endsection
