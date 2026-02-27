@extends('main')
@section('titulo',"Formulário Aluno")
@section('conteudo')

<div class="container mt-4">

    <h4 class="mb-4 fw-bold text-primary">Formulário Aluno</h4>

    <form action="{{route('aluno.store')}}" method="POST">
        @csrf

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="nome" class="form-label fw-semibold">Nome</label>
                <input type="text" class="form-control shadow-sm" name="nome">
            </div>

            <div class="col-md-4">
                <label for="telefone" class="form-label fw-semibold">Telefone</label>
                <input type="text" class="form-control shadow-sm" name="telefone">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold" for="cpf">CPF</label>
                <input type="text" class="form-control shadow-sm" name="cpf">
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success me-2">
                Salvar
            </button>
            <a href="{{url('aluno')}}" class="btn btn-outline-secondary">
                Voltar
            </a>
        </div>
    </form>

</div>

@stop