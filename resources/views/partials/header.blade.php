
<style>
    .navbar-brand {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        letter-spacing: 0px;
    }

    .collapse {
        font-weight: 600;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-light shadow-sm">
    <div class="container">
        <a class="navbar-brand text-black" href="#">
            GALASUS<br>IT SUPPORT
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link">Home</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/profile') }}" class="nav-link">Profile</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/project') }}" class="nav-link">Project</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/about') }}" class="nav-link">About</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/admin') }}" class="nav-link">Admin</a>
                </li>

                @guest
                    <li class="nav-item">
                        <a href="{{ url('/login') }}" class="nav-link">Login</a>
                    </li>
                @else
                    <li class="nav-item">
                        <form action="{{ route('actionLogout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link"
                                style="display: inline; padding: 0; border: none; background: none;">
                                Logout
                            </button>
                        </form>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>
