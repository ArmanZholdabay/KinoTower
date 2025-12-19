<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Gender;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with('gender');

        // Фильтр для показа удаленных пользователей
        if ($request->filled('show_deleted') && $request->show_deleted == '1') {
            $query->onlyTrashed();
        }

        // Поиск по ФИО
        if ($request->filled('search')) {
            $query->where('fio', 'like', '%' . $request->search . '%');
        }

        // Поиск по email
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        $genders = Gender::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'genders'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            $user->delete();

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Пользователь успешно удален');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Ошибка при удалении пользователя: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted user.
     */
    public function restore($id)
    {
        try {
            $user = User::onlyTrashed()->findOrFail($id);
            $user->restore();

            return redirect()
                ->route('admin.users.index', ['show_deleted' => 1])
                ->with('success', 'Пользователь успешно восстановлен');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.users.index', ['show_deleted' => 1])
                ->with('error', 'Ошибка при восстановлении пользователя: ' . $e->getMessage());
        }
    }
}

