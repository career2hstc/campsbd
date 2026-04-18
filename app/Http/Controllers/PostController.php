<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\FuncCall;

class PostController extends Controller
{
    public Function create()
    {
        return view('post/create_emp');
    }
    public function store(Request $request)
    {
        $data['emp_name']=$request->emp_name;
        $data['mobile']=$request->mobile;
        $data['description']=$request->description;
        DB::table('employees')->insert($data);

       // dd(DB::table('employees')->get());

      return redirect('posts');

    }
    public function index()
    {
      $data['posts']=DB::table('employees')->get();
      //dd($data);
      //return $data;
      return view('post/index',$data);
    }
    public function show($id)
    {
      $data['post']=DB::table('employees')->where('id',$id)->first();
      //dd($data);
      return view('post/show',$data);
    }
    public function edit($id)
    {
      $data['post']=DB::table('employees')->where('id',$id)->first();
      return view('post/edit',$data);
    }
 public function update(Request $request,$id)
    {
        $data['emp_name']=$request->emp_name;
        $data['mobile']=$request->mobile;
        $data['description']=$request->description;
        DB::table('employees')->where('id',$id)->update($data);
      return redirect('posts');
    }
  public function destroy($id)
  {
    DB::table('employees')->where('id',$id)->delete();
    return redirect('posts');  
  }
    //
}
