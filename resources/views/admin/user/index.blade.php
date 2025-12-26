@extends('layout.app')
@section('title')
    Пользователи
@endsection

@section('content')
    <div class="container">

        <!-- Заголовок -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="btn-head d-flex">
                <div class="link d-flex align-items-md-center">
                    <a href="{{route('admin.dashboard')}}"><i class="bi bi-caret-left-fill text-primary h2"></i></a>
                </div>
                <h2 class="fw-semibold mb-0">Пользователи</h2>
            </div>
            <button type="button" class="btn btn-primary rounded-3 px-3"
                    data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-person-plus me-1"></i> Добавить пользователя
            </button>
        </div>

        <div class="mb-3 d-flex align-items-center">
            <form action="{{route('admin.user.sorted')}}"class="d-flex align-items-center">
                @csrf
                <select name="role" id="roleFilter" class="form-select me-2">
                    <option value="">Все</option>
                    <option value="user" {{ ($role ?? '') == 'user' ? 'selected' : '' }}>Пользователь</option>
                    <option value="admin" {{ ($role ?? '') == 'admin' ? 'selected' : '' }}>Администратор</option>
                    <option value="manager" {{ ($role ?? '') == 'manager' ? 'selected' : '' }}>Менеджер</option>
                </select>
                <button type="submit" class="btn btn-primary">Применить</button>
            </form>
        </div>

        <!-- Модальное окно добавления -->
        <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content shadow-sm border-0 rounded-4">

                    <form action="{{route('admin.user.store')}}" method="post">
                        @csrf

                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-semibold">Создание пользователя</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" name="surname" id="surname" class="form-control">
                                        <label for="surname">Фамилия</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" name="name" id="name" class="form-control">
                                        <label for="name">Имя</label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="text" name="login" id="login" class="form-control">
                                        <label for="login">Логин</label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="email" name="email" id="email" class="form-control">
                                        <label for="email">Email</label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="password" name="password" id="password" class="form-control">
                                        <label for="password">Пароль</label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <select name="role" id="role" class="form-select">
                                            <option value="user" selected>Пользователь</option>
                                            <option value="admin">Администратор</option>
                                            <option value="manager">Менеджер</option>
                                        </select>
                                        <label for="role">Роль</label>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer border-0">
                            <button type="submit" class="btn btn-primary rounded-3 px-4">Добавить</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        <!-- Таблица пользователей -->
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-0">

                <table class="table mb-0 align-middle">
                    <thead class="bg-light fw-semibold">
                    <tr>
                        <th style="width: 60px">№</th>
                        <th>Фамилия Имя</th>
                        <th>Роль</th>
                        <th>Логин</th>
                        <th>Email</th>
                        <th style="width: 120px" class="text-center">Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="text-secondary">{{$user->id}}</td>

                            <td>
                                <span class="fw-semibold">{{$user->surname}} {{$user->name}}</span>
                            </td>

                            <td>
                                <span class="badge
                                    @if($user->role=='user') bg-success
                                    @elseif($user->role=='admin') bg-primary
                                    @else bg-secondary
                                    @endif">
                                    {{$user->role=='user'? 'Пользователь': ''}}
                                    {{$user->role=='admin'? 'Администратор': ''}}
                                    {{$user->role=='manager'? 'Менеджер': ''}}
                                </span>
                            </td>

                            <td>{{$user->login}}</td>
                            <td>{{$user->email}}</td>

                            <td class="text-center">

                                <!-- Кнопка редактирования -->
                                <button class="btn btn-sm btn-outline-primary me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editUser{{$user->id}}">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <!-- Модальное окно редактирования -->
                                <div class="modal fade" id="editUser{{$user->id}}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content border-0 rounded-4 shadow-sm">

                                            <form action="{{route('admin.user.update', ['user'=>$user])}}" method="post">
                                                @csrf
                                                @method('put')
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title fw-semibold">Редактирование пользователя</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="form-floating">
                                                                <input type="text" name="surname" id="surname{{$user->id}}"
                                                                       class="form-control"
                                                                       value="{{$user->surname}}">
                                                                <label for="surname{{$user->id}}">Фамилия</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-floating">
                                                                <input type="text" name="name" id="name{{$user->id}}"
                                                                       class="form-control"
                                                                       value="{{$user->name}}">
                                                                <label for="name{{$user->id}}">Имя</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <div class="form-floating">
                                                                <input type="text" name="login" id="login{{$user->id}}"
                                                                       class="form-control"
                                                                       value="{{$user->login}}">
                                                                <label for="login{{$user->id}}">Логин</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <div class="form-floating">
                                                                <input type="email" name="email" id="email{{$user->id}}"
                                                                       class="form-control"
                                                                       value="{{$user->email}}">
                                                                <label for="email{{$user->id}}">Email</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <div class="form-floating">
                                                                <select name="role" id="role{{$user->id}}" class="form-select">
                                                                    <option value="user" @if($user->role=='user') selected @endif>Пользователь</option>
                                                                    <option value="admin" @if($user->role=='admin') selected @endif>Администратор</option>
                                                                    <option value="manager" @if($user->role=='manager') selected @endif>Менеджер</option>
                                                                </select>
                                                                <label for="role{{$user->id}}">Роль</label>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="modal-footer border-0">
                                                    <button type="submit" class="btn btn-primary px-4">Сохранить</button>
                                                </div>

                                            </form>

                                        </div>
                                    </div>
                                </div>

                                <!-- Удаление -->
                                <form action="{{route('admin.user.destroy', ['user'=>$user])}}"
                                      method="post" class="d-inline-block">
                                    @csrf
                                    @method('delete')

                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                    </tbody>

                </table>
            </div>
        </div>

    </div>
@endsection
