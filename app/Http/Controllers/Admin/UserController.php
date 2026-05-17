<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Hiển thị danh sách users
     */
    public function index()
    {
        $users = User::paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Xóa user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Không cho xóa admin
        if ($user->is_admin) {
            return redirect()->back()->with('error', 'Không thể xóa tài khoản admin!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Xóa user thành công!');
    }

    /**
     * Cập nhật trạng thái nhân viên
     */
    public function toggleAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->is_employee = !$user->is_employee;
        $user->save();

        $status = $user->is_employee ? 'Nâng cấp' : 'Hạ xuống';
        return redirect()->back()->with('success', "$status user $user->name thành Nhân viên thành công!");
    }
}
