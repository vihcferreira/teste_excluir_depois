<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // exibe a view do dashboard
    public function index(Request $request)
    {
        $searchDate = $request->input('search_date');
        $selectedDate = $searchDate ? Carbon::parse($searchDate) : Carbon::today();

        $query = Reminder::query()
            ->whereDate('remind_at', $selectedDate->format('Y-m-d'))
            ->orderBy('remind_at', 'asc')
            ->with('category');

        // se o usuário não for admin, filtra pelos lembretes do usuário autenticado
        if(auth()->user()->role !== Role::Admin){
            $query->where('user_id', auth()->id());
        }

        $reminders = $query->get();

        return view('app.dashboard', compact('reminders', 'searchDate'));
    }
}
