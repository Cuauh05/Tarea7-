<h1>{{ $subject->name }}</h1>

<a href="{{ route('activities.create', $subject->id) }}">
    Add Activity
</a>

<table border="1">
    <tr>
        <th>Type</th>
        <th>Grade</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    @foreach($activities as $activity)
        <tr>
            <td>{{ $activity->type }}</td>
            <td>{{ $activity->grade }}</td>
            <td>{{ $activity->date }}</td>
            <td>
                <a href="{{ route('activities.edit', $activity->id) }}">Edit</a>

                <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>