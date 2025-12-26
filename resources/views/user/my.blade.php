@extends('layout.app')
@section('title')
    Мои задачи
@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Проекты</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#logs" href="{{route('user.history')}}">
            Посмотреть историю
        </button>
    </div>
    <section class="section-task">
        @foreach($tasks as $task)
            <div class="card shadow-sm mt-2">
                <div class="card-body d-flex justify-content-between align-items-md-center">

                    <div class="col-lg-5 col-md-6 mb-3 mb-md-0">
                        <div class="d-flex align-items-center">
                            <a class="text-decoration-none text-dark fw-bold fs-6 d-flex align-items-center"
                               data-bs-toggle="collapse"
                               href="#collapseTask{{$task->id}}"
                               role="button">
                                <i class="bi bi-chevron-down me-3 text-primary fs-5"></i>
                                <span class="text-truncate">{{$task->title}}</span>
                            </a>
                        </div>
                    </div>

                    <p class="text-center">{{($task->deadline)}}</p>

                    <div class="col-md-2 text-center">
                        @if($task->status == 'new') Новая @endif
                        @if($task->status == 'in_progress') В процессе @endif
                        @if($task->status == 'done') Завершена @endif
                    </div>

                    {{--                    КНОПКИ--}}
                    <div class="btn">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editTask{{$task->id}}">
                            <i
                                class="bi bi-pen"></i></button>
                        <div class="modal fade" id="editTask{{$task->id}}" tabindex="-1"
                             aria-labelledby="exampleModalLabel"
                             aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{route('user.task.update', ['task'=>$task])}}" method="post">
                                        @csrf
                                        @method('put')
                                        <div class="modal-header border-0">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Редактировать
                                                задачу</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Закрыть"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-floating mb-3">
                                                <input type="text" readonly class="form-control-plaintext"
                                                       id="floatingEmptyPlaintextInput" value="{{$task->title}}">
                                                <label for="floatingEmptyPlaintextInput"></label>
                                            </div>
                                            <select class="form-select" aria-label="Пример выбора по умолчанию"
                                                    name="status">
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
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button class="btn btn-primary">Сохранить изменения</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary bi-chat-left-fill" data-bs-toggle="modal"
                                data-bs-target="#addComment{{$task->id}}"></button>
                        <div class="modal fade" id="addComment{{$task->id}}" tabindex="-1"
                             aria-labelledby="exampleModalLabel"
                             aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{route('user.comment.store')}}" method="post">
                                        @csrf
                                        @method('post')
                                        <div class="modal-header border-0">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Добавление
                                                комментария</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Закрыть"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-floating mb-3">
                                                <input type="text" readonly class="form-control-plaintext"
                                                       id="floatingEmptyPlaintextInput" value="{{$task->title}}">
                                                <label for="floatingEmptyPlaintextInput"></label>
                                            </div>

                                            <input type="hidden" name="task_id" value="{{$task->id}}">
                                            <div class="form-floating">
                                                <textarea class="form-control" placeholder="Leave a comment here"
                                                          id="floatingTextarea2" style="height: 100px"
                                                          name="comment"></textarea>
                                                <label for="floatingTextarea2">Добавьте комментарий</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button class="btn btn-primary">Сохранить изменения</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="collapse" id="collapseTask{{$task->id}}">
                <div class="card-footer bg-white border-top">
                    <div class="row">
                        @if($task->description)
                            <div class="col-md-6 mb-3 mb-md-0">
                                <h6 class="text-dark mb-2 small fw-bold">
                                    <i class="bi bi-card-text me-2"></i>Описание
                                </h6>
                                <p class="mb-0 text-dark lh-sm">{{$task->description}}</p>
                            </div>
                        @endif

                        @if($task->comment->count())
                            <div class="col-md-6">
                                <h6 class="text-dark mb-2 small fw-bold">
                                    <i class="bi bi-chat-left-text me-2"></i>Комментарии
                                </h6>

                                @foreach($task->comment as $comm)
                                    <div class="card mb-2 border-0 shadow-sm">
                                        <div class="card-body py-2 d-flex justify-content-between align-items-start">

                                            <div>
                                                <div class="fw-semibold text-muted">{{ $comm->user->name ?? 'Неизвестный' }}</div>
                                                <div class="small text-muted">{{ $comm->created_at->format('d.m.Y H:i') }}</div>
                                                <p class="mt-2 mb-0 text-dark">{{ $comm->comment }}</p>
                                            </div>

                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border-0 bg-white" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" href="#">Изменить</a></li>
                                                    <li>
                                                        <form action="{{route('user.comment.destroy', ['comment'=>$comm])}}" method="post">
                                                            @csrf
                                                            @method('delete')
                                                            <button class="dropdown-item text-danger">Удалить</button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        @endforeach

            <div class="modal fade" id="logs" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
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
                                @foreach($logs as $log)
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
    </section>

@endsection
