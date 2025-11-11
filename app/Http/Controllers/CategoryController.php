<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{

    public function __construct()
    {
        $this->authorizeResource(Category::class, 'category');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // busca as categorias com o metodo paginate
        $categories = Category::orderBy('created_at', 'desc')->paginate(5);

        // retorna a view com as categorias
        return view('app.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('app.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        // valida a requisição
        $data = $request->validated();

        // verifica se a image existe e se ela veio por upload
        if ( isset($data['image']) && $data['image'] instanceof UploadedFile ) {
            $data['image'] = $data['image']->store('categories', 'public');
        }

        // grava no banco de dados
        Category::create($data);

        // redireciona em caso de sucesso
        return redirect()->route('categories.create')->with('success', 'Categoria cadastrada com sucesso!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('app.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('app.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category)
    {
        // validar os dados passados via form request
        $data = $request->validated();

        // checa se esta recebendo um imagem
        if (isset($data['image']) && $data['image'] instanceof UploadedFile ) {

            // checa se a categoria tem alguma imagem atrelada a ela
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                // apaga a imagem antiga, se houver
                Storage::disk('public')->delete($category->image);
            }

            // salva imagem
            $data['image'] = $data['image']->store('categories', 'public');

        } else {
            // matem a imagem atual
            unset($data['image']);
        }

        // salva no banco de dados as alterações
        $category->update($data);

        // exibe mensagem de sucesso
        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoria atualizada com sucesso!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {

        $imagePath = $category->image;

        try {
            // 1- deleta a categoria do banco
            $category->delete();

            // 2- se houver imagem, remove do storage/public ou bucket
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            // 3- exibe mensagem de sucesso
            return redirect()
                ->route('categories.index')
                ->with('success', 'Categoria removida com sucesso!');

        } catch (QueryException $e) {
            // ex.: violação de FK se houver registros dependetes
            return back()->withErrors('Não foi possível remover: existem categorias vinculados a ele.');
        }

    }
}
