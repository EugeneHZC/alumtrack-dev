<aside id="sidebar"
    class="min-w-[250px] h-screen max-w-[300px] w-[20%] z-40 flex flex-col border-r py-8 px-5 bg-slate-900 text-slate-100 fixed md:sticky -translate-x-full md:translate-x-0 top-0 left-0 transition duration-300">
    <div class="flex gap-2 items-center gap-3">
        <div class="bg-indigo-500 text-white rounded-2xl p-6 w-10 h-10 inline-flex text-md justify-center items-center mb-4">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <h1 class="text-2xl font-bold mb-5">AlumTrack</h1>
    </div>

    <hr class="mb-5 border-indigo-700">

    <nav id="sidenav" class="flex flex-col justify-between flex-1 pb-0">
        <ul>
            @if (auth()->user()->hasRoles(['Admin', 'Lecturer']))
                <li class="nav-link {{ request()->routeIs('dashboard') ? 'active-nav-link' : '' }}">
                    <i class="fa-solid fa-chart-simple"></i><a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
            @endif
            <li class="nav-link {{ request()->routeIs('education_history') ? 'active-nav-link' : '' }}">
                <i class="fa-solid fa-graduation-cap"></i><a href="{{ route('education_history') }}">Education History</a>
            </li>
            @if (auth()->user()->hasRoles(['Admin', 'Lecturer']))
                <li class="nav-link {{ request()->routeIs('education_verification') ? 'active-nav-link' : '' }}">
                    <i class="fa-solid fa-circle-check"></i><a href="{{ route('education_verification') }}">Education Verification</a>
                </li>
            @endif
            <li class="nav-link {{ request()->routeIs('employment_journey') ? 'active-nav-link' : '' }}">
                <i class="fa-solid fa-briefcase"></i><a href="{{ route('employment_journey') }}">Employment Journey</a>
            </li>
            <li class="nav-link {{ request()->routeIs('alumni_directory') ? 'active-nav-link' : '' }}">
                <i class="fa-solid fa-users"></i><a href="{{ route('alumni_directory') }}">Alumni Directory</a>
            </li>
            <li class="nav-link {{ request()->routeIs('connect_requests') ? 'active-nav-link' : '' }}">
                <i class="fa-solid fa-user-plus"></i><a href="{{ route('connect_requests') }}">Connect Requests</a>
            </li>
            @if (auth()->user()->hasRole('Admin'))
                <li class="nav-link {{ request()->routeIs('institutions') ? 'active-nav-link' : '' }}">
                    <i class="fa-solid fa-school"></i><a href="{{ route('institutions') }}">Institutions</a>
                </li>
                <li class="nav-link {{ request()->routeIs('lecturers') ? 'active-nav-link' : '' }}">
                    <i class="fa-solid fa-user-graduate"></i><a href="{{ route('lecturers') }}">Lecturers</a>
                </li>
                <li class="nav-link {{ request()->routeIs('programmes') ? 'active-nav-link' : '' }}">
                    <i class="fa-solid fa-book"></i><a href="{{ route('programmes') }}">Programmes</a>
                </li>
            @endif
        </ul>


        <ul>
            <hr class="mb-5 border-indigo-700">
            <li class="nav-link {{ request()->routeIs('profile') ? 'active-nav-link' : '' }}">
                <i class="fa-solid fa-circle-user"></i><a href="{{ route('profile', ['id' => auth()->id()]) }}">Profile</a>
            </li>
            <form action="{{ route('logout') }}" method="post" class="cursor-pointer">
                @csrf
                <li class="nav-link text-red-400">
                    <i class="fa-solid fa-right-from-bracket"></i><button type="submit">Logout</button>
                </li>
            </form>
        </ul>
    </nav>
</aside>