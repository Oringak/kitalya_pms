protected function credentials(Request $request)
{
    // Get the login input (can be email or username)
    $login = $request->input('login');

    // Determine whether the input is an email or username
    $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    // Return the credentials array for authentication
    return [
        $field    => $login,
        'password' => $request->input('password'),
    ];
}
