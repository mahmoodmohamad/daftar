<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::query()->orderByDesc('is_active')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('users.create', [
            'user' => new User(['role' => User::ROLE_USER, 'is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), [], $this->attributes());

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => $data['password'],
            'is_active' => true,
        ]);

        return redirect()->route('users.index')->with('status', 'تم إضافة المستخدم.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(
            $this->rules($user, passwordRequired: false),
            [],
            $this->attributes(),
        );

        if ($user->id === $request->user()->id && $data['role'] !== User::ROLE_ADMIN) {
            return back()->withErrors(['role' => 'مش ممكن تشيل صلاحية الأدمن من حسابك انت.'])->withInput();
        }

        if ($user->isAdmin() && $data['role'] !== User::ROLE_ADMIN && User::activeAdmins() <= 1) {
            return back()->withErrors(['role' => 'لازم يفضل أدمن واحد شغال على الأقل.'])->withInput();
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()->route('users.index')->with('status', 'تم تحديث المستخدم.');
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'مش ممكن توقف حسابك انت.']);
        }

        if ($user->is_active && $user->isAdmin() && User::activeAdmins() <= 1) {
            return back()->withErrors(['user' => 'ده آخر أدمن شغال، مينفعش يتوقف.']);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('status', $user->is_active ? 'الحساب اتفعّل.' : 'الحساب اتوقف ومش هيعرف يدخل.');
    }

    private function rules(?User $user = null, bool $passwordRequired = true): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required', 'string', 'email', 'max:190',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => [$passwordRequired ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    private function attributes(): array
    {
        return [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'role' => 'الصلاحية',
            'password' => 'كلمة المرور',
        ];
    }
}
