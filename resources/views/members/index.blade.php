<h2>Members List</h2>

<a href="{{ route('members.create') }}">Add Member</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Flat</th>
</tr>

@foreach($members as $member)
<tr>
    <td>{{ $member->name }}</td>
    <td>{{ $member->email }}</td>
    <td>{{ $member->phone }}</td>
    <td>{{ $member->flat_no }}</td>
</tr>
@endforeach
</table>