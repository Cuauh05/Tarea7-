<h2>Edit Activity</h2>

<form action="{{ route('activities.update', $activity->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="type" value="{{ $activity->type }}">
    <input type="number" step="0.01" name="grade" value="{{ $activity->grade }}">
    <input type="date" name="date" value="{{ $activity->date }}">
    <textarea name="notes">{{ $activity->notes }}</textarea>

    <button type="submit">Update</button>
</form>