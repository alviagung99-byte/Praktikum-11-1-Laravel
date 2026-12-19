<?php
namespace Modules\UserManagement\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Modules\UserManagement\Http\Requests\UserRequest;
class UserController extends Controller {
 public function index(){return inertia('UserManagement/Index',['users'=>User::latest()->paginate(10),'currentUserId'=>auth()->id()]);}
 public function store(UserRequest $request){$data=$request->validated();$data['password']=Hash::make($data['password']);User::create($data);return back()->with('success','Pengguna berhasil ditambahkan.');}
 public function update(UserRequest $request,User $user){$data=$request->validated();if($request->user()->is($user)&&$data['role']!=='admin')return back()->withErrors(['role'=>'Tidak dapat menurunkan role akun sendiri.']);if(empty($data['password']))unset($data['password']);else $data['password']=Hash::make($data['password']);$user->update($data);return back()->with('success','Pengguna berhasil diperbarui.');}
 public function destroy(Request $request,User $user){if($request->user()->is($user))return back()->withErrors(['user'=>'Tidak dapat menghapus akun sendiri.']);$user->delete();return back()->with('success','Pengguna berhasil dihapus.');}
}


