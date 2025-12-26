@extends('layout.app')
@section('title')
    Главная
@endsection
@section('content')
    <div class="container-fluid">
        <!-- Заголовок и статистика -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">Дашборд</h1>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow-sm h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Всего пользователей
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{count($users)}}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow-sm h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Активные проекты
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{count($project)}}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-project-diagram fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow-sm h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Завершено задач
                                </div>
                                <div
                                    class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Task::where('status', 'new')->get()->count() }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-tasks fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow-sm h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Новые за неделю
                                </div>
                                <div
                                    class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Task::where('status', 'new')->get()->count() }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-bell fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Таблицы пользователей и проектов -->
        <div class="row">
            <!-- Пользователи -->
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow-sm mb-4">
                    <div
                        class="card-header border-0 bg-white d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Последние пользователи</h6>
                        <a href="{{ route('admin.user.index') }}" class="btn btn-primary">Все пользователи</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="usersTable" width="100%"
                                   cellspacing="0">
                                <thead>
                                <tr>
                                    <th>Фамилия</th>
                                    <th>Имя</th>
                                    <th>Логин</th>
                                    <th>Email</th>
                                    <th>Роль</th>
                                    <th>Дата регистрации</th>
                                </tr>
                                </thead>
                                <tbody class="border-top-0">
                                @foreach($users->take(3) as $user)
                                    <tr>
                                        <td>{{$user->surname}}</td>
                                        <td>{{$user->name}}</td>
                                        <td>{{$user->login}}</td>
                                        <td>{{$user->email}}</td>
                                        <td><span class="badge bg-secondary">{{$user->role}}</span></td>
                                        <td>{{$user->created_at}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Проекты -->
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow-sm mb-4">
                    <div
                        class="card-header border-0 bg-white d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Активные проекты</h6>
                        <a href="{{ route('welcome') }}" class="btn  btn-primary" data-bs-toggle="modal" data-bs-target="#viewProj">Все проекты</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="projectsTable" width="100%"
                                   cellspacing="0">
                                <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Статус</th>
                                    <th>Количество задач</th>
                                </tr>
                                </thead>
                                <tbody class="border-top-0">
                                @foreach($project->take(3) as $proj)
                                    <tr>
                                        <td>{{$proj->title}}</td>
                                        <td>{{$proj->status}}</td>
                                        <td>{{\App\Models\Task::query()->where('project_id', $proj->id)->get()->count()}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{--  Логи--}}
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow-sm mb-4">
                    <div
                        class="card-header border-0 bg-white d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">История активности</h6>
                        <a href="{{ route('welcome') }}" class="btn  btn-primary" data-bs-toggle="modal"
                           data-bs-target="#viewLog">Вся активность</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="projectsTable" width="100%"
                                   cellspacing="0">
                                <thead>
                                <tr>
                                    <th>Пользователь</th>
                                    <th>Статус</th>
                                    <th>Описание</th>
                                    <th>Дата</th>
                                </tr>
                                </thead>
                                <tbody class="border-top-0">
                                @foreach($logs->take(5) as $log)
                                    <tr>
                                        <td>{{$log->user->login}}</td>
                                        <td>{{$log->type_motion}}</td>
                                        <td>{{$log->description}}</td>
                                        <td>{{$log->created_at}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="viewLog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header border-0">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">История активности</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th scope="col">№</th>
                                    <th scope="col">Логин</th>
                                    <th scope="col">Действие</th>
                                    <th scope="col">Объект</th>
                                    <th scope="col">Описание</th>
                                    <th scope="col">Время</th>
                                </tr>
                                </thead>
                                <tbody class="border-top-0">
                                @foreach($logs->sortByDesc('created_at') as $log)
                                    <tr>
                                        <th scope="row">{{$log->id}}</th>
                                        <td>{{$log->user->login}}</td>
                                        <td>{{$log->type_motion}}</td>
                                        <td>{{$log->object}}</td>
                                        <td>{{$log->description}}</td>
                                        <td>{{$log->created_at}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="viewProj" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header border-0">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Проекты</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th scope="col">№</th>
                                    <th scope="col">Проект</th>
                                    <th scope="col">Описание</th>
                                    <th scope="col">Статус</th>
                                </tr>
                                </thead>
                                <tbody class="border-top-0">
                                @foreach($project->sortByDesc('created_at') as $proj)
                                    <tr>
                                        <th scope="row">{{$proj->id}}</th>
                                        <td>{{$proj->title}}</td>
                                        <td>{{$proj->description}}</td>
                                        <td>{{$proj->status}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
