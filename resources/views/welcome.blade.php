<h1>Hellow orldwas</h1>
{{-- {{ route }}  untuk href advanced --}}
<a href="{{ route('feature') }}">click saya untuk berpindah</a>

<p>Data user</p>
<ul>
    @foreach ($users as $user)
        <li>
            <a href="{{ route('users.show'), $user->id }}">{{ $user->name }}</a>
        </li>
    @endforeach
</ul>
