<?php
use App\Models\Slider;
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
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Artisan;


Route::get('/seed', function () {
    Artisan::call("migrate:fresh --seed");
    Artisan::call("storage:link");
    return "Migration and Seed done!";
});
Route::get('/', function () {
    $sliders = Slider::all();
    $services = Service::all();
    return view('welcome',compact('sliders','services'));
})->name('home');

Route::get('/contact',function(){
    $contact = Contact::first();
    $offices = Office::all();
    return view('frontend.contact', compact('contact','offices'));
})->name('contact');

Route::get('/about',function(){
    $about = About::first();
    return view('frontend.about', compact('about'));
})->name('about');
Route::get('/services',function(){
    $services = Service::all();
    return view('frontend.services',compact('services'));
})->name('services');



Route::post('/send', function (Request $request) {
    $data = $request->validate([
        'name'=>'required',
        'phone'=>'required',
        'address'=>'required',
        'service'=>'required',
        'message'=>'required',
    ]);
   Message::create($data);
   Toastr::info('Message has been sent!', 'Message', ["positionClass" => "toast-top-right"]);
   return back();

})->name('send');
Route::post('/subscribe', function (Request $request) {

    $request->validate([
       'email'=>'required | email',
   ]);

  Subscribe::create($request->input());
  Toastr::info('You have been subscribed!', 'Subscription', ["positionClass" => "toast-top-right"]);
  return back();

})->name('subscribe');

Route::get('/teams',function(){
    $teams = Team::all();
    return view('frontend.teams',compact('teams'));
})->name('teams');

Route::get('/gallery',function(){
    $galleries = Gallery::latest()->get();
    return view('frontend.gallery',compact('galleries'));
})->name('gallery');

Route::get('/blogs',function(){
    $news = News::latest()->get();
    return view('frontend.blogs', compact('news'));
})->name('blogs');

Route::get('/blogs/{news}',function(News $news){
    return view('frontend.blog-show', compact('news'));
})->name('blogs.show');

Route::get('/career',function(){
    $careers = Career::latest()->get();
    return view('frontend.career', compact('careers'));
})->name('career');

Route::get('/library',function(){
    $libraries = Library::orderBy('category')->get()->groupBy('category');
    return view('frontend.library', compact('libraries'));
})->name('library');

Route::get('/terms-and-conditions',function(){
    return view('frontend.terms');
})->name('terms');

Route::get('/privacy-policy',function(){
    return view('frontend.privacy');
})->name('privacy');


