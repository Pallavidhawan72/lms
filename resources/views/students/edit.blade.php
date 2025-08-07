@extends('layouts/admin')
@section('content')
<h1>
Update Student Profile
</h1>
<form action="{{ route('students.update', $student -> id) }}" method="POST">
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
@method('PUT')
<div>
<label for="fname">First Name</label>
<input type="text" id="fname" name="fname" value="{{
$student -> fname }}">
</div>
<div class="mb-3">
<label for="lname">Last Name</label>
<input type="text" id="lname" name="lname" value="{{
$student -> lname }}">
</div>
<div>
<label for="email">Email</label>
<input type="email" id="email" name="email" value="{{
$student -> email }}">
@error('email')
        <span class="text-danger" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
</div>
<button type="submit">Submit</button>
</form>
@endsection