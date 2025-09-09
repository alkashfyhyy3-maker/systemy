<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{

    public function users()
    {
        $users = User::with('company')->get();
        return response()->json(['users' => $users]);
    }

    public function customers()
    {
        $customers = User::whereIn('subscription', ['basic', 'premium', 'vip'])->with('company')->get();
        return response()->json([
            'customers' => $customers
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'company_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'system_type' => 'required',
            'country' => 'required',
            'subscription' => 'nullable'
        ]);

        $logo = null;
        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            $logo = $request->file('logo')->store('companies_logo', 'public');
        }

        $company = Company::create([
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'logo' => $logo,
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_id' => $company->id,
            'system_type' => $request->system_type,
            'role' => 'superadmin',
            'country' => $request->country,
            'subscription' => $request->subscription
        ]);

        event(new Registered($user));

    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:' . User::class . ',email,' . $user->id,
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'company_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'system_type' => 'required',
            'country' => 'required',
        ]);

        $company = Company::findOrFail($user->company_id);

        $companyData = [
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $companyData['logo'] = $request->file('logo')->store('companies_logo', 'public');
        }

        $company->update($companyData);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'system_type' => $request->system_type,
            'country' => $request->country,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

    }

    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();
        return response()->json(['message' => 'User deleted successfully']);
    }

    public function addSubscription(Request $request, $id){
        $user=$user = User::findOrFail($id);
        $request->validate([
            'subscription' => 'required'
        ]);
        $user->update(['subscription' => $request->subscription]);
        return response()->json(['message' => 'Subscription added successfully']);
    }
}
