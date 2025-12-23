<!-- resources/views/layouts/header.blade.php -->

<header class="bg-blue px-4 py-2">
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <!-- Logo + Portal text together (Portal hidden on mobile) -->
        <a href="{{ route('mainpage.index') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('image/SKILL.png') }}" alt="Logo" class="logo-image me-2">
            <span class="text-white fs-5 d-none d-md-inline">Portal</span>
        </a>

        <!-- Desktop header-right -->
        <div class="header-right d-none d-md-flex align-items-center gap-3">
            @auth
                <a href="{{ route('notifications.index') }}" class="notification-bell position-relative text-white fs-5">
                    <i class="bi bi-bell"></i>
                    {{-- <span class="count">3</span> Uncomment if you have unread count --}}
                </a>

                <a href="{{ route('profile.index') }}" class="text-white text-decoration-none">
                    <i class="bi bi-person-circle me-1"></i> Welcome, <strong>{{ Auth::user()->name }}</strong>
                </a>

                <form action="{{ route('auth.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-dark btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            @else
                <span class="text-white"><i class="bi bi-person-circle me-1"></i> Welcome, <strong>Guest</strong></span>
                <a href="{{ route('auth.login') }}" class="btn btn-dark btn-sm">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
            @endauth
        </div>

        <!-- Mobile toggle button + Home icon -->
        <div class="d-flex d-md-none align-items-center gap-2">
            <!-- Home icon for mobile -->
            <a href="{{ route('mainpage.index') }}" class="text-white fs-4">
                <i class="bi bi-house"></i>
            </a>

            <!-- Hamburger menu -->
            <button class="navbar-toggler btn btn-outline-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-2 text-white"></i>
            </button>
        </div>
    </div>
</header>

<!-- Navbar -->
<nav class="navbar navbar-expand-md navbar-light bg-light">
    <div class="container">
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav w-100 justify-content-evenly">
                <li class="nav-item">
                    <a href="{{ route('mainpage.index') }}" class="nav-link">
                        <i class="bi bi-house me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('club.index') }}" class="nav-link">
                        <i class="bi bi-people me-1"></i> Clubs
                    </a>
                </li>
                @if(in_array(Auth::user()->role ?? '', ['admin','secretary','student','comStudent']))
                    <li class="nav-item">
                        <a href="{{ route('merits.index') }}" class="nav-link">
                            <i class="bi bi-award me-1"></i> Merit
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="{{ route('news.index') }}" class="nav-link">
                        <i class="bi bi-newspaper me-1"></i> News
                    </a>
                </li>
                           <li class="nav-item">
                    <a href="{{ route('faq.index') }}" class="nav-link">
                        <i class="bi bi-question-circle me-1"></i> FAQ
                    </a>
                </li>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a href="{{ route('staff.register') }}" class="nav-link">
                                <i class="bi bi-person-plus me-1"></i> Staff Registration
                            </a>
                        </li>
                    @endif

                    <!-- Mobile-only: profile/logout inside collapse -->
                    <li class="nav-item d-md-none mt-2 border-top pt-2">
                        <a href="{{ route('notifications.index') }}" class="nav-link">
                            <i class="bi bi-bell me-1"></i> Notifications
                        </a>
                        <a href="{{ route('profile.index') }}" class="nav-link">
                            <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                        </a>
                        <form action="{{ route('auth.logout') }}" method="POST" class="mt-1">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item d-md-none mt-2 border-top pt-2">
                        <a href="{{ route('auth.login') }}" class="btn btn-dark btn-sm w-100">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<style>
header.bg-blue {
    background-color: rgb(27, 71, 142);
    padding: 0.5rem 1rem;
    color: white;
}

header .logo-image {
    height: 32px;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.notification-bell {
    position: relative;
    cursor: pointer;
    display: flex;
    align-items: center;
    color: white;
}

.notification-bell .count {
    position: absolute;
    top: -5px;
    right: -6px;
    background-color: red;
    color: white;
    font-size: 12px;
    border-radius: 50%;
    padding: 2px 6px;
    line-height: 1;
}

/* Navbar hover */
.navbar-nav .nav-link:hover {
    background-color: rgb(243, 179, 60);
    color: #fff !important;
    border-radius: 8px;
}

/* Mobile collapse spacing */
.nav-item.d-md-none a, .nav-item.d-md-none button {
    margin-bottom: 0.3rem;
}
</style>
