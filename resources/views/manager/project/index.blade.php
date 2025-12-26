@extends('layout.app')
@section('title')
    Проекты
@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Проекты</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Добавить проект
        </button>
    </div>

    <!-- Модальное окно для добавления -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{route('manager.project.store')}}" method="post">
                    @csrf
                    @method('post')
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Добавить проект</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-pill" id="title" name="title" placeholder="">
                            <label for="title">Название проекта</label>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control rounded-3 h-25" id="description" name="description" rows="3"></textarea>
                            <label for="description">Описание проекта</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Добавить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Сетка проектов -->
    <div class="row g-4">
        @foreach($projects as $project)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <div class="card-body d-flex flex-column">
                        <a href="{{ route('manager.task.index', $project->id) }}" class="text-decoration-none text-dark fw-bold h5">
                            {{ $project->title }}
                            <span class="badge bg-secondary">{{$project->status}}</span>
                        </a>
                        </a>
                        <p class="card-text flex-grow-1">{{$project->description}}</p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProject{{$project->id}}">
                                <i class="bi bi-pen"></i>
                            </button>
                            <form action="{{route('manager.project.destroy', $project)}}" method="post">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger" type="submit"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editProject{{$project->id}}" tabindex="-1" aria-labelledby="editProjectLabel{{$project->id}}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{route('manager.project.update', $project)}}" method="post">
                            @csrf
                            @method('put')
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="editProjectLabel{{$project->id}}">Редактировать проект</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control rounded-pill" id="title{{$project->id}}" name="title" value="{{$project->title}}">
                                    <label for="title{{$project->id}}">Название проекта</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <textarea class="form-control rounded-3 h-25" id="description{{$project->id}}" name="description" rows="3">{{$project->description}}</textarea>
                                    <label for="description{{$project->id}}">Описание проекта</label>
                                </div>
                                <select class="form-select" name="status">
                                    <option value="active" {{$project->status=='active'?'selected':''}}>Активный</option>
                                    <option value="completed" {{$project->status=='completed'?'selected':''}}>Завершен</option>
                                    <option value="on_hold" {{$project->status=='on_hold'?'selected':''}}>On hold</option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Изменить</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
