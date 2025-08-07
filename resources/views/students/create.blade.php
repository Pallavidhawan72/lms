@extends('layouts/admin')
@section('content')
<h1>
    Add a Student Profile
</h1>
<form action="{{ route('students.store') }}" method="post">
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    {{ csrf_field() }}
    <div>
        <label for="fname">First Name</label>
        <input type="text" id="fname" name="fname">
    </div>
    <div>
        <label for="lname">Last Name</label>
        <input type="text" id="lname" name="lname">
    </div>
    <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email">
        @error('email')
        <span class="text-danger" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>
    <button type="submit">Submit</button>
</form>
@endsection