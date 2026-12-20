<?php

namespace Kasparsb\Ui\Examples\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class LaSearchController extends Controller
{
    /**
     * NOTE: requires an environment specific 'pgsql' database connection
     * (see DEV_ENV_SETUP.md). Without it these routes will fail to connect.
     */

    public function index(Request $req) {
        $query = DB::connection('pgsql')
            ->table('posts')
            ->select([
                'post_id',
                DB::raw("data->>'type' as type"),
                DB::raw("data->>'date' as date"),
                DB::raw("data->>'link' as link"),
                DB::raw("data->>'title' as title"),
            ]);

        if ($req->q) {
            $query->whereRaw("post_content_tsvector @@ websearch_to_tsquery('english', :q)");
            $query->setBindings(['q' => $req->q]);
        }

        // Summary pa post types

        return view('lasearch.index', [
            'posts' => $query->paginate(100),
            'q' => $req->q,
        ]);
    }

    public function single(Request $req, $postId) {
        $post = DB::connection('pgsql')
            ->table('posts')
            ->select([
                'post_id',
                'post_content',
                DB::raw("data->>'type' as type"),
                DB::raw("data->>'date' as date"),
                DB::raw("data->>'link' as link"),
                DB::raw("data->'category'->>'name' as category_name"),
                DB::raw("data->>'title' as title"),
            ])
            ->where('post_id', $postId)
            ->first();

        return view('lasearch.single', [
            'post' => $post,
        ]);
    }
}
