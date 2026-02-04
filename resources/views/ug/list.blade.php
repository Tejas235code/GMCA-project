@extends('layouts.app')

@section('content')
<div class="record-container">

    <div class="record-header">
        <h2>UG Records</h2>
        <a href="/ug-form" class="add-btn">+ Add New</a>
    </div>

    <table class="record-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Enrollment</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Course</th>
                <th>College</th>
                <th>University</th>
                <th>Score Type</th>
                <th>Score</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($records as $r)
            <tr>
                <td>{{ $r->name }}</td>
                <td>{{ $r->enrollment }}</td>
                <td>{{ $r->mobile }}</td>
                <td>{{ $r->email }}</td>
                <td>{{ $r->course }}</td>
                <td>{{ $r->college }}</td>
                <td>{{ $r->university }}</td>
                <td>{{ $r->score_type }}</td>
                <td>{{ $r->score }}</td>
                <td>
                    <a href="/ug-edit/{{ $r->id }}">Edit</a> |
                    <a href="/ug-delete/{{ $r->id }}" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- 🔥 PAGINATION (FORCED VISIBLE) -->
    <div class="pagination-box">
        {{ $records->links('pagination::simple-bootstrap-4') }}
    </div>

</div>
@endsection
