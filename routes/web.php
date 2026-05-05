<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

// Route::get('/', function () {
//     return view('welcome');
// });


// Route::get('/home', function () {
//     return view('home');
// });

// Route::get('/about',function(){
//     return view('about');
// });

// Route::get('/contact',function(){
//     return view('contact');
// });

// route parameter
Route::get('/hello/{name}/{age}',function ($name,$age){
    return "hello ".$name." this is my age ".$age;
});

//passing data to the view in larverl
Route::get('/user',function(){
    // return view('user')->with('name','Choco');
    return view('user',["name"=>'Choco']);
});

// //header in laravel
Route::get('/test',function(){
    return response("hello")->header('x-Header','My-value');
    return response("hello")->header('Content-Type','text/plain');
});

//print project\
Route::get('/name/{name}/{reg}',function ($name,$reg){
    return " STUDENT REGISTERED SUCCESSFULLY IN EDURE<br>Student Name ".$name. " <br> this is my registions  ".$reg;
});

Route::get('/section/{sec}/{room}',function($sec,$room){
    return "$sec.$room";
});

//student deat
Route::get('/student',function(){
    return view('/student');
});

Route::get('/', function () {
    return 'we just welcome you ';
});


Route::get('/home', function () {
    return ' Welcome to home page her eu can see all detailes';
});

Route::get('/about',function(){
    return ' so what do you want to know shittt.';
});

Route::get('/contact',function(){
    return 'this is my tel : 91XXXXXXXXX , <br> this is email = chcoc234@gmail.com <br>this my facebook =lembda lega';
});

/// type of parameter ,,, required parameterl /user/{id}
// multiple parameter /user/{id}/{name}
// optional parameter /user/{id}/{name?}

// array
Route::get('acha',function(){
    return view('acha',['name'=>'Ashish','age'=>22]);
});

//set cookie
Route::get('/setcookie',function(){
    return response("cookie Set")->cookie('name','Ashish');
});
//get cookie
Route::get('/getcookie',function(){
    return request()->cookie("name");
});

//json
Route::get("/user",function(){
    return response()->json([
        'name' => 'ashish',
        'age' => 21
    ]);
});

Route::get('/home',function(){
    return "Home Page";
})->name('home');

//redirect()
Route::get('/first',function(){
    return redirect('/second');
});
Route::get('/second',function(){
    return "you are on second page";
});

// Route::get('/test',function(){
//     return response("hello")->header('x-Header','My-value');
// });

use App\Http\Controllers\HomeController;
Route::get('/',function(){
    return [HomeController::class,'index'];
    return redirect()->action([HomeController::class],'index');
});


use App\Http\Controllers\AboutController;
Route:: get('/about',[AboutController::class,'index']);

use App\Http\Controllers\ProductController;
Route::get('/admin/product',[ProductController::class,'index']);
Route::get('/admin/about',[ProductController::class,'about']);


//middleware
// use App\Http\Middleware\CheckUserRole;
// Route::get('/admin',function(){
//     return "Admin Panel";
// })->middleware(CheckUserRole::class);

Route::get('/hom',function(){
    return view('hom');
});

Route::get('/add/{n1}/{n2}',function($n1,$n2){
    return  "Sum of two:".$n1+$n2;
})->where(['n1'=>'[0-9]+','n2'=>'[0-9]+']);

Route::get('/name/{name}',function($name){
    return $name;
})->where('name','[A-Za-z]+');

Route::get('/login',function(){
    return 'this is your login';
})->name('login');



Route::prefix('admin')->group(function(){
    Route::get('/dashboard',function(){
        return "Dashboard";
    });
     Route::get('/profile',function(){
        return "profile";
    });
});

// DNS
//fixed domains
Route::domain('admin.lvh.me')->group(function(){
    Route::get('/dashboard',function(){
        return "Admin Dashboard";
    });
}); 

//dynamic domains
Route::domain('{account}.lvh.me')->group(function(){
    Route::get('/dashboard',function($account){
        return "Account: ".$account;
    });
}); 

//test without gurey
Route::get('/testurl',function(){
    return url()->current();
});

//full url with qurey
Route::get('/testurl/{id}',function($id){
    return request()->fullUrl();
});



//genrating frame urls 
//1. using url()
Route::get('/',function(){
    return url('/home');
});

//2. using route()
Route::get('/home',function(){
    return "Home Page";
})->name('home');
Route::get('/about',function(){
    return "About Page";
})->name('about');



//genrate shortcuts - examples
//to home page
Route::get('/home',function(){
    return to_route(',home');
});

//route
Route::get('/testurl',fn()=>"Home")->name('home');
Route::get('/testurl',fn() => route('home'));
//back method
Route::get('/testurl',function(){
    return back();
});


//mail
Route::get('/send',function(){
    Mail::to('user@example.com')->send(new TestMail());
    return "Email sent successfully";
});

//get cookie
Route::get('/get',function(){
    return request()->cookie('name');
});
//delete cookie
use illuminate\Support\Facades\Cookie;
Route::get('/delete',function(){
    return response("Deleted")->withCookie(cookie::forget('name'));
});


Route::get('/hello/{id}',function ($id){
    return "hello ".$id;
});