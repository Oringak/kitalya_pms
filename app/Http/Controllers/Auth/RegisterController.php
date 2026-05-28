use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

public function store(Request $request)
{
    // ✅ Validate incoming registration data
    $validated = $request->validate([
        'username' => ['required', 'string', 'max:255', 'unique:users'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:6', 'confirmed'],
    ]);

    // ✅ Create new user with hashed password
    User::create([
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    // ✅ Redirect with success message
    return redirect()
        ->route('login')
        ->with('success', 'Registration successful! Please log in to continue.');
}
