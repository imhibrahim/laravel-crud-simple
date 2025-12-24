<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class studentController extends Controller
{
    function register(Request $req){
        $data=$req->validate([
'name'=>"required",
'email'=>"required|email",
'password'=>"required",
'number'=>"required",
'gander'=>"required",
        ]);

//👉 Name: Raw SQL Query (Manual SQL Execution)
// 📘 Description:
// You write the full SQL command manually inside your PHP code.
// ✅ Full control over SQL syntax.
// ❌ Risk of SQL Injection if not handled safely.
// ❌ Hard to maintain.

    //         $insertStd = DB::insert("INSERT INTO students (name, mail, password, number, gander)
    // VALUES ('{$req->name}',
    // '{$req->mail}',
    // '{$req->password}',
    // '{$req->number}',
    // '{$req->gander}')");


// 👉 Name: Query with Parameter Binding (Prepared Statement)
// 📘 Description:
// You still use raw SQL, but values are bound safely using ? placeholders.
// ✅ Protects from SQL injection.
// ✅ Safer and more professional than direct interpolation.
// ⚙️ Still uses SQL manually.

//    $insertStd = DB::insert("INSERT INTO students (name, mail, password, number, gander)
//     VALUES (?, ?, ?, ?, ?)", [
//     $req->name,
//     $req->email,
//     $req->password,
//     $req->number,
//     $req->gander,
// ]);


//👉 Name: Laravel Query Builder
// 📘 Description:
// You use Laravel’s built-in DB::table() to insert data.
// ✅ Clean, readable, and secure.
// ✅ Doesn’t require writing raw SQL.

// ⚙️ Returns true or false only (not the inserted ID).
// $insertStd=DB::table('students')->insert([
//     'name' => $req->name,
//     'mail' => $req->email,
//     'password' => $req->password,
//     'number' => $req->number,
//     'gander' => $req->gander,
// ]);


// 👉 Name: Eloquent ORM (Object Relational Mapping)
// 📘 Description:
// You use Laravel’s model class to insert data.
// ✅ Most modern and elegant method.
// ✅ Automatically handles timestamps, relationships, and models.
// ✅ Easy to update, delete, and manage.
// 💡 Recommended for most Laravel projects.

 $insertStd=new student();
        $insertStd->name=$data['name'];
        $insertStd->mail=$data['email'];
        $insertStd->password=$data['password'];
        $insertStd->gander=$data['gander'];
        $insertStd->number=$data['number'];
        $insertStd->save(); 

       if($insertStd){
return redirect('/data')->with('success', 'Account created successfully! Please login.');
       }
       else{
        return back()->with('error', 'Failed to create account. Please try again.');
       }
    }




    function getstd(){
        //$data=Db::select("select * from students");
           //$data=DB::table("students")->get();
           $data=student::all();
return view('data',['data'=>$data]);
    }


    function deletestd($id){
    // $isDeleted=Db::delete("delete from students where id='{$id}'");
   // $isDeleted=Db::table("students")->delete();
     $isDeleted=student::destroy($id);
    if($isDeleted){
        return redirect('data');
    }
}


function Sedit($id){
    $std=student::find($id);
    return view('editstd',['std'=>$std]);
}


function updatestd(Request $Ureq, $id){
$Ureq->validate([
'name'=>"required",
'email'=>"required|email",
'password'=>"required",
'number'=>"required",
'gander'=>"required",
        ]);
        // return  $id;

         $std=student::find($id);
         $std->name=$Ureq->name;
         $std->mail=$Ureq->email;
         $std->password=$Ureq->password;
         $std->gander=$Ureq->gander;
         $std->number=$Ureq->number;
        if($std->save()){
            return redirect('data');
        }
        else{
            return "data is not updated.....";
        }

}

function search(Request $Sreq){
    $data=student::where('name','like',"%$Sreq->search%")->get();
    return view('data',['data'=>$data]);
}


}



