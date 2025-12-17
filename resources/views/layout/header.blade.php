<header>
    <nav class="navbar bg-dark p-3">
        <h2 class="navbar-brand text-white">Job Management System</h2>
        <ul class="nav">
            @if (auth()->user()->role == 'Admin' || auth()->user()->role == 'Client' )
                <li class="nav-item">
                    <a href="{{route('joblist.index')}}" class="nav-link text-white">Job list</a>
                </li>
                <li class="nav-item">
                    <a href="{{route('joblist.create')}}" class="nav-link text-white">Job entry</a>
                </li>

                <li class="nav-item">
                    <a href="{{route('softdeleted')}}" class="nav-link text-white">Trashed</a>
                </li>
            @endif
            @if (auth()->user()->role == 'Freelancer' || auth()->user()->role == 'Admin' )
                <li class="nav-item">
                    <a href="{{route('bid.create')}}" class="nav-link text-white">Bid</a>
                </li>
                <li class="nav-item">
                    <a href="{{route('freelancerIndex')}}" class="nav-link text-white">Freelancer List</a>
                </li>
            @endif
            @if (auth()->user()->role == 'Admin')
                <li class="nav-item">
                    <a href="{{route('joblist_export')}}" class="nav-link text-white">Joblist</a>
                </li>
            @endif
        </ul>
    </nav>
</header>
