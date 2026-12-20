<?php

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

use Kasparsb\Ui\Examples\Http\Controllers\LaSearchController;
use Kasparsb\Ui\Examples\Http\Controllers\ProjectsController;
use Kasparsb\Ui\Examples\Http\Controllers\ProjectOptionsController;


/**
 * Route, kura pieejama tikai ar auth
 */
Route::group([
    'controller' => ProjectOptionsController::class,
    'middleware' => 'auth',
], function(){
    Route::get('protected-area', function(){
        return 'you are in protected area';
    });
});


/**
 * App piemēru routes
 */
Route::group([
    'controller' => ProjectOptionsController::class,
], function(){
    Route::get('project-option', 'single')->name('project-options.single');
    Route::get('project-options', 'index')->name('project-options.index');
});

Route::group([
    'controller' => ProjectsController::class,
], function(){
    Route::post('projects', 'create')->name('projects.create');
});


Route::group([
    'controller' => LaSearchController::class,
], function(){
    Route::get('la', 'index')->name('lasearch.index');
    Route::get('la/{postId}', 'single')->name('lasearch.single');
});

/**
 * Logout route stub.
 * Original environment had this from the kasparsb/auth package,
 * but example menus reference route('logout') on every page.
 */
Route::get('/logout', function(){
    return redirect('/');
})->name('logout');

/**
 * EOF
 */



Route::get('/', function() {
    return view('index', [
        'activeMenu' => 'index',
    ]);
})->name('index');

Route::get('/aspect-ratio', function(Request $req) {

    return view('aspect-ratio', [
        'activeMenu' => 'aspect-ratio',
    ]);

})->name('aspect-ratio');

Route::get('/layout-top-menu', function(Request $req) {

    return view('index-top-menu', [
        'activeMenu' => 'index',
    ]);

})->name('layout-top-menu');

Route::get('/single', function() {
    return view('single', [
        'activeMenu' => 'single',
    ]);
})->name('single');

Route::get('/badge', function(Request $req) {

    return view('badge', [
        'activeMenu' => 'badge',
    ]);

})->name('badge');

Route::get('/menu', function() {
    return view('menu', [
        'activeMenu' => 'menu',
    ]);
})->name('menu');

Route::get('/calendar', function() {
    return view('calendar', [
        'activeMenu' => 'calendar',
    ]);
})->name('calendar');

Route::get('/pagination', function(Request $req) {

    $products = Kasparsb\Ui\Examples\Models\Product::paginate(20);

    return view('pagination', [
        'activeMenu' => 'pagination',
        'page' => $req->page,

        'products' => $products,
    ]);

})->name('pagination');

Route::get('/buttons', function(Request $req) {

    return view('buttons', [
        'activeMenu' => 'buttons',
    ]);

})->name('buttons');

Route::get('/button-actions', function(Request $req) {

    return view('button-actions', [
        'activeMenu' => 'button-actions',
    ]);

})->name('button-actions');

Route::get('/buttonvariants', function(Request $req) {

    return view('buttonvariants', [
        'activeMenu' => 'buttonvariants',
    ]);

})->name('buttonvariants');

Route::get('/radio-buttons', function(Request $req) {

    return view('radio-buttons', [
        'activeMenu' => 'radio-buttons',
    ]);

})->name('radio-buttons');

Route::get('/fileupload', function(Request $req) {

    return view('fileupload', [
        'activeMenu' => 'fileupload',
    ]);

})->name('fileupload');

Route::get('/filesingle', function(Request $req) {

    return view('filesingle', [
        'activeMenu' => 'filesingle',
    ]);

})->name('filesingle');

Route::get('/tabs/{selectedTab?}', function(Request $req) {

    return view('tabs', [
        'activeMenu' => 'tabs',
        'selectedTab' => $req->selectedTab,
    ]);

})->name('tabs');

Route::get('/fields', function(Request $req) {

    return view('fields', [
        'activeMenu' => 'fields',
    ]);

})->name('fields');

Route::get('/field-components', function(Request $req) {

    return view('field-components', [
        'activeMenu' => 'field-components',
    ]);

})->name('field-components');

Route::get('/field-select-empty-state', function(Request $req) {

    return view('field-select-empty-state', [
        'activeMenu' => 'field-select-empty-state',
    ]);

})->name('field-select-empty-state');

Route::get('/fieldsingle', function(Request $req) {

    return view('fieldsingle', [
        'activeMenu' => '',
    ]);

})->name('fieldsingle');

Route::get('/form', function(Request $req) {

    return view('form', [
        'activeMenu' => 'form',
    ]);

})->name('form');

Route::get('/avatars', function(Request $req) {

    return view('avatars', [
        'activeMenu' => 'avatars',
    ]);

})->name('avatars');

Route::get('/stacks', function(Request $req) {

    return view('stacks', [
        'activeMenu' => 'stacks',
    ]);

})->name('stacks');

Route::get('/repeatable', function(Request $req) {

    return view('repeatable', [
        'activeMenu' => 'repeatable',
    ]);

})->name('repeatable');

Route::get('/repeatable-new-item', function(Request $req) {

    return view('repeatable-new-item', [
        'index' => $req->index,
        'product' => null,
    ]);

})->name('repeatable-new-item');

Route::post('/repeatable-copy-item', function(Request $req) {

    return view('repeatable-new-item', [
        'index' => $req->index,
        'product' => collect($req->input('products'))->first(),
    ]);

})->name('repeatable-copy-item');

Route::get('/editabletable', function(Request $req) {

    return view('editabletable', [
        'activeMenu' => 'editabletable',
    ]);

})->name('editabletable');

Route::get('/table', function(Request $req) {

    return view('table', [
        'activeMenu' => 'table',
    ]);

})->name('table');

Route::get('/dropdown-menu', function(Request $req) {

    return view('dropdown-menu', [
        'activeMenu' => 'dropdown-menu',
    ]);

})->name('dropdown-menu');

Route::get('/dropdown-menu-position', function(Request $req) {

    return view('dropdown-menu-position', [
        'activeMenu' => 'dropdown-menu',
    ]);

})->name('dropdown-menu-position');

Route::get('/dropdown-menu-buttons', function(Request $req) {

    return view('dropdown-menu-buttons', [
        'activeMenu' => 'dropdown-menu',
    ]);

})->name('dropdown-menu-buttons');

Route::get('/dropdown-menu-configuration', function(Request $req) {

    return view('dropdown-menu-configuration', [
        'activeMenu' => 'dropdown-menu',
    ]);

})->name('dropdown-menu-configuration');

Route::get('/datetime', function(Request $req) {

    return view('datetime', [
        'activeMenu' => 'datetime',
    ]);

})->name('datetime');


Route::get('/prefixsufix', function(Request $req) {

    return view('prefixsufix', [
        'activeMenu' => 'prefixsufix',
    ]);

})->name('prefixsufix');

Route::get('/width', function(Request $req) {

    return view('width', [
        'activeMenu' => 'width',
    ]);

})->name('width');

Route::get('/empty-state', function(Request $req) {

    return view('empty-state', [
        'activeMenu' => 'empty-state',
    ]);

})->name('empty-state');

Route::get('/page', function(Request $req) {

    return view('page', [
        'activeMenu' => 'page',
    ]);

})->name('page');

Route::get('/card', function(Request $req) {

    return view('card', [
        'activeMenu' => 'card',
    ]);

})->name('card');

Route::get('/skeleton', function(Request $req) {

    return view('skeleton', [
        'activeMenu' => 'skeleton',
    ]);

})->name('skeleton');





Route::get('/debug', function(Request $req) {

    return view('debug', [
        'activeMenu' => 'debug',
        'req' => $req,
    ])->fragment($req->fragment);

})->name('debug');

Route::get('/showcase', function(Request $req) {

    return view('showcase', [
        'activeMenu' => 'showcase',
    ]);

})->name('showcase');

Route::get('/examples', function(Request $req) {

    return view('examples', [
        'activeMenu' => 'examples',
    ]);

})->name('examples');

Route::get('/example-ip-card-with-dropdown-form', function(Request $req) {

    return view('example-ip-card-with-dropdown-form', [
        'activeMenu' => 'examples',
    ]);

})->name('example-ip-card-with-dropdown-form');


Route::get('/lazy-load', function(Request $req) {

    return view('lazy-load', [
        'activeMenu' => 'examples',
    ]);

})->name('lazy-load');

Route::get('/lazy-load-independent-blocks', function(Request $req) {

    return view('lazy-load-independent-blocks', [
        'activeMenu' => 'examples',
    ]);

})->name('lazy-load-independent-blocks');






Route::get('/component-if-endif', function(Request $req) {

    return view('component-if-endif', [
        'activeMenu' => 'component-if-endif',
    ]);

})->name('component-if-endif');

Route::get('/get-return-form', function(Request $req) {

    //sleep(1);

    return view('posted-form', [
        'id' => rand(1, 1000),
        'data' => $req->all(),
    ]);

})->name('get-return-form');

Route::post('/post-return-redirect', function(Request $req) {

    sleep(1);

    return [
        'redirectasd' => url('/'),
    ];

})->name('post-return-redirect');

Route::post('/post-return-json', function(Request $req) {

    sleep(1);

    $r = $req->all();
    $r['id'] = rand(1, 1000);

    return $r;

})->name('post-return-json');

Route::post('/post-return-form', function(Request $req) {

    //sleep(1);

    return view('posted-form', [
        'id' => rand(1, 1000),
        'data' => $req->all(),
    ]);

})->name('post-return-form');

// Form elements, kuram uzlikts submitAfterMs
Route::post('/post-return-form-with-timeout', function(Request $req) {

    return view('form-with-timeout', [
        'id' => rand(1, 1000),
        'req' => $req,
    ]);

})->name('post-return-form-with-timeout');

// Atgriež visas lapas html
Route::post('/post-return-full-html', function(Request $req) {

    return view('form', [
        'activeMenu' => 'form',
    ]);

})->name('post-return-full-html');

Route::post('/post-return-button', function(Request $req) {

    return view('button-actions', [
        'counter' => $req->counter,
    ])->fragment($req->fragment);

})->name('post-return-button');

Route::get('/samplegetconatinerwithloading', function(Request $req) {

    sleep(1);

    return view('container-loading-parts');

})->name('samplegetconatinerwithloading');

Route::post('/samplepostconatinerwithloading', function(Request $req) {

    sleep(1);

    return view('container-loading-parts');

})->name('samplepostconatinerwithloading');

Route::get('/samplegetdump', function(Request $req) {

    sleep(1);

    dump([
        'method' => 'GET',
        'data' => $req->all(),
    ]);

})->name('samplegetdump');

Route::post('/samplepost', function(Request $req) {

    sleep(1);

    return [
        'success' => true,
    ];

})->name('samplepost');

Route::post('/samplepostdump', function(Request $req) {

    sleep(1);

    dump([
        'method' => 'POST',
        'data' => $req->all(),
    ]);

})->name('samplepostdump');

Route::delete('/sampledelete', function(Request $req) {

    sleep(1);

    return [
        'success' => true,
    ];

})->name('sampledelete');

Route::delete('/delete-return-html', function(Request $req) {

    return view('posted-form', [
        'id' => rand(1, 1000),
        'data' => $req->all(),
    ]);

})->name('delete-return-html');

Route::get('/calendar-status', function(Request $req) {

    $r = [];

    $period = CarbonPeriod::create($req->from, $req->till);
    // Iterate over the period
    foreach ($period as $date) {
        if (rand(0, 1)) {

            $classes = [];
            $classes[] = [
                'custom-class-1',
                'custom-class-2',
                'custom-class-3',
            ][rand(0, 2)];

            if (rand(0, 1)) {
                $classes[] = 'custom-has-reservations';
            }

            $r[$date->format('Y-m-d')] = [
                //'status' => ['open', 'closed'][rand(0, 1)],
                //'count' => rand(1, 10),
                'cssClass' => implode(' ', $classes),
                //'html' => '<span>a</span> '.$date->format('j'),
            ];
        }
    }

    return $r;

})->name('calendar.status');

Route::post('/fileupload', function(Request $req) {


    $fileName = $req->file->getClientOriginalName();

    //Storage::disk('local')->put($fileName, $req->getContent());

    $req->file('file')->storeAs(
        '', $fileName, 'public'
    );

    return [
        'url' => Storage::disk('public')->url($fileName),
        'filename' => $fileName,
    ];

})->name('fileupload.post');


Route::post('/postvalidate', function(\Kasparsb\Ui\Examples\Http\Requests\ValidateFormRequest $req) {

    dump($req->all());

})->name('postvalidate');

/**
 * Fake izveidojam jaunu field select options items
 */
Route::post('/create-options-items', function(Request $req) {

    return response()->json([
        'id' => $req->value . ' - ' . rand(200, 10000),
    ]);

})->name('create-options-items');

Route::get('/optionslist', function(Request $req) {

    //sleep(1);

    // Requires the environment specific 'ipinfo' database connection
    if (config('database.connections.ipinfo') === null) {
        abort(503, 'Example requires the "ipinfo" database connection (see DEV_ENV_SETUP.md)');
    }

    $query = DB::connection('ipinfo')
        ->table('ips');

    if ($req->q) {
        $query->where('ip', 'like', $req->q.'%');
    }

    $query = $query->orderBy('ip', 'asc');

    $options = $query
        ->paginate(100)
        ->withQueryString();

    return view('optionslist', [
        'options' => $options,
    ]);

})->name('optionslist');

Route::get('/options-single', function(Request $req) {

    // Requires the environment specific 'ipinfo' database connection
    if (config('database.connections.ipinfo') === null) {
        abort(503, 'Example requires the "ipinfo" database connection (see DEV_ENV_SETUP.md)');
    }

    $row = DB::connection('ipinfo')
        ->table('ips')
        ->where('id', $req->value)
        ->first();

    return view('options-single', [
        'option' => $row,
    ]);

})->name('options-single');


Route::get('/optionslist-variable', function(Request $req) {

    $options = [
        'product1' => (object)[
            'name' => 'Produkts 1',
            'selected' => false,
        ],
        'product2' => (object)[
            'name' => 'Produkts 2',
            'selected' => false,
        ],
        'product3' => (object)[
            'name' => 'Produkts 3',
            'selected' => false,
        ],
        'product4' => (object)[
            'name' => 'Produkts 4',
            'selected' => false,
        ],
    ];

    // Kurš produkts jau ir izvēlēts
    $products = $req->collect('products')->filter();
    foreach ($products as $productIndex => $productId) {
        $options[$productId]->selected = true;
    }

    return view('optionslist-variable', [
        'options' => $options,
    ]);

})->name('optionslist-variable');


Route::post('/lazy-load-blocks', function(Request $req) {

    return view('parts.lazy-load-blocks', [
        'startIndex' => $req->startindex,
        'count' => 10,
    ]);

})->name('lazy-load-blocks');

Route::post('/lazy-load-single-independent-block', function(Request $req) {

    if ($req->value == 'block 10') {
        abort(500);
    }

    return '<div class="bg-c-blue-200 p-4">'.$req->value.'</div>';

})->name('lazy-load-single-independent-block');






Route::any('/showcase-post', function(Request $req) {

    sleep(1);

    return view('showcase', [
        'req' => $req,
    ])->fragment($req->fragment);

})->name('showcase-post');



/**
 * Pārbaudam kā katra komponente darbojas izolācijā
 * Katras komponentes Js ir pilnīgi individuāls ar visām dependency iekšā
 * šis rewrite ir priekš lighthouse optimizācijas,
 * lai netiek ielādēts unused js
 */
Route::any('/js-split-debug', function(Request $req) {

    return view('js-split-debug', [
        'req' => $req,
    ])->fragment($req->fragment);

})->name('js-split-debug');


Route::any('/js-split-example-1', function(Request $req) {

    return view('js-split-example-1', [
        'req' => $req,
    ])->fragment($req->fragment);

})->name('js-split-example-1');






Route::group([
    'prefix' => 'field-select'
], function(){
    app(\Kasparsb\Ui\Helpers::class)->registerFieldSelectOptionsRoute(
        'products',
        'field-select.product'
    );
});