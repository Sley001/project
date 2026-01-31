@extends('layouts.app')

@section('title','Patients')

@section('content')
<h2>Patients</h2>
<a class="btn" href="{{ route('patients.create') }}">+ New Patient</a>

<table style="margin-top:10px">
  <tr>
    <th>Code</th><th>Name</th><th>Gender</th><th>Phone</th><th>Action</th>
  </tr>
  @foreach($patients as $p)
  <tr>
    <td>{{ $p->code }}</td>
    <td>{{ $p->full_name }}</td>
    <td>{{ $p->gender }}</td>
    <td>{{ $p->phone }}</td>
    <td>
      <a class="btn" href="{{ route('patients.edit',$p) }}">Edit</a>
      <form method="POST" action="{{ route('patients.destroy',$p) }}" style="display:inline">
        @csrf @method('DELETE')
        <button class="btn" onclick="return confirm('Delete?')">Delete</button>
      </form>
    </td>
  </tr>
  @endforeach
</table>

<div style="margin-top:10px">{{ $patients->links() }}</div>
@endsection
