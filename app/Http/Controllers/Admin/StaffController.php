<?php

namespace App\Http\Controllers\Admin;

use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

/** Staff accounts (role 3) and what each may do in the admin panel. */
class StaffController extends Controller
{
    public function index()
    {
        $title = 'Staff';
        $staff = User::where('role_id', 3)->latest()->get();
        return view('admin.staff.index', compact('title', 'staff'));
    }

    public function create()
    {
        $title = 'Add Staff';
        $user = new User();
        return view('admin.staff.form', compact('title', 'user'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $user = new User();
        $this->fill($user, $request, $data);
        $user->password = Hash::make($request->password);
        $user->save();

        Toastr::success('Staff account created.', 'Success');
        return redirect()->route('admin.staff.index');
    }

    public function edit($id)
    {
        $title = 'Edit Staff';
        $user = User::where('role_id', 3)->findOrFail($id);
        return view('admin.staff.form', compact('title', 'user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::where('role_id', 3)->findOrFail($id);
        $data = $this->validated($request, $user->id);
        $this->fill($user, $request, $data);
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        Toastr::success('Staff account updated.', 'Success');
        return redirect()->route('admin.staff.index');
    }

    public function destroy($id)
    {
        $user = User::where('role_id', 3)->findOrFail($id);
        $user->delete();
        Toastr::success('Staff account deleted.', 'Success');
        return redirect()->route('admin.staff.index');
    }

    private function validated(Request $request, $ignoreId = null)
    {
        $phone = normalize_phone($request->phone);
        $request->merge(['phone' => $phone]);

        return $this->validate($request, [
            'name' => 'required|max:100',
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', Rule::unique('users', 'phone')->ignore($ignoreId)],
            'email' => ['nullable', 'email', 'max:100', Rule::unique('users', 'email')->ignore($ignoreId)],
            'password' => ($ignoreId ? 'nullable' : 'required') . '|min:6|confirmed',
            'permissions' => 'nullable|array',
            'permissions.*' => Rule::in(array_keys(staff_permissions())),
        ], [
            'phone.regex' => 'সঠিক মোবাইল নম্বর দিন (01XXXXXXXXX)।',
        ]);
    }

    private function fill(User $user, Request $request, array $data)
    {
        $user->role_id = 3;
        $user->name = $data['name'];
        $user->phone = $data['phone'];
        $user->email = $request->email ?: null;
        if (!$user->exists) {
            $user->address = '';
        }
        $user->permissions = json_encode(array_values((array) $request->permissions));
    }
}
