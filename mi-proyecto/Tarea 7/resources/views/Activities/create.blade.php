<h2>Add Activity</h2>

<form action="{{ route('activities.store') }}" method="POST">
    @csrf

    <!-- Relación con la materia -->
    <input type="hidden" name="subject_id" value="{{ $subject_id }}">

    <div>
        <label>Type:</label>
        <input type="text" name="type" placeholder="Homework, Exam..." required>
    </div>

    <div>
        <label>Grade:</label>
        <input type="number" step="0.01" name="grade">
    </div>

    <div>
        <label>Date:</label>
        <input type="date" name="date" required>
    </div>

    <div>
        <label>Notes (optional):</label>
        <textarea name="notes"></textarea>
    </div>

    <button type="submit">Save Activity</button>
</form>

<br>

<a href="{{ url()->previous() }}">Back</a>