@extends('layout.app')
@section('title')
    Задачи
@endsection
@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="head-section d-flex">
                <div class="link d-flex align-items-md-center">
                    <a href="{{route('manager.project.index')}}"><i class="bi bi-caret-left-fill text-primary h2"></i></a>
                </div>
                <h2 class="fw-semibold mb-0">Задачи</h2>
            </div>

            <button type="button" class="btn btn-primary px-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Добавить задачу
            </button>
        </div>

        <div class="mb-4">
            <form action="{{route('manager.task.sorted')}}" method="get" class="row g-2">
                <input type="hidden" name="project_id" value="{{ $project->id }}">
                <div class="col-md-3">
                    <input type="date" class="form-control" name="deadline" value="{{ request('deadline') }}" placeholder="Дедлайн">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="priority">
                        <option value="">Все приоритеты</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Низкий</option>
                        <option value="middle" {{ request('priority') == 'middle' ? 'selected' : '' }}>Средний</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>Высокий</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">Все статусы</option>
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Новая</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>В процессе</option>
                        <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Выполнена</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Применить</button>
                </div>
            </form>
        </div>

        <div class="modal fade" id="exampleModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-sm rounded-3">
                    <form action="{{route('manager.task.store')}}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Добавить задачу</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <input type="hidden" name="project_id" value="{{ $project->id }}">

                        <div class="modal-body">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="title" id="title">
                                <label for="title">Название задачи</label>
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <input type="date" class="form-control @error('deadline') is-invalid @enderror" name="deadline" id="deadline">
                                <label for="deadline">Дедлайн задачи</label>
                                @error('deadline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                          style="height: 100px"></textarea>
                                <label for="description">Описание задачи</label>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select" name="priority" id="priority">
                                    <option value="low">Низкий</option>
                                    <option value="middle">Средний</option>
                                    <option value="high">Высокий</option>
                                </select>
                                <label for="priority">Приоритет</label>
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select" name="user_id" id="user_id">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                <label for="user_id">Пользователь</label>
                            </div>
                        </div>

                        <div class="modal-footer border-0">
                            <button class="btn btn-primary px-3">Добавить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="table shadow-sm rounded-3">
            <table class="table mb-0">
                <thead class="bg-light">
                <tr class="text-dark small">
                    <th>№</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Приоритет</th>
                    <th>Статус</th>
                    <th>Дедлайн</th>
                    <th>Пользователь</th>
                    <th class="text-center">Действия</th>
                </tr>
                </thead>

                <tbody class="align-middle">
                @foreach($tasks as $task)
                    <tr class="border-bottom">
                        <td class="text-muted">{{ $task->id }}</td>

                        <td class="fw-semibold">
                            <a href="#" class="text-decoration-none text-dark">{{ $task->title }}</a>
                        </td>

                        <td class="text-muted" style="max-width: 300px;">
                            {{ $task->description }}
                        </td>

                        <td>
                            <span class="badge rounded-pill
                                @if($task->priority=='high') bg-danger
                                @elseif($task->priority=='middle') bg-warning text-dark
                                @else bg-success
                                @endif">
                                {{ $task->priority }}
                            </span>
                        </td>

                        <td>
                            <span class="badge rounded-pill
                                @if($task->status=='done') bg-success
                                @elseif($task->status=='in_progress') bg-info text-dark
                                @else bg-secondary
                                @endif">
                                {{ $task->status }}
                            </span>
                        </td>

                        <td class="text-muted">
                            {{ $task->deadline }}
                        </td>

                        <td class="fw-semibold">
                            {{ $task->user->login ?? '-' }}
                        </td>

                        <td class="text-center">

                            <button class="btn btn-primary btn-sm me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editTask{{ $task->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <div class="modal fade" id="editTask{{ $task->id }}">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-3 shadow-sm">
                                        <form action="{{route('manager.task.update', $task)}}" method="post">
                                            @csrf
                                            @method('put')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Редактировать задачу</h5>
                                                <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" name="title" value="{{ $task->title }}">
                                                    <label>Название</label>
                                                </div>
                                                <input type="hidden" name="project_id" value="{{ $project->id }}">
                                                <div class="form-floating mb-3">
                                                    <input type="date" class="form-control" name="deadline"
                                                           value="{{ $task->deadline }}">
                                                    <label>Дедлайн</label>
                                                </div>

                                                <div class="form-floating mb-3">
                                                    <textarea class="form-control" style="height: 100px"
                                                              name="description">{{ $task->description }}</textarea>
                                                    <label>Описание</label>
                                                </div>

                                                <div class="form-floating mb-3">
                                                    <select class="form-select" name="status">
                                                        <option
                                                            value="new" {{ $task->status=='new' ? 'selected' : '' }}>
                                                            Новая
                                                        </option>
                                                        <option
                                                            value="in_progress" {{ $task->status=='in_progress' ? 'selected' : '' }}>
                                                            В процессе
                                                        </option>
                                                        <option
                                                            value="done" {{ $task->status=='done' ? 'selected' : '' }}>
                                                            Выполнена
                                                        </option>
                                                    </select>
                                                    <label>Статус</label>
                                                </div>

                                                <div class="form-floating mb-3">
                                                    <select class="form-select" name="priority">
                                                        <option
                                                            value="low" {{ $task->priority=='low' ? 'selected' : '' }}>
                                                            Низкий
                                                        </option>
                                                        <option
                                                            value="middle" {{ $task->priority=='middle' ? 'selected' : '' }}>
                                                            Средний
                                                        </option>
                                                        <option
                                                            value="high" {{ $task->priority=='high' ? 'selected' : '' }}>
                                                            Высокий
                                                        </option>
                                                    </select>
                                                    <label>Приоритет</label>
                                                </div>

                                                <div class="form-floating mb-3">
                                                    <select class="form-select" name="user_id">
                                                        @foreach($users as $user)
                                                            <option value="{{ $user->id }}"
                                                                {{ $task->user_id == $user->id ? 'selected' : '' }}>
                                                                {{ $user->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <label>Пользователь</label>
                                                </div>
                                            </div>

                                            <div class="modal-footer border-0">
                                                <button class="btn btn-primary px-3">Сохранить</button>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>

                            <form action="{{route('manager.task.destroy', $task)}}" method="post"
                                  class="d-inline-block">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger btn-sm">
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
@endsection
