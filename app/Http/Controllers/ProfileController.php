<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show the profile edit form
     */
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user profile
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ], [
            'name.required' => 'Tên người dùng không được bỏ trống',
            'email.required' => 'Email không được bỏ trống',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email này đã được sử dụng',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự',
            'address.max' => 'Địa chỉ không được vượt quá 500 ký tự',
            'avatar.image' => 'File phải là một hình ảnh',
            'avatar.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, hoặc gif',
            'avatar.max' => 'Kích thước hình ảnh không được vượt quá 5MB',
        ]);

        try {
            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                    \Storage::disk('public')->delete($user->avatar);
                }

                // Store new avatar
                $path = $request->file('avatar')->store('avatars', 'public');
                $validated['avatar'] = $path;
            }

            $user->update($validated);
            return redirect()->route('profile.edit')->with('success', 'Cập nhật thông tin tài khoản thành công!');
        } catch (\Exception $e) {
            \Log::error('Profile update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi khi cập nhật thông tin.');
        }
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Mật khẩu hiện tại không được bỏ trống',
            'new_password.required' => 'Mật khẩu mới không được bỏ trống',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự',
            'new_password.confirmed' => 'Mật khẩu xác nhận không khớp',
        ]);

        $user = auth()->user();

        // Check if current password is correct
        if (!\Illuminate\Support\Facades\Hash::check($validated['current_password'], $user->password)) {
            return redirect()->back()->with('error', 'Mật khẩu hiện tại không chính xác.');
        }

        try {
            $user->update([
                'password' => \Illuminate\Support\Facades\Hash::make($validated['new_password']),
            ]);
            return redirect()->back()->with('success', 'Thay đổi mật khẩu thành công!');
        } catch (\Exception $e) {
            \Log::error('Password change failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi khi thay đổi mật khẩu.');
        }
    }

    /**
     * Upload avatar
     */
    public function uploadAvatar(Request $request)
    {
        $validated = $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ], [
            'avatar.required' => 'Vui lòng chọn một hình ảnh',
            'avatar.image' => 'File phải là một hình ảnh',
            'avatar.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, hoặc gif',
            'avatar.max' => 'Kích thước hình ảnh không được vượt quá 5MB',
        ]);

        try {
            $user = auth()->user();

            // Delete old avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Store new avatar
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar' => $path]);

            return redirect()->route('profile.edit')->with('success', 'Cập nhật hình đại diện thành công!');
        } catch (\Exception $e) {
            \Log::error('Avatar upload failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi khi cập nhật hình đại diện.');
        }
    }

    /**
     * Delete avatar
     */
    public function deleteAvatar(Request $request)
    {
        try {
            $user = auth()->user();

            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->update(['avatar' => null]);

            return redirect()->route('profile.edit')->with('success', 'Xóa hình đại diện thành công!');
        } catch (\Exception $e) {
            \Log::error('Avatar delete failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi khi xóa hình đại diện.');
        }
    }
}
