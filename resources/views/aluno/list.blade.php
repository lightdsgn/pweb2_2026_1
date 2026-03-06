@extends('main')
@section('titulo',"Listagem de Alunos")
@section('conteudo')

<div class="container mt-4">

  <div class="card shadow-sm border-0">
    <div class="card-body">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold text-primary">
          <i class="bi bi-people-fill"></i> Listagem de Alunos
        </h4>

        <a href="{{url('aluno/create')}}" class="btn btn-success shadow-sm">
          <i class="bi bi-plus-circle"></i> Novo Aluno
        </a>
      </div>

      <form action="{{route('aluno.search')}}" method="post">
        @csrf
        <div class="row g-3 align-items-end mb-4">

          <div class="col-md-3">
            <label class="form-label fw-semibold">Tipo</label>
            <select name="tipo" class="form-select shadow-sm">
              <option value="nome">Nome</option>
              <option value="cpf">CPF</option>
              <option value="telefone">Telefone</option>
            </select>
          </div>

          <div class="col-md-5">
            <label class="form-label fw-semibold">Valor</label>
            <input type="text" 
                   class="form-control shadow-sm" 
                   name="valor" 
                   placeholder="Digite para pesquisar...">
          </div>

          <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary shadow-sm">
              <i class="bi bi-search"></i> Buscar
            </button>
          </div>

        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover align-middle table-striped">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Nome</th>
              <th>CPF</th>
              <th>Telefone</th>
            </tr> 
          </thead>
          <tbody>
            @forelse($dados as $item)
              <tr>
                <td>{{$item->id}}</td>
                <td class="fw-semibold">{{$item->nome}}</td>
                <td>{{$item->cpf}}</td>
                <td>{{$item->telefone}}</td>
                <td><a href="{{route('aluno.edit',$item->id)}}" class="btn btn-warning btn-sm">Editar</a></td>
                <td>
                  <form action="{{route('aluno.destroy', $item->id)}}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Deseja realmente excluir este aluno?')">Excluir</button>
                  </form>
                </td>
  
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center text-muted py-4">
                  Nenhum aluno encontrado.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div>
  </div>

</div>

@stop