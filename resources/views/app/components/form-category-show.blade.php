<div class="row mt-5 pt-5">
    <div class="col">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Visualizar Categorias</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detalhes da Categoria</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mt-3 mb-5">
    <div class="col-12 col-md-8 col-lg-10 mx-auto p-4">
        <h3 class="text-center mb-4">Detalhes da Categoria</h3>

        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <h3 class="card-title">{{ $category->name }}</h3>
                <p class="card-text">
                    @if($category->image)
                        <img src="{{ asset('storage/'.$category->image) }}"
                             alt="{{ $category->name }}"
                             class="img-thumbnail"
                             style="max-width: 100px; max-height: 100px;">
                    @else
                        <span class="text-muted">Sem imagem</span>
                    @endif
                </p>
            </div>

            @can('delete', $category)
                <div class="card-footer p-0">
                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                          onsubmit="return confirm('Tem certeza que deseja deletar esta categoria?')" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100 rounded-0 py-3">
                            Deletar
                        </button>
                    </form>
                </div>
            @endcan

        </div>
    </div>
</div>
