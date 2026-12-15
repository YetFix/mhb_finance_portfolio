<?php
use App\Models\Contact;
use App\Models\Message;
use App\Models\Subscribe;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\About;
use App\Models\Office;
use App\Models\Team;
use App\Models\News;
use App\Models\Career;
use App\Models\Library;
use App\Models\Banner;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;


Route::get('/', function () {
    $services = Service::ordered()->get();
    $banner = Banner::current();
    return view('welcome',compact('services', 'banner'));
})->name('home');

Route::get('/contact',function(){
    $contact = Contact::first();
    $offices = Office::all();
    $services = Service::ordered()->get(['id', 'title']);
    return view('frontend.contact', compact('contact','offices','services'));
})->name('contact');

Route::get('/about',function(){
    $about = About::first();
    return view('frontend.about', compact('about'));
})->name('about');
Route::get('/services',function(){
    $services = Service::ordered()->get();
    return view('frontend.services',compact('services'));
})->name('services');

Route::get('/services/{service}',function(Service $service){
    $services = Service::ordered()->get(['id', 'title', 'slug', 'position']);
    $number = $service->position ?: $services->search(fn ($s) => $s->id === $service->id) + 1;
    return view('frontend.service-show', compact('service', 'services', 'number'));
})->name('services.show');



Route::post('/send', function (Request $request) {
    $data = $request->validate([
        'name'=>'required|string|max:255',
        'phone'=>'required|string|max:50',
        'address'=>'required|string|max:255',
        'service'=>'required|string|max:255',
        'message'=>'required|string|max:5000',
    ]);
   Message::create($data);
   Toastr::info('Message has been sent!', 'Message', ["positionClass" => "toast-top-right"]);
   return back();

})->middleware('throttle:5,1')->name('send');
Route::post('/subscribe', function (Request $request) {

    $request->validate([
       'email'=>'required|email|max:255|unique:subscribes,email',
   ], [
       'email.unique' => 'This email is already subscribed.',
   ]);

  Subscribe::create($request->only('email'));
  Toastr::info('You have been subscribed!', 'Subscription', ["positionClass" => "toast-top-right"]);
  return back();

})->middleware('throttle:5,1')->name('subscribe');

Route::get('/teams',function(){
    $teams = Team::all();
    return view('frontend.teams',compact('teams'));
})->name('teams');

Route::get('/gallery',function(){
    $galleries = Gallery::latest()->latest('id')->paginate(12)->onEachSide(1);
    return view('frontend.gallery',compact('galleries'));
})->name('gallery');

Route::get('/blogs',function(){
    $news = News::latest()->latest('id')->paginate(9)->onEachSide(1);
    return view('frontend.blogs', compact('news'));
})->name('blogs');

// Old numeric links (/blogs/3) keep working: send them to the readable address.
Route::get('/blogs/{id}', fn (int $id) => redirect()->route('blogs.show', News::findOrFail($id), 301))
    ->whereNumber('id');

Route::get('/blogs/{news}',function(News $news){
    return view('frontend.blog-show', compact('news'));
})->name('blogs.show');

Route::get('/career',function(){
    $careers = Career::latest()->get();
    return view('frontend.career', compact('careers'));
})->name('career');

Route::get('/library',function(){
    $files = Library::orderBy('category')->orderBy('title')->paginate(20)->onEachSide(1);
    $libraries = $files->getCollection()->groupBy('category');
    $counts = Library::selectRaw('category, count(*) as total')->groupBy('category')->pluck('total', 'category');
    return view('frontend.library', compact('libraries', 'files', 'counts'));
})->name('library');

Route::view('/terms-and-conditions', 'frontend.terms')->name('terms');
Route::view('/privacy-policy', 'frontend.privacy')->name('privacy');

Route::get('/sitemap.xml', function () {
    $xml = Cache::remember('sitemap.xml', 3600, function () {
        $static = collect(['home', 'about', 'services', 'teams', 'gallery', 'blogs', 'career', 'library', 'contact', 'terms', 'privacy'])
            ->map(fn ($name) => ['loc' => route($name), 'lastmod' => null]);
        $services = Service::ordered()->get(['slug', 'updated_at'])
            ->map(fn ($s) => ['loc' => route('services.show', $s), 'lastmod' => $s->updated_at]);
        $posts = News::latest()->get(['slug', 'updated_at'])
            ->map(fn ($n) => ['loc' => route('blogs.show', $n), 'lastmod' => $n->updated_at]);

        return '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . view('sitemap', ['urls' => $static->concat($services)->concat($posts)])->render();
    });

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::get('/robots.txt', function () {
    $lines = ['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', '', 'Sitemap: ' . route('sitemap')];

    return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots');
