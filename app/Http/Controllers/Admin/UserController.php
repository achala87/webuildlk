<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Read-only list of accounts. */
class UserController extends Controller
{
    private const SORTABLE = ['id', 'name', 'email', 'created_at', 'pledges', 'ratings', 'articles'];

    private const FILTERS = ['all' => 'Everyone', 'active' => 'Has pledged, rated or written', 'google' => 'Uses Google sign-in', 'admins' => 'Admins'];

    public function index(Request $request): View
    {
        $sort = in_array($request->query('sort'), self::SORTABLE, true) ? $request->query('sort') : null;
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';
        $search = trim((string) $request->query('search', ''));
        $filter = array_key_exists((string) $request->query('show'), self::FILTERS) ? $request->query('show') : 'all';

        $pledges = DB::table('user_pledges')->whereColumn('user_id', 'users.id');
        $ratings = DB::table('organization_reviews')->whereColumn('created_by_user_id', 'users.id')->whereNull('deleted_at');
        $articles = DB::table('articles')->whereColumn('user_id', 'users.id');
        $google = SocialAccount::query()->whereColumn('user_id', 'users.id');

        $users = User::query()
            ->select('users.*')
            ->selectSub((clone $pledges)->selectRaw('count(*)'), 'pledges')
            ->selectSub((clone $ratings)->selectRaw('count(*)'), 'ratings')
            ->selectSub((clone $articles)->selectRaw('count(*)'), 'articles')
            ->selectSub((clone $google)->selectRaw('count(*)'), 'google')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('contact_no', 'like', "%{$search}%")))
            ->when($filter === 'admins', fn ($query) => $query->where('is_superuser', 1))
            ->when($filter === 'google', fn ($query) => $query->whereExists($google))
            ->when($filter === 'active', fn ($query) => $query->where(fn ($q) => $q
                ->whereExists($pledges)->orWhereExists($ratings)->orWhereExists($articles)))
            ->when($sort, fn ($query) => $query->orderBy($sort, $direction), fn ($query) => $query->latest('id'))
            ->paginate(50)
            ->withQueryString();

        return view('admin.users.index', ['filters' => self::FILTERS] + compact('users', 'sort', 'direction', 'search', 'filter'));
    }
}
