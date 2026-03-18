<h1>Subjects</h1>

<a href="{{ route('subjects.create') }}">Add Subject</a>

<ul>
    @foreach($subjects as $subject)
        <li>
            <a href="{{ route('subjects.show', $subject->id) }}">
                {{ $subject->name }}
            </a>
        </li>
    @endforeach
</ul>