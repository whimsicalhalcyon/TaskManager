<nav class="navbar navbar-expand-lg bg-white shadow-sm py-2">
    <div class="container">

        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
            ProjectHub
        </a>
        <button class="navbar-toggler text-dark" type="button" data-bs-toggle="collapse"
                data-bs-target="#topNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="topNav">
            <ul class="navbar-nav w-100 align-items-center">
                @guest()
                    <li class="nav-item d-flex justify-content-center w-100">
                        <a class="btn btn-primary d-flex align-items-center me-2 rounded"
                           href="{{route('register')}}">
                            Зарегистрироваться
                        </a>
                        <a class="btn btn-outline-primary d-flex align-items-center rounded"
                           href="{{route('authorization')}}">
                            Войти
                        </a>
                    </li>
                @endguest

                @auth()
                    <li class="nav-item d-flex ms-auto">
                        <a class="btn btn-outline-primary d-flex align-items-center rounded"
                           href="{{route('logout')}}">
                            Выйти
                        </a>
                    </li>
                @endauth
            </ul>
        </div>

    </div>
</nav>
