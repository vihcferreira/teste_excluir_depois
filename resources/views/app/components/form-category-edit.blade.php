<div class="row mt-5 pt-5">
    <div class="col">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categorias</a></li>
                <li class="breadcrumb-item active" aria-current="page">Editar Categoria</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mt-3 mb-5">
    <div class="col-12 col-md-8 col-lg-10 mx-auto">
        <div class="card p-4 shadow-sm">
            <h3 class="text-center mb-4">Editar Categoria</h3>

            <form action="{{ route('categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        id="name"
                        name="name"
                        placeholder=""
                        value="{{ old('name', $category->name) }}"
                    >
                    <label for="name">Nome</label>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if($category->image)
                    <div class="mb-3">
                        <label class="form-label">Imagem atual</label>
                        <div>
                            <img
                                src="{{ asset('storage/'.$category->image) }}"
                                alt="{{ $category->name }}"
                                class="img-thumbnail"
                                style="max-height: 120px"
                            >
                        </div>
                    </div>
                @endif

                <div class="form-floating mb-3">
                    <input
                        type="file"
                        class="form-control @error('image') is-invalid @enderror"
                        id="image"
                        name="image"
                        accept="image/*"
                    >
                    <label for="image">Nova imagem (opcional)</label>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Envie uma nova imagem para substituir. Deixe em branco para manter a atual.
                        Formatos: JPG, JPEG, PNG, WEBP, GIF. Máx: 4MB.
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary w-100 w-md-auto">Cancelar</a>
                    <button type="submit" class="btn btn-outline-success w-100 w-md-auto">Salvar alterações</button>
                </div>
            </form>

            @if(session('success'))
                <div class="alert alert-success mt-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif
        </div>
    </div>
</div>
