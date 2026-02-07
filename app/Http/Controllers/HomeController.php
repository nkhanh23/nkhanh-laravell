<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\table;

class HomeController extends Controller
{
    //
    public function index(Request $request)
    {
        //------------- Form Input &  Url --------------------
        // $fullname = $request->input('fullname');
        // $email = $request->input('email');
        // return 'Ten la ' . $fullname . 'va email la ' .  $email;

        //-------------- File ----------------------------------
        // if ($request->hasFile('thumb')) {
        //     $path = $request->file('thumb')->store('images');
        //     return 'Da upload thanh cong vao thu muc ' . $path;
        // } else {
        //     return 'Khong co file nao';
        // }

        //------------- Validate --------------------
        $validate = $request->validate([
            'fullname' => 'required | min:5 | max:40',
            'email' => 'required | email'
        ]);
        return 'Du lieu hop le';
    }

    public function index2()
    {
        return view('tintuc');
    }

    public function database_thuCong()
    {
        /* SELECT
        $rel = DB::select("SELECT * FROM users");
        */

        /* INSERT
        $rel = DB::insert("INSERT INTO users (fullname,email) VALUES('trang','trang@gmail.com') ");
        */

        /* UPDATE
        $rel = DB::update("UPDATE users SET fullname = 'trang edit' WHERE id = 3");
        */

        /* DELETE
        $rel = DB::delete("DELETE FROM users WHERE id = 3");
        */

        // echo '<pre>';
        // print_r($rel);
        // echo '</pre>';
    }

    public function database_QueryBuilder()
    {
        /* SELECT
        SELECT ALL
            $rel = DB::table('users')->get();
        SELECT CÓ ĐIỀU KIỆN
            $rel2 = DB::table('users')->where('id', 2)->get();
        SELECT SẮP XẾP
            $rel3 = DB::table('users')->orderBy('created_at', 'desc')->get();
        TRUY VẤN DỮ LIỆU
            $rel3 = DB::table('users')->limit(3)->offset(2)->get();
        */

        /* INSERT
        $rel = DB::table('users')->insert([
            'fullname' => 'Loc',
            'email' => 'loc@gmail.com',
            'created_at' => date('Y:m:d H:i:s')
        ]);
        */

        /* UPDATE
        $rel = DB::table('users')->where('id', 4)->update([
            'email' => 'concu@gmail.com'
        ]);
        */

        /* DELETE
        $rel = DB::table('users')->where('id', 4)->delete();
        */
    }

    public function database_ORM()
    {
        /* SELECT
        Lấy ra toàn bộ dữ liệu
            $rel = Post::all();
        Lấy 1 bản ghi theo id
            $rel2 = Post::find(2);
        Lấy theo điều kiện
            $rel3 = Post::where('content', 'nội dung bài 2')->get();
        Sap xep
            $rel4 = Post::orderBy('created_at','desc')->get();
        Chỉ lấy ra 2 dòng dữ liệu
            $rel5 = Post::orderBy('created_at','desc')->take(2)->get();
        Limit, offset
            $rel6 = Post::offset(2)->limit(1)->get();
            $rel7 = Post::skip(2)->take(1)->get();

        */

        /* INSERT
        Cach 1:
            $post = new Post;
            $post->name = 'Bai test';
            $post->content = 'concac';
            $post->save();
        Cach 2: Bắt buộc phải có fillable bên Model
        Post::create([
            'name' => 'test cach 2',
            'content' => 'noi dung cach 2'
        ]);
        */

        /* UPDATE
        Cach 1: 
            $post = Post::find(3); //Tim post co id la 3
            $post->name = 'Da sua id 3';
            $post->save();
        Cach 2:
            Post::where('id', 3)->update([
                'name' => 'update name cach 2'
            ]);
        */

        /* DELETE
        Cach 1:
            $post = Post::find(3);
            $post->delete();
        Cach 2:
            Post::destroy(4);
        */



        // echo '<pre>';
        // print_r($rel3);
        // echo '</pre>';

    }
}
