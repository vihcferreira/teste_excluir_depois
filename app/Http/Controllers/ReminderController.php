<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\ReminderRequest;
use App\Models\Category;
use App\Models\Reminder;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Reminder::class, 'reminder');
    }

    /**
     * Display a listing of the resource.
     * Exibe uma lista de todos os recursos.
     */
    public function index()
    {
        // cria uma query base
        $query = Reminder::query()->with('category');

        // se o usuário não for admin, filtra pelos lembretes do usuário autenticado
        if(auth()->user()->role !== Role::Admin){
            $query->where('user_id', auth()->id());
        }

        // ordena por data de criação e pagina os resultados
        $reminders = $query->latest()->paginate(10);

        return view('app.reminders.index', compact('reminders'));
    }

    /**
     * Show the form for creating a new resource.
     * Exibe o formulário para a criação de um novo recurso.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get(['id', 'name']); // ORM: Eloquent
        return view('app.reminders.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     * Armazena um novo recurso no banco de dados.
     */
    public function store(ReminderRequest $request)
    {

        $data = $request->validated();
        $data['user_id'] = auth()->id(); // atribui o ID do usuário autenticado
        Reminder::create($data);
        return redirect()->route('reminders.create')->with('success', 'Lembrete cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reminder $reminder)
    {

        $reminder->load('category'); // carrega a categoria relacionada

        // retorna a view com o lembrete
        return view('app.reminders.show', compact('reminder'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reminder $reminder)
    {
        $categories = Category::orderBy('name')->get(['id', 'name']); // ORM: Eloquent
        // retorna a view com o lembrete
        return view('app.reminders.edit', compact('reminder', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReminderRequest $request, Reminder $reminder)
    {
        $data = $request->validated();
        unset($data['user_id']); // remove o user_id dos dados validados
        $reminder->update($data);
        return redirect()->route('reminders.edit', $reminder)->with('success', 'Lembrete atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reminder $reminder)
    {
        // deleta o lembrete do banco de dados
        $reminder->delete();

        // redireciona em caso de sucesso
        return redirect()->route('reminders.index')->with('success', 'Lembrete deletado com sucesso!');
    }

    public function markAsDone(Reminder $reminder)
    {
        // marca o lembrete como feito
        $reminder->update(['done' => true]);

        // redireciona em caso de sucesso
        return redirect()->back()->with('success', 'Lembrete marcado como concluído!');
    }

    public function markAsUndone(Reminder $reminder)
    {
        // marca o lembrete como não feito
        $reminder->update(['done' => false]);

        // redireciona em caso de sucesso
        return redirect()->back()->with('success', 'Lembrete marcado como pendente!');
    }

}
