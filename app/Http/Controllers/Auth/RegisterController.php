<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\User;

/**
 * @OA\Tag(
 *     name="M01: Authentication",
 *     description="Endpoints for user authentication and registration."
 * )
 */
class RegisterController extends Controller
{
    /**
     * Show registration form.
     *
     * @OA\Get(
     *     path="/register",
     *     summary="Show registration form",
     *     description="Displays the user registration form.",
     *     tags={"M01: Authentication"},
     *     @OA\Response(
     *         response=200,
     *         description="Registration form displayed successfully"
     *     )
     * )
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Register new user.
     *
     * @OA\Post(
     *     path="/register",
     *     summary="Register new user",
     *     description="Creates a new user account and logs in the user.",
     *     tags={"M01: Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="username", type="string", example="johndoe"),
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="birth_date", type="string", format="date", example="2000-01-01"),
     *             @OA\Property(property="password", type="string", format="password", example="secret123"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="secret123"),
     *             @OA\Property(property="description", type="string", example="Hello, I am John!"),
     *             @OA\Property(property="is_private", type="boolean", example=false),
     *             @OA\Property(property="profile_picture", type="string", format="binary", description="Profile picture upload")
     *         )
     *     ),
     *     @OA\Response(
     *         response=302,
     *         description="Redirect after successful registration"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation failed"
     *     )
     * )
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'birth_date' => 'required|date',
            'description' => 'nullable|string',
            'is_private' => 'nullable|boolean',
            'password' => 'required|string|min:8|confirmed',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        // Se não houver upload de foto, usa o placeholder
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        } else {
            $path = 'placeholder.jpg'; // ou o caminho correto do seu placeholder
        }

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'birth_date' => $validated['birth_date'],
            'description' => $validated['description'] ?? null,
            'is_private' => $request->has('is_private'),
            'password' => Hash::make($validated['password']),
            'profile_picture' => $path,
        ]);

        auth()->login($user);

        return redirect()->route('home');
    }
}