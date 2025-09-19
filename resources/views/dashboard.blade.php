@extends('layouts.app')

@section('title')
    Дашборд
@endsection

@section('content')
    <div class="container g-4">
        <div class="row">
            <h3>Сервисы</h3>
        </div>
        <div class="row row-cols-4 row-cols-md-4 g-4">
            <div class="col">
                <a class="card" href="{{ route('documents.edu_sertificate.index') }}">
                    <div class="card-body">
                        <h4 class="card-title text-center">Пакетная генерация справок для обучающихся</h4>
                    </div>
                </a>
            </div>
        </div>
            <div class="row row-cols-4 row-cols-md-4 g-4">
                <div class="col">
                    <a class="card" href="{{ route('documents.edu_sertificate.index') }}">
                        <div class="card-body">
                            <h4 class="card-title text-center">Генерация пользователей для moodle</h4>
                        </div>
                    </a>
                </div>
            </div>
    </div>
@endsection
